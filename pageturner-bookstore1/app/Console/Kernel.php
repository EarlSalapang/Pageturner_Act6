<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Daily database backup at 2:00 AM
        $schedule->command('backup:run --only-db')
            ->dailyAt('02:00')
            ->withoutOverlapping()
            ->onSuccess(function () {
                \Log::info('Daily backup completed successfully');
            })
            ->onFailure(function () {
                \Log::error('Daily backup failed');
            });

        // Clean old backups daily at 3:00 AM
        $schedule->command('backup:clean')
            ->dailyAt('03:00')
            ->withoutOverlapping();

        // Monitor backup health daily at 4:00 AM
        $schedule->command('backup:monitor')
            ->dailyAt('04:00');

        // Cleanup pending orders older than 24 hours (every hour)
        $schedule->call(function () {
            \App\Models\Order::where('status', 'pending')
                ->where('created_at', '<', now()->subHours(24))
                ->update(['status' => 'cancelled']);
        })
        ->hourly()
        ->name('cleanup-pending-orders');

        // Clear expired sessions daily
        $schedule->command('session:clear')
            ->daily();

        // Prune old notifications weekly
        $schedule->call(function () {
            \DB::table('notifications')
                ->where('created_at', '<', now()->subDays(90))
                ->delete();
        })
        ->weekly()
        ->sundays()
        ->at('01:00')
        ->name('prune-old-notifications');

        // Generate daily sales report at 6:00 AM
        $schedule->call(function () {
            $yesterday = now()->subDay();
            
            $report = [
                'date' => $yesterday->format('Y-m-d'),
                'total_orders' => \App\Models\Order::whereDate('created_at', $yesterday)->count(),
                'total_revenue' => \App\Models\Order::whereDate('created_at', $yesterday)
                    ->where('status', '!=', 'cancelled')
                    ->sum('total_amount'),
                'completed_orders' => \App\Models\Order::whereDate('created_at', $yesterday)
                    ->where('status', 'completed')
                    ->count(),
            ];

            \Log::info('Daily Sales Report', $report);
            
            // Email to admins
            $admins = \App\Models\User::where('role', 'admin')->get();
            foreach ($admins as $admin) {
                \Mail::raw(
                    "Daily Sales Report - {$report['date']}\n\n" .
                    "Total Orders: {$report['total_orders']}\n" .
                    "Total Revenue: $" . number_format($report['total_revenue'], 2) . "\n" .
                    "Completed Orders: {$report['completed_orders']}\n",
                    function($message) use ($admin, $report) {
                        $message->to($admin->email)
                            ->subject("Daily Sales Report - {$report['date']}");
                    }
                );
            }
        })
        ->dailyAt('06:00')
        ->name('generate-daily-report');

        // Archive old audit logs monthly
        $schedule->call(function () {
            \DB::table('audits')
                ->where('created_at', '<', now()->subYear())
                ->delete();
        })
        ->monthly()
        ->name('archive-old-audits');
    }

    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}