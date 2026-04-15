<?php

namespace Tests\Feature;

use App\Models\PriceModule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChatBotControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: ChatBot Show Page
     */
    public function test_chatbot_show_page(): void
    {
        // Create a price module for testing
        PriceModule::factory()->create([
            'key' => 'test_module',
            'label_de' => 'Test Modul',
            'is_active' => true,
            'type' => 'boolean',
        ]);

        $response = $this->get('/chatbot');

        $response->assertStatus(200);
        $response->assertViewIs('chatbot');
    }

    /**
     * Test: Send Message to ChatBot
     */
    public function test_chatbot_send_message(): void
    {
        // Create price modules
        PriceModule::factory()->create([
            'key' => 'module_1',
            'label_de' => 'Modul 1',
            'is_active' => true,
            'type' => 'boolean',
            'price' => 100,
        ]);

        PriceModule::factory()->create([
            'key' => 'module_2',
            'label_de' => 'Modul 2',
            'is_active' => true,
            'type' => 'boolean',
            'price' => 50,
        ]);

        // Simulate a response
        $response = $this->postJson('/chatbot/message', [
            'message' => 'Ja',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['bot', 'type', 'options', 'done', 'progress']);
        $this->assertFalse($response['done']);
    }

    /**
     * Test: ChatBot Finalize Inquiry
     */
    public function test_chatbot_finalize_inquiry(): void
    {
        // Create exactly one module
        PriceModule::factory()->create([
            'key' => 'only_module',
            'label_de' => 'Einziges Modul',
            'is_active' => true,
            'type' => 'boolean',
            'price' => 150,
        ]);

        // Send message -> should finalize
        $response = $this->postJson('/chatbot/message', [
            'message' => 'Ja',
        ]);

        $response->assertStatus(200);
        $this->assertTrue($response['done']);
        $response->assertJsonStructure(['bot', 'pdf_url', 'done']);
    }

    /**
     * Test: Invalid Message
     */
    public function test_chatbot_invalid_message(): void
    {
        PriceModule::factory()->create([
            'key' => 'test_module',
            'label_de' => 'Test',
            'is_active' => true,
            'type' => 'boolean',
        ]);

        $response = $this->postJson('/chatbot/message', [
            'message' => 'Ungültige Antwort',
        ]);

        $response->assertStatus(422);
        $response->assertJsonStructure(['bot', 'type', 'options', 'done']);
    }

    /**
     * Test: No Active Modules
     */
    public function test_chatbot_no_active_modules(): void
    {
        $response = $this->postJson('/chatbot/message', [
            'message' => 'Ja',
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['bot', 'done']);
        $this->assertTrue($response['done']);
    }

    /**
     * Test: Message Validation (Required)
     */
    public function test_chatbot_message_validation_required(): void
    {
        $response = $this->postJson('/chatbot/message', [
            'message' => '',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('message');
    }

    /**
     * Test: Message Validation (Max Length)
     */
    public function test_chatbot_message_validation_max_length(): void
    {
        PriceModule::factory()->create([
            'key' => 'test',
            'is_active' => true,
        ]);

        $response = $this->postJson('/chatbot/message', [
            'message' => str_repeat('a', 201),
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors('message');
    }

    /**
     * Test: Download PDF
     */
    public function test_download_pdf(): void
    {
        // Create an inquiry with items
        $inquiry = $this->createInquiryWithItems();

        $response = $this->get("/chatbot/pdf/{$inquiry->quote_number}");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
    }

    /**
     * Helper: Create Inquiry with Items
     */
    private function createInquiryWithItems()
    {
        $inquiry = \App\Models\Inquiry::factory()->create([
            'quote_number' => 'TEST-' . uniqid(),
        ]);

        $module = PriceModule::factory()->create([
            'key' => 'test_module',
            'price' => 100,
        ]);

        \App\Models\InquiryItem::factory()->create([
            'inquiry_id' => $inquiry->id,
            'price_module_id' => $module->id,
            'price_at_time' => 100,
            'quantity' => 1,
        ]);

        return $inquiry;
    }
}
