<?php

namespace App\Livewire\Admin;

use App\Jobs\ExportLaporanJob;
use App\Models\bookings;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class LaporanLivewire extends Component
{

    public $bookings, $isExporting, $exportReady, $btnExport = false;
    public $tanggal_awal, $tanggal_akhir, $status = '';

    public function mount()
    {
        $this->getLaporan();
        $this->btnExport = false;
    }

    public function export()
    {
        $tanggal_awal = $this->tanggal_awal;
        $tanggal_akhir = $this->tanggal_akhir;
        $status = $this->status;
        ExportLaporanJob::dispatch($tanggal_awal, $tanggal_akhir, $status);
        $this->isExporting = true;
        $this->exportReady = false;

        session()->flash('success', 'export sedang berjalan');
        $this->dispatch('reinitDatatable');
        $this->btnExport = false;
    }

    public function checkExport()
    {
        if (Cache::get('exportDone')) {
            $this->exportReady = true;

            $this->dispatch('exportReady', fileUrl: '/storage/laporanExport/laporan-' . $this->tanggal_awal . '-' . $this->tanggal_akhir . '.xlsx');
            // session()->flash('success','export selesai');
            $this->isExporting = false;
            $this->getLaporan();
        }
    }

    public function getLaporan()
    {
        $this->bookings = '';
        $awal = Carbon::create($this->tanggal_awal)->toDateString();
        $akhir = Carbon::create($this->tanggal_akhir)->toDateString();
        if ($this->status == '' || $this->status == null) {
            $this->btnExport = true;
            $this->dispatch('reinitDatatable');
            $this->bookings = bookings::with(['user', 'package', 'payment'])->whereBetween('created_at', [$awal, $akhir])->get();
        } else {
            $this->btnExport = true;
            // dd(bookings::with(['user', 'package', 'payment'])->whereBetween('created_at', [$awal, $akhir])->where('status', $this->status)->get());
            $this->dispatch('reinitDatatable');
            $this->bookings = bookings::with(['user', 'package', 'payment'])->whereBetween('created_at', [$awal, $akhir])->where('status', $this->status)->get();
        }
    }
    public function render()
    {
        return view('admin_page.laporan')->layout('admin_page.component.app');
    }
}
