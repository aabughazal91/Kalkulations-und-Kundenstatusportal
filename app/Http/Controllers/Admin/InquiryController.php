<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\ClickUpMapping;
use App\Models\User; // Add User model
use Illuminate\Http\Request;
use Illuminate\Support\Str; // To generate random password
use App\Mail\WelcomeCustomerMail;
use Illuminate\Support\Facades\Mail;

class InquiryController extends Controller
{
    public function index()
    {
        // Added 'user' to eager loading to display request owner in table
        $inquiries = Inquiry::with(['clickUpMapping', 'user'])->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.inquiries.index', compact('inquiries'));
    }

    public function show(Inquiry $inquiry)
    {
        $inquiry->load(['items.priceModule', 'clickUpMapping', 'user']);
        return view('admin.inquiries.show', compact('inquiry'));
    }

    /**
     * Link request to user (existing or new)
     */
    public function linkUser(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'identifier' => 'required|string',
            'name'       => 'nullable|string|max:255'
        ]);

        $identifier = $request->identifier;
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL);

        $user = User::where('email', '=', $identifier, 'and')->orWhere('username', '=', $identifier)->first();

        if ($user) {
            $msg = "Bestehender Kunde ({$user->name}) erfolgreich verknüpft!";
        } else {
            // User not found. We can only create a new user if the identifier is an email address.
            if (!$isEmail) {
                return back()->with('error', 'Benutzer wurde nicht gefunden. Um einen neuen Benutzer zu erstellen, geben Sie bitte eine gültige E-Mail-Adresse ein.');
            }

            // Generate random password
            $plainPassword = Str::random(10);

            $user = User::create([
                'name'         => $request->name ?? 'Kunde',
                'email'        => $identifier,
                'username'     => explode('@', $identifier)[0] . rand(10, 99), // Default username from email
                'password'     => bcrypt($plainPassword),
                'role'         => 'customer',
                'is_confirmed' => true
            ]);

            // Send welcome email to customer
            try {
                Mail::to($user->email)->send(new WelcomeCustomerMail($user, $plainPassword));
                $msg = "Neuer Kunde erstellt und verknüpft! Eine Willkommens-E-Mail wurde an {$user->email} gesendet.";
            } catch (\Exception $e) {
                $msg = "Neuer Kunde erstellt und verknüpft! Die Willkommens-E-Mail konnte jedoch nicht gesendet werden.";
            }
        }

        $inquiry->update(['user_id' => $user->id, 'status' => 'confirmed']);

        return back()->with('success', $msg);
    }

    public function updateStatus(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,cancelled'
        ]);

        // Additional logic: Cannot confirm request without associated user
        if ($request->status === 'confirmed' && !$inquiry->user_id) {
            return back()->with('error', 'Bitte verknüpfen Sie zuerst einen Benutzer, bevor Sie den Status auf "Confirmed" setzen.');
        }

        $inquiry->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status erfolgreich aktualisiert.');
    }

    public function updateClickUp(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'clickup_task_id' => 'required|string'
        ]);

        // Use updateOrCreate to ensure only one record per Inquiry [cite: 46]
        ClickUpMapping::updateOrCreate(
            ['inquiry_id' => $inquiry->id],
            [
                'clickup_task_id' => $request->clickup_task_id,
                'last_synced_at' => null // Reset sync time so Scheduler fetches data immediately
            ]
        );

        return back()->with('success', 'ClickUp Task ID verknüpft.');
    }

    public function updateProjectName(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'quote_number' => 'required|string|max:255',
        ]);

        $inquiry->update([
            'quote_number' => $request->quote_number,
        ]);

        return back()->with('success', 'Projekt Name erfolgreich aktualisiert.');
    }

    public function updateItemPrice(Request $request, Inquiry $inquiry, \App\Models\InquiryItem $item)
    {
        // Sicherstellen, dass das Item zu dieser Anfrage gehört
        if ($item->inquiry_id !== $inquiry->id) {
            abort(404);
        }

        $request->validate([
            'price_at_time' => 'required|numeric|min:0',
        ]);

        $item->update([
            'price_at_time' => $request->price_at_time,
        ]);

        // Gesamtsumme neu berechnen
        $inquiry->update([
            'total_estimated_price' => $inquiry->items()->get()->sum(function ($i) {
                return $i->price_at_time * $i->quantity;
            }),
        ]);

        return back()->with('success', 'Preis erfolgreich aktualisiert.');
    }

    public function addItem(Request $request, Inquiry $inquiry)
    {
        $request->validate([
            'description' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
        ]);

        // Neues Item als "Sonstiges" erstellen (ohne price_module_id)
        \App\Models\InquiryItem::create([
            'inquiry_id' => $inquiry->id,
            'price_module_id' => null, // Sonstiges hat kein Modul
            'customer_choice' => $request->description, // Beschreibung speichern
            'price_at_time' => $request->price,
            'quantity' => $request->quantity,
        ]);

        // Gesamtsumme neu berechnen
        $inquiry->update([
            'total_estimated_price' => $inquiry->items()->get()->sum(function ($i) {
                return $i->price_at_time * $i->quantity;
            }),
        ]);

        return back()->with('success', 'Sonstiges-Position erfolgreich hinzugefügt.');
    }

    public function deleteItem(Request $request, Inquiry $inquiry, \App\Models\InquiryItem $item)
    {
        // Sicherstellen, dass das Item zu dieser Anfrage gehört
        if ($item->inquiry_id !== $inquiry->id) {
            abort(404);
        }

        $item->delete();

        // Gesamtsumme neu berechnen
        $inquiry->update([
            'total_estimated_price' => $inquiry->items()->get()->sum(function ($i) {
                return $i->price_at_time * $i->quantity;
            }),
        ]);

        return back()->with('success', 'Position erfolgreich gelöscht.');
    }

    public function destroy(Inquiry $inquiry)
    {
        $inquiry->delete();
        return redirect()->route('admin.inquiries.index')->with('success', 'Anfrage erfolgreich gelöscht.');
    }
}
