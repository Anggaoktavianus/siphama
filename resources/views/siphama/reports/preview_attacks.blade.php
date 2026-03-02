<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; font-size: 14px; }
        .header h3 { margin: 2px 0; font-size: 12px; }
        .meta { margin-bottom: 15px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 4px; text-align: center; vertical-align: middle; }
        th { background-color: #D9E1F2; font-weight: bold; }

        .text-start { text-align: left; }
        .text-end { text-align: right; }
        .text-center { text-align: center; }

        .badge { padding: 2px 4px; border-radius: 3px; color: white; font-size: 9px; }
        .bg-info { background-color: #0dcaf0; }
        .bg-warning { background-color: #ffc107; color: #000; }
        .bg-danger { background-color: #dc3545; }
        .bg-dark { background-color: #212529; }

        @media print {
            .no-print { display: none; }
            @page { size: landscape; }
        }

        /* Freeze first column if needed, but for print let it flow */
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 10px; text-align: right;">
        <button onclick="window.print()" style="padding: 5px 15px; cursor: pointer;">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h2>KEADAAN SERANGAN OPT DAN LUAS PENGENDALIAN</h2>
        <h3>KOMODITAS TANAMAN PANGAN</h3>
        <h3>BPTPHP JAWA TENGAH</h3>
        <p style="margin-top: 5px;">Periode Pengamatan: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <!-- Row 1 Headers -->
            <tr>
                <th rowspan="2" width="3%">No</th>
                <th rowspan="2" width="10%">Kabupaten</th>
                <th rowspan="2" width="5%">Kode Kom</th>
                <th rowspan="2" width="8%">Komoditas</th>
                <th rowspan="2" width="8%">Varietas</th>
                <th rowspan="2" width="5%">Luas</th>
                <th rowspan="2" width="5%">Umur Tanaman</th>
                <th rowspan="2" width="5%">Kode OPT</th>
                <th rowspan="2" width="10%">Jenis OPT</th>

                <th colspan="5">SISA SERANGAN</th>
                <th rowspan="2" width="5%">Luas Terkendali</th>
                <th rowspan="2" width="5%">Luas Panen</th>

                <th colspan="5">TAMBAH SERANGAN</th>
                <th colspan="5">PENGENDALIAN</th>
                <th colspan="5">KEADAAN SERANGAN</th>
                <th rowspan="2" width="5%">Luas Waspada</th>
            </tr>
            <!-- Row 2 Headers -->
            <tr>
                <!-- SISA SERANGAN Sub-columns -->
                <th width="4%">Ringan</th>
                <th width="4%">Sedang</th>
                <th width="4%">Berat</th>
                <th width="4%">PUSO</th>
                <th width="4%">Jumlah</th>

                <!-- TAMBAH SERANGAN Sub-columns -->
                <th width="4%">Ringan</th>
                <th width="4%">Sedang</th>
                <th width="4%">Berat</th>
                <th width="4%">PUSO</th>
                <th width="4%">Jumlah</th>

                <!-- PENGENDALIAN Sub-columns -->
                <th width="4%">Kimia</th>
                <th width="4%">Hayati</th>
                <th width="4%">Eradikasi</th>
                <th width="4%">Lain</th>
                <th width="4%">Jumlah</th>

                <!-- KEADAAN SERANGAN Sub-columns -->
                <th width="4%">Ringan</th>
                <th width="4%">Sedang</th>
                <th width="4%">Berat</th>
                <th width="4%">PUSO</th>
                <th width="4%">Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
            @php
                $plantingArea = $item->plantingArea;
                $control = $item->pestControls->first(); // Get first control record if exists
                // Use regency from PestAttack first (if available for new data), else fallback
                $regencyName = $item->regency->name ?? $plantingArea?->regency?->name 
                    ?? ($item->regency_id ? \App\Models\Regency::find($item->regency_id)?->name : '-');
                
                // Use new fields if available, else fallback to PlantingArea
                $commodityCode = $item->commodity->code ?? $plantingArea?->commodity?->code ?? '-';
                $commodityName = $item->commodity->name ?? $plantingArea?->commodity?->name ?? '-';
                $variety = '-';
                if ($item->varieties && $item->varieties->isNotEmpty()) {
                    $variety = $item->varieties->pluck('name')->implode(', ');
                } elseif (!empty($item->variety_text)) {
                    $variety = $item->variety_text;
                } elseif ($plantingArea) {
                    $variety = $plantingArea->variety_text ?? $plantingArea->variety?->name ?? '-';
                }
                
                $area = $item->total_area > 0 ? $item->total_area : ($plantingArea?->total_area ?? 0);
            @endphp
            <tr>
                <td>{{ $index + 1 }}</td>
                <td class="text-start">{{ $regencyName }}</td>
                <td>{{ $commodityCode }}</td>
                <td>{{ $commodityName }}</td>
                <td>{{ $variety }}</td>
                <td class="text-end">{{ number_format($area, 2) }}</td>
                <td>{{ $plantingArea?->planting_age_text ?? '-' }}</td>
                <td>{{ $item->pestType->code ?? '-' }}</td>
                <td class="text-start">{{ $item->pestType->name ?? '-' }}</td>

                <!-- SISA SERANGAN -->
                <td class="text-end">{{ number_format($item->remaining_light, 2) }}</td>
                <td class="text-end">{{ number_format($item->remaining_moderate, 2) }}</td>
                <td class="text-end">{{ number_format($item->remaining_severe, 2) }}</td>
                <td class="text-end">{{ number_format($item->remaining_puso, 2) }}</td>
                <td class="text-end bg-warning" style="--bs-bg-opacity: .2;">{{ number_format($item->total_remaining, 2) }}</td>

                <td class="text-end">{{ number_format($item->controlled_area, 2) }}</td>
                <td class="text-end">{{ number_format($item->harvested_area, 2) }}</td>

                <!-- TAMBAH SERANGAN -->
                <td class="text-end">{{ number_format($item->new_light, 2) }}</td>
                <td class="text-end">{{ number_format($item->new_moderate, 2) }}</td>
                <td class="text-end">{{ number_format($item->new_severe, 2) }}</td>
                <td class="text-end">{{ number_format($item->new_puso, 2) }}</td>
                <td class="text-end bg-warning" style="--bs-bg-opacity: .2;">{{ number_format($item->total_new, 2) }}</td>

                <!-- PENGENDALIAN -->
                <td class="text-end">{{ number_format($control->pesticide_chemical_area ?? 0, 2) }}</td>
                <td class="text-end">{{ number_format($control->pesticide_biological_area ?? 0, 2) }}</td>
                <td class="text-end">{{ number_format($control->eradication_area ?? 0, 2) }}</td>
                <td class="text-end">{{ number_format($control->other_method_area ?? 0, 2) }}</td>
                <td class="text-end bg-warning" style="--bs-bg-opacity: .2;">{{ number_format($control->total_control_area ?? 0, 2) }}</td>

                <!-- KEADAAN SERANGAN -->
                <td class="text-end">{{ number_format($item->final_light, 2) }}</td>
                <td class="text-end">{{ number_format($item->final_moderate, 2) }}</td>
                <td class="text-end">{{ number_format($item->final_severe, 2) }}</td>
                <td class="text-end">{{ number_format($item->final_puso, 2) }}</td>
                <td class="text-end bg-info" style="--bs-bg-opacity: .2; font-weight: bold;">{{ number_format($item->total_final, 2) }}</td>

                <td class="text-end">{{ number_format($item->alert_area, 2) }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="31" class="text-center">Tidak ada data serangan pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f2f2f2; font-weight: bold;">
                <td colspan="5" class="text-center">TOTAL</td>
                <td class="text-end">{{ number_format($data->sum(fn($item) => $item->total_area > 0 ? $item->total_area : ($item->plantingArea->total_area ?? 0)), 2) }}</td>
                <td colspan="3"></td>

                <!-- SISA TOTAL -->
                <td class="text-end">{{ number_format($data->sum('remaining_light'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('remaining_moderate'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('remaining_severe'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('remaining_puso'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('total_remaining'), 2) }}</td>

                <td class="text-end">{{ number_format($data->sum('controlled_area'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('harvested_area'), 2) }}</td>

                <!-- TAMBAH TOTAL -->
                <td class="text-end">{{ number_format($data->sum('new_light'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('new_moderate'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('new_severe'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('new_puso'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('total_new'), 2) }}</td>


                <!-- PENGENDALIAN TOTAL (Complex relation sum, approximated for preview) -->
                <!-- Note: Ideally strict summation, but blade logic limited for embedded relations sum -->
                {{-- <td colspan="4" class="text-center">-</td>  --}}
                <td class="text-end">{{  number_format( $data->flatMap(fn($item) => $item->pestControls)->sum('pesticide_chemical_area'), 2) }}</td>
                <td class="text-end">{{  number_format( $data->flatMap(fn($item) => $item->pestControls)->sum('pesticide_biological_area'), 2) }}</td>
                <td class="text-end">{{  number_format( $data->flatMap(fn($item) => $item->pestControls)->sum('eradication_area'), 2) }}</td>
                <td class="text-end">{{  number_format( $data->flatMap(fn($item) => $item->pestControls)->sum('other_method_area'), 2) }}</td>
                <td class="text-end">{{  number_format( $data->flatMap(fn($item) => $item->pestControls)->sum('total_method'), 2) }}</td>

                <!-- AKHIR TOTAL -->
                <td class="text-end">{{ number_format($data->sum('final_light'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('final_moderate'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('final_severe'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('final_puso'), 2) }}</td>
                <td class="text-end">{{ number_format($data->sum('total_final'), 2) }}</td>

                <td class="text-end">{{ number_format($data->sum('alert_area'), 2) }}</td>
            </tr>
        </tfoot>
    </table>

    <div style="margin-top: 10px; font-size: 9px; color: #666;">
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }} | Login: {{ auth()->user()->username ?? 'Guest' }}</p>
    </div>
</body>
</html>
