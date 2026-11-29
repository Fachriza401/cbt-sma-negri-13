<?php

namespace App\Exports;

use App\Services\RecapService;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RecapExport implements FromCollection, ShouldAutoSize, WithHeadings, WithStyles
{
    public function __construct(protected Builder $query, protected RecapService $service) {}

    public function collection()
    {
        return $this->service->rows($this->query);
    }

    public function headings(): array
    {
        return ['Nama Siswa', 'NISN', 'Kelas', 'Ruang', 'Paket Ujian', 'Mapel', 'Status', 'Nilai', 'Benar', 'Total Soal', 'Pelanggaran', 'Dikumpulkan'];
    }

    public function styles(Worksheet $sheet): array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
