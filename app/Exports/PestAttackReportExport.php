<?php

namespace App\Exports;

use App\Models\PestAttack;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;

use Illuminate\Support\Facades\DB;

class PestAttackReportExport implements FromCollection, WithHeadings, WithStyles, WithColumnWidths, WithTitle
{
    protected $filters;
    protected $periodName;
    
    public function __construct($filters = [])
    {
        $this->filters = $filters;
        
        // Get period name for header
        if (isset($filters['observation_period_id'])) {
            $period = \App\Models\ObservationPeriod::find($filters['observation_period_id']);
            $this->periodName = $period ? $period->name : 'All Periods';
        } else {
            $this->periodName = 'All Periods';
        }
    }
    
    /**
     * Return collection of data matching CSV format
     */
    public function collection()
    {
        $query = PestAttack::with([
            'plantingArea.regency',
            'plantingArea.commodity', 
            'plantingArea.variety',
            'commodity',
            'regency', // Eager load direct regency
            'pestType',
            'pestControls'
        ]);
        
        // Apply filters
        if (!empty($this->filters['observation_period_id'])) {
            $query->where('observation_period_id', $this->filters['observation_period_id']);
        }
        
        if (!empty($this->filters['regency_id'])) {
            $query->where(function($q) {
                $q->where('regency_id', $this->filters['regency_id'])
                  ->orWhereHas('plantingArea', function($sq) {
                      $sq->where('regency_id', $this->filters['regency_id']);
                  });
            });
        }
        
        if (!empty($this->filters['commodity_id'])) {
            $query->where('commodity_id', $this->filters['commodity_id']);
        }
        
        if (!empty($this->filters['pest_type_id'])) {
            $query->where('pest_type_id', $this->filters['pest_type_id']);
        }
        
        // Sorting matching the Preview (Pest Type Code > Regency Name)
        // Use left joins to include records without planting_area_id
        $query->leftJoin('planting_areas', 'pest_attacks.planting_area_id', '=', 'planting_areas.id')
              ->join('pest_types', 'pest_attacks.pest_type_id', '=', 'pest_types.id')
              ->leftJoin('regencies', function($join) {
                   $join->on('regencies.id', '=', DB::raw('COALESCE(planting_areas.regency_id, pest_attacks.regency_id)'));
               })
              ->select('pest_attacks.*')
              ->orderBy('pest_types.code')
              ->orderBy('regencies.name');
        
        $attacks = $query->get();
        
        // Format data to match CSV columns (32 columns)
        $data = collect();
        $no = 1;
        
        foreach ($attacks as $attack) {
            $plantingArea = $attack->plantingArea;
            $control = $attack->pestControls->first(); // Get first control record
            
            // Resolve values with fallbacks
            $regencyName = $attack->regency->name ?? $plantingArea?->regency?->name ?? '-';
            $commodityCode = $attack->commodity->code ?? $plantingArea?->commodity?->code ?? '-';
            $commodityName = $attack->commodity->name ?? $plantingArea?->commodity?->name ?? '-';
            
            // Resolve Variety: Check varieties pivot first, then variety_text, then plantingArea
            $variety = '-';
            if ($attack->varieties->isNotEmpty()) {
                $variety = $attack->varieties->pluck('name')->implode(', ');
            } elseif (!empty($attack->variety_text)) {
                $variety = $attack->variety_text;
            } elseif ($plantingArea) {
                $variety = $plantingArea->variety_text ?? $plantingArea->variety?->name ?? '-';
            }

            $area = $attack->total_area > 0 ? $attack->total_area : ($plantingArea?->total_area ?? 0);

            $data->push([
                $no++, // No
                $regencyName, // Kabupaten
                $commodityCode, // Kode Kom
                $commodityName, // Komoditas
                $variety, // Varietas
                $area, // Luas
                $plantingArea->planting_age_text ?? '-', // Umur Tanaman (Keep from PlantingArea for now, or add field later if needed)
                $attack->pestType->code ?? '-', // Kode OPT
                $attack->pestType->name ?? '-', // Jenis OPT
                
                // SISA SERANGAN
                $attack->remaining_light ?? 0,
                $attack->remaining_moderate ?? 0,
                $attack->remaining_severe ?? 0,
                $attack->remaining_puso ?? 0,
                $attack->total_remaining ?? 0, // Jumlah Sisa
                
                $attack->controlled_area ?? 0, // Luas Terkendali
                $attack->harvested_area ?? 0, // Luas Panen
                
                // TAMBAH SERANGAN
                $attack->new_light ?? 0,
                $attack->new_moderate ?? 0,
                $attack->new_severe ?? 0,
                $attack->new_puso ?? 0,
                $attack->total_new ?? 0, // Jumlah Tambah
                
                // PENGENDALIAN
                $control->pesticide_chemical_area ?? 0,
                $control->pesticide_biological_area ?? 0,
                $control->eradication_area ?? 0,
                $control->other_method_area ?? 0,
                
                // KEADAAN SERANGAN AKHIR
                $attack->final_light ?? 0,
                $attack->final_moderate ?? 0,
                $attack->final_severe ?? 0,
                $attack->final_puso ?? 0,
                $attack->total_final ?? 0, // Jumlah Akhir
                
                $attack->alert_area ?? 0, // Luas Waspada
            ]);
        }
        
        return $data;
    }
    
