<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

\Illuminate\Support\Facades\Schedule::call(function () {
    // Automated: Find pending bills due exactly 5 days from today
    $targetDate = \Carbon\Carbon::today()->addDays(5)->toDateString();
    
    $bills = \App\Models\Bill::with(['tenant.tenantUser'])
        ->where('status', 'pending')
        ->whereDate('due_date', $targetDate)
        ->get();

    foreach ($bills as $bill) {
        if($bill->tenant && $bill->tenant->tenantUser) {
            // Save Notification to simulate SMS sending
            \App\Models\Notification::create([
                'user_id' => $bill->tenant->tenant_user_id,
                'title' => 'Upcoming Bill Reminder',
                'message' => 'Automated Reminder: Dear ' . $bill->tenant->tenantUser->name . ', your rent bill of ₹' . number_format($bill->total_amount) . ' is due in exactly 5 days. Please ensure timely payment.',
                'type' => 'bill_added'
            ]);
            // SMS API trigger logic would go here
        }
    }
})->dailyAt('09:00');
