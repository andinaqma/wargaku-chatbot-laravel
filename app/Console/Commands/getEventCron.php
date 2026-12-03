<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class getEventCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'event:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        DB::beginTransaction();

        try {
            $data = app(\App\Http\Controllers\Api\V1\ApiController::class)->getData();
            // Process the data as needed
            DB::commit();

            $this->logCron('success', 'Success');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Failed to get data: ' . $e->getMessage());

            $this->logCron('failed', $e->getMessage());
        }
    }

    private function logCron($status, $message)
    {
        DB::table('log_cron')->insert([
            'name' => 'event:cron',
            'status' => $status,
            'message' => $message,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
