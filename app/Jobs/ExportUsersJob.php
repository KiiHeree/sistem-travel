<?php

namespace App\Jobs;

use App\Exports\UsersExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class ExportUsersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public $role)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Excel::store(new UsersExport($this->role), 'exports/users_data_'. date('Y-m-d') .'.xlsx', 'public');

        Cache::put("export_done", true, now()->addMinutes(1));
    }
}
