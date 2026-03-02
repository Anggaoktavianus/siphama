<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h2 { margin: 0; }
        .meta { margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #333; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
        .text-center { text-align: center; }
        .text-end { text-align: right; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px; text-align: right;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">Cetak / Simpan PDF</button>
    </div>

    <div class="header">
        <h2>{{ $title }}</h2>
        <p>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Tanggal</th>
                <th width="15%">Lokasi</th>
                <th width="15%">OPT Sasaran</th>
                <th width="15%">Metode</th>
                <th width="10%">Luas (Ha)</th>
                <th width="10%">Biaya</th>
                <th width="20%">Pestisida (Jika Ada)</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->control_date->format('d/m/Y') }}</td>
                <td>
                    @if($item->pestAttack->plantingArea?->village)
                        {{ $item->pestAttack->plantingArea->village->name }}<br>
                        <small>{{ $item->pestAttack->plantingArea->village->district->name ?? '-' }}</small>
                    @elseif($item->pestAttack->village_id)
                        {{ \App\Models\Village::find($item->pestAttack->village_id)?->name ?? '-' }}<br>
                        <small>{{ $item->pestAttack->district_id ? \App\Models\District::find($item->pestAttack->district_id)?->name : '-' }}</small>
                    @else
                        Lokasi Tidak Diketahui
                    @endif
                </td>
                <td>{{ $item->pestAttack->pestType->name }}</td>
                <td>{{ ucfirst($item->control_method) }}</td>
                <td class="text-end">{{ number_format($item->control_area, 2) }}</td>
                <td class="text-end">Rp {{ number_format($item->cost) }}</td>
                <td>
                    @if($item->pesticides->isNotEmpty())
                        <ul style="padding-left: 15px; margin: 0;">
                        @foreach($item->pesticides as $pest)
                            <li>{{ $pest->name }} ({{ $pest->pivot->quantity }} L)</li>
                        @endforeach
                        </ul>
                    @else
                        -
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data pengendalian pada periode ini.</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" class="text-end"><strong>Total:</strong></td>
                <td class="text-end"><strong>{{ number_format($data->sum('control_area'), 2) }} Ha</strong></td>
                <td class="text-end"><strong>Rp {{ number_format($data->sum('cost')) }}</strong></td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    
    <div style="margin-top: 30px; text-align: right;">
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
    </div>
</body>
</html>
