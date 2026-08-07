<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ServiceExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $services;

    public function __construct($services)
    {
        $this->services = $services;
    }

    public function collection()
    {
        return $this->services;
    }

    public function headings(): array
    {
        return [
            'Token',
            'Full Name',
            'Personal Number',
            'Date',
            'Description',
            'Type',
            'Status',
            'Operator',
            'Note',
        ];
    }

    public function map($service): array
    {
        return [
            $service->token,
            $service->full_name,
            $service->employee_number ?? '-',
            $service->date,
            $service->problem->description ?? '-',
            $service->type ?? '-',
            $service->status->name ?? '-',
            $service->operator?->name ?? '-',
            $service->note ?? '-',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text and yellow background
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFFFFF00'], // Yellow
                ],
            ],
        ];
    }
}
