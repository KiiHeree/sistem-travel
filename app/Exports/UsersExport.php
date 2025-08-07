<?php

namespace App\Exports;

use App\Models\User;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class UsersExport implements FromArray,WithHeadings, WithStyles,ShouldAutoSize
{
    public function __construct(public $role){}
    /**
    * @return \Illuminate\Support\Collection
    */
    public function array() : array
    {
        $users = User::where('role',$this->role)->select('name','email','role','created_at')->get()->toArray();

        $data = [];
        $no = 1;

        foreach ($users as $user) {
            $data[] = [
                $no++,
                $user['name'],
                $user['email'],
                $user['role'],
                date('Y-m-d H:i', strtotime($user['created_at'])),
            ];
        }

        return $data;
    }

    public function headings(): array
    {
        return ['No','Nama', 'Email', 'Role', 'Tanggal Daftar'];
    }

    public function styles(Worksheet $sheet)
    {
        // Header Styling
       $sheet->getStyle('A1:E1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '1E90FF']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_MEDIUM],
            ],
        ]);

        $rowCount = count($this->array()) + 1;
        $sheet->getStyle("A2:E{$rowCount}")->applyFromArray([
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
