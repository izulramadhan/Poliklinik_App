<?php

namespace App;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomValueBinder;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStrictNullComparison;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ManagementExport extends DefaultValueBinder implements FromArray, ShouldAutoSize, WithCustomValueBinder, WithHeadings, WithStrictNullComparison, WithStyles, WithTitle
{
    public function __construct(public ManagementReport $report) {}

    /** @return list<list<int|string|null>> */
    public function array(): array
    {
        return $this->report->rows;
    }

    /** @return list<string> */
    public function headings(): array
    {
        return $this->report->headings;
    }

    public function title(): string
    {
        return $this->report->title;
    }

    public function bindValue(Cell $cell, mixed $value): bool
    {
        if (is_string($value)) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);

            return true;
        }

        return parent::bindValue($cell, $value);
    }

    public function styles(Worksheet $sheet): void
    {
        $lastColumn = $sheet->getHighestColumn();
        $sheet->getStyle('A1:'.$lastColumn.'1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF4338CA']],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(25);
        $sheet->freezePane('A2');
        $sheet->setAutoFilter($sheet->calculateWorksheetDimension());

        foreach ($this->report->headings as $index => $heading) {
            $column = Coordinate::stringFromColumnIndex($index + 1);

            if (in_array($heading, ['Alamat', 'Keterangan'], true)) {
                $sheet->getColumnDimension($column)->setAutoSize(false)->setWidth(40);
                $sheet->getStyle($column)->getAlignment()->setWrapText(true);
            }

            if ($heading === 'Harga (Rp)' && $sheet->getHighestRow() > 1) {
                $sheet->getStyle($column.'2:'.$column.$sheet->getHighestRow())->getNumberFormat()->setFormatCode('#,##0');
            }
        }
    }
}
