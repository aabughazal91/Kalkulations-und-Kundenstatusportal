<?php

namespace App\Http\Controllers;
use App\Services\ClickUpService;
use Illuminate\Http\Request;

class ClickUpMappingController extends Controller
{
    protected $clickUpService;

    public function __construct(ClickUpService $service) {
        $this->clickUpService = $service;
    }

    /**
     * Link Inquiry with ClickUp Task
     * @param Request $request
     */
    public function store(Request $request) 
    {
        // 1. Validation: Ensure inquiry_id and clickup_task_id exist
        // 2. Create record in clickup_mappings table
        // 3. Call service to fetch status immediately (Initial Sync)
        // 4. Return response with success or failure of the process
    }

    /**
     * Update status manually from dashboard (Manual Sync)
     * @param int $mappingId
     */
    public function syncNow(int $mappingId) 
    {
        // 1. Find Mapping record
        // 2. Request new data from ClickUpService
        // 3. Update database (Status, last_synced_at)
    }
}