    /**
     * Return header rows matching CSV format
     */
    public function headings(): array
    {
        return [
            // Row 1: Title
            ['KEADAAN SERANGAN OPT DAN LUAS PENGENDALIAN'],
            // Row 2: Subtitle
            ['KOMODITAS TANAMAN PANGAN'],
            // Row 3: Source
            ['BPTPHP JAWA TENGAH'],
            // Row 4: Period
            ['Periode Pengamatan : ' . $this->periodName],
            // Row 5: Empty
            [''],
            // Row 6-7: Column headers
            [
                'No', 'Kabupaten', 'Kode Kom', 'Komoditas', 'Varietas', 'Luas', 'Umur Tanaman', 
                'Kode OPT', 'Jenis OPT',
                'SISA SERANGAN', '', '', '', '',
                'Luas Terkendali', 'Luas Panen',
                'TAMBAH SERANGAN', '', '', '', '',
                'PENGENDALIAN', '', '', '',
                'KEADAAN SERANGAN', '', '', '', '',
                'Luas Waspada'
            ],
            [
                '', '', '', '', '', '', '',
                '', '',
                'Ringan', 'Sedang', 'Berat', 'PUSO', 'Jumlah',
                '', '',
                'Ringan', 'Sedang', 'Berat', 'PUSO', 'Jumlah',
                'Kimia', 'Hayati', 'Eradikasi', 'Lain',
                'Ringan', 'Sedang', 'Berat', 'PUSO', 'Jumlah',
                ''
            ],
        ];
    }
    
    /**
     * Apply styles to match CSV format
     */
    public function styles(Worksheet $sheet)
    {
        // Title rows (1-4)
        $sheet->mergeCells('A1:AF1');
        $sheet->mergeCells('A2:AF2');
        $sheet->mergeCells('A3:AF3');
        $sheet->mergeCells('A4:AF4');
        
        $sheet->getStyle('A1:A4')->applyFromArray([
            'font' => ['bold' => true, 'size' => 12],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        
        // Header rows (6-7)
        $sheet->getStyle('A6:AF7')->applyFromArray([
            'font' => ['bold' => true],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => 'D9E1F2']
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
        
        // Merge header cells
        $sheet->mergeCells('A6:A7'); // No
        $sheet->mergeCells('B6:B7'); // Kabupaten
        $sheet->mergeCells('C6:C7'); // Kode Kom
        $sheet->mergeCells('D6:D7'); // Komoditas
        $sheet->mergeCells('E6:E7'); // Varietas
        $sheet->mergeCells('F6:F7'); // Luas
        $sheet->mergeCells('G6:G7'); // Umur
        $sheet->mergeCells('H6:H7'); // Kode OPT
        $sheet->mergeCells('I6:I7'); // Jenis OPT
        
        $sheet->mergeCells('J6:N6'); // SISA SERANGAN
        $sheet->mergeCells('O6:O7'); // Terkendali
        $sheet->mergeCells('P6:P7'); // Panen
        $sheet->mergeCells('Q6:U6'); // TAMBAH SERANGAN
        $sheet->mergeCells('V6:Y6'); // PENGENDALIAN
        $sheet->mergeCells('Z6:AD6'); // KEADAAN AKHIR
        $sheet->mergeCells('AE6:AE7'); // Waspada
        
        // Data rows borders
        $lastRow = $sheet->getHighestRow();
        $sheet->getStyle('A8:AE' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                ],
            ],
        ]);
        
        // Number format for numeric columns
        $sheet->getStyle('F8:AE' . $lastRow)->getNumberFormat()
            ->setFormatCode('#,##0.00');
        
        return $sheet;
    }
    
    /**
     * Set column widths
     */
    public function columnWidths(): array
    {
        return [
            'A' => 5,  // No
            'B' => 15, // Kabupaten
            'C' => 10, // Kode Kom
            'D' => 15, // Komoditas
            'E' => 15, // Varietas
            'F' => 10, // Luas
            'G' => 12, // Umur
            'H' => 10, // Kode OPT
            'I' => 25, // Jenis OPT
            'J' => 10, // Sisa Ringan
            'K' => 10, // Sisa Sedang
            'L' => 10, // Sisa Berat
            'M' => 10, // Sisa PUSO
            'N' => 10, // Sisa Jumlah
            'O' => 12, // Terkendali
            'P' => 10, // Panen
            'Q' => 10, // Tambah Ringan
            'R' => 10, // Tambah Sedang
            'S' => 10, // Tambah Berat
            'T' => 10, // Tambah PUSO
            'U' => 10, // Tambah Jumlah
            'V' => 10, // Kimia
            'W' => 10, // Hayati
            'X' => 12, // Eradikasi
            'Y' => 10, // Lain
            'Z' => 10, // Akhir Ringan
            'AA' => 10, // Akhir Sedang
            'AB' => 10, // Akhir Berat
            'AC' => 10, // Akhir PUSO
            'AD' => 10, // Akhir Jumlah
            'AE' => 12, // Waspada
        ];
    }
    
    /**
     * Set sheet title
     */
    public function title(): string
    {
        return 'Laporan Serangan OPT';
    }
}
