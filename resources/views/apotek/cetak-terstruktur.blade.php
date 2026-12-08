<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Resep - {{ $resep->pasien->nama }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; margin: 24px; color:#111827; }
        .header { text-align:center; border-bottom:2px solid #065f46; padding-bottom:12px; margin-bottom:18px; }
        .header h2 { margin:0; color:#065f46; }
        table { width:100%; border-collapse:collapse; }
        th, td { padding:7px 6px; border-bottom:1px solid #ddd; text-align:left; }
        th { background:#f3f4f6; }
        .total { text-align:right; font-size:15px; font-weight:bold; margin-top:12px; }
        .meta td { border:0; padding:3px 0; }
        @media print { .no-print { display:none; } }
    </style>
</head>
<body onload="window.print()">
    <div class="no-print" style="margin-bottom:15px"><button onclick="window.print()">Cetak Resep</button></div>
    <div class="header">
        <h2>RS CIPTA MEDIKA DUBY</h2>
        <div>SIMRS - Lembar Resep & Rincian Obat</div>
    </div>

    <table class="meta">
        <tr><td><strong>No. RM</strong>: {{ $resep->pasien->no_rm }}</td><td><strong>Tanggal</strong>: {{ $resep->created_at->format('d/m/Y H:i') }}</td></tr>
        <tr><td><strong>Pasien</strong>: {{ $resep->pasien->nama }}</td><td><strong>Dokter</strong>: {{ $resep->dokter->name }}</td></tr>
        <tr><td><strong>Poli</strong>: {{ $resep->pendaftaran->poli ?? '-' }}</td><td><strong>Status</strong>: {{ strtoupper($resep->status) }}</td></tr>
    </table>

    <h3>Detail Resep</h3>
    <table>
        <thead><tr><th>Obat</th><th>Jumlah</th><th>Dosis</th><th>Aturan Pakai</th><th>Harga</th><th>Subtotal</th></tr></thead>
        <tbody>
            @foreach($resep->details as $detail)
                <tr>
                    <td>{{ $detail->obat->nama_obat ?? '-' }}@if(!empty($detail->obat->perusahaan))<span class="text-xs text-gray-500"> ({{ $detail->obat->perusahaan }})</span>@endif</td>
                    <td>{{ $detail->jumlah }} {{ $detail->obat->satuan ?? '' }}</td>
                    <td>{{ $detail->dosis }}</td>
                    <td>{{ $detail->aturan_pakai }}</td>
                    <td>Rp{{ number_format($detail->harga_satuan, 0, ',', '.') }}</td>
                    <td>Rp{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <div class="total">Total Obat: Rp{{ number_format($resep->total_harga, 0, ',', '.') }}</div>

    <div style="margin-top:45px; display:flex; justify-content:space-between;">
        <div><p>Dokter</p><br><br><p>( {{ $resep->dokter->name }} )</p></div>
        <div style="text-align:right"><p>Petugas Farmasi</p><br><br><p>( {{ $resep->diprosesOleh->name ?? '________________' }} )</p></div>
    </div>
</body>
</html>
