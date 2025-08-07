<?php

namespace App\Exports;

use App\Models\bookings;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LaporanExport implements FromArray, WithHeadings, WithStyles, ShouldAutoSize
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function __construct(public $tanggal_awal, public $tanggal_akhir, public $status) {}
    public function array(): array
    {
        $awal = Carbon::create($this->tanggal_awal)->toDateString();
        $akhir = Carbon::create($this->tanggal_akhir)->toDateString();
        $bookings = '';
        if ($this->status == '' || $this->status == null) {
            $bookings = bookings::with(['user', 'package', 'payment'])->whereBetween('created_at', [$awal, $akhir])->get();
        } else {
            $bookings = bookings::with(['user', 'package', 'payment'])->whereBetween('created_at', [$awal, $akhir])->where('status', $this->status)->get();
        }
        $data = [];
        $no = 1;

        foreach ($bookings as $book) {
            $data[] = [
                $no++,
                $book->user->name,
                $book->package->title,
                $book->total_people,
                $book->total_price,
                $book->status,
                $book->payment->payment_proof,
                $book->payment->status,
                date('Y-m-d H:i', strtotime($book['created_at'])),
            ];
        }

        return $data;
    }

    public function headings(): array
    {
        return ['No', 'User Name', 'Title Package', 'Total People', 'Total Price', 'Status', 'Payment Proof', 'Payment Status','Tanggal'];
    }

    public function styles(Worksheet $sheet)
    {
        // Header Styling
        $sheet->getStyle('A1:I1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E90FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_MEDIUM],
            ],
        ]);

        $rowCount = count($this->array()) + 1;
        $sheet->getStyle("A2:I{$rowCount}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);

        return [];
    }
}
