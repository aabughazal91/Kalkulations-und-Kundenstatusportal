<?php

namespace App\Http\Controllers;

use App\Models\Inquiry;
use App\Models\ClickUpMapping;
use App\Services\ClickUpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ClickUpController extends Controller
{
    protected ClickUpService $clickUpService;

    public function __construct(ClickUpService $clickUpService)
    {
        $this->clickUpService = $clickUpService;
    }

    /**
     * Link function (admin only)
     */
    public function assignTask(Request $request)
    {
        // Validate data
        $request->validate([
            'inquiry_id' => ['required', 'exists:inquiries,id'],
            'clickup_task_id' => ['required', 'string'],
        ]);

        $inquiryId = $request->input('inquiry_id');
        $taskId = ltrim($request->input('clickup_task_id'), '#'); // Remove hashtag if present

        // Fetch status for first time via server to verify task ID
        $taskData = $this->clickUpService->getTaskStatus($taskId);

        if (!$taskData) {
            // Error handling (IHK requirement)
            return back()->withErrors([
                'clickup_error' => 'Die Aufgabe konnte nicht von ClickUp abgerufen werden. Bitte überprüfen Sie die Aufgaben-ID und Ihre Internetverbindung.'
            ]);
        }

        // Create or update record in clickup_mappings table
        ClickUpMapping::updateOrCreate(
            ['inquiry_id' => $inquiryId],
            [
                'clickup_task_id' => $taskId,
                'clickup_status_name' => $taskData['status_name'],
                'raw_api_response' => $taskData['raw_response'],
                'last_synced_at' => now(),
            ]
        );

        return back()->with('success', 'ClickUp Task successfully linked and status updated!');
    }

    /**
     * Manual or automatic sync function (Scheduler)
     */
    public function syncStatus()
    {
        $mappings = ClickUpMapping::all();
        $syncedCount = 0;
        $failedCount = 0;

        foreach ($mappings as $mapping) {
            $taskData = $this->clickUpService->getTaskStatus($mapping->clickup_task_id);

            if ($taskData) {
                $mapping->update([
                    'clickup_status_name' => $taskData['status_name'],
                    'raw_api_response' => $taskData['raw_response'],
                    'last_synced_at' => now(),
                ]);
                $syncedCount++;
            } else {
                // If connection fails for a task, continue with the rest and log the error
                Log::warning("ClickUpController: Failed to sync task ID {$mapping->clickup_task_id} for inquiry {$mapping->inquiry_id}");
                $failedCount++;
            }
        }

        // If called via browser or manual API, return result
        if (request()->wantsJson()) {
            return response()->json([
                'message' => 'Sync completed',
                'synced' => $syncedCount,
                'failed' => $failedCount,
            ]);
        }

        return back()->with('success', "ClickUp sync completed: {$syncedCount} updated, {$failedCount} failed.");
    }
}
