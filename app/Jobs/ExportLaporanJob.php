<?php

namespace App\Jobs;

use App\Exports\LaporanExport;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

class ExportLaporanJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(public $tanggal_awal, public $tanggal_akhir, public $status)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Excel::store(new LaporanExport($this->tanggal_awal, $this->tanggal_akhir, $this->status), 'laporanExport/laporan-' . $this->tanggal_awal . '-' . $this->tanggal_akhir . '.xlsx', 'public');
        logger('✅ file berhasil');
        Cache::put("exportDone", true, now()->addMinutes(1));
        logger('✅ Cache berhasil diset');
    }
}
