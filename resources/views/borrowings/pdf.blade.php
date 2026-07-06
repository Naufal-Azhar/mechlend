<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Peminjaman #{{ $borrowing->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #1e293b; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #06b6d4; padding-bottom: 10px; }
        .header h1 { color: #06b6d4; margin: 0; }
        .header p { color: #64748b; margin: 4px 0; }
        table { width: 100%; border-collapse: collapse; margin: 16px 0; }
        th, td { border: 1px solid #e2e8f0; padding: 8px; text-align: left; }
        th { background: #f1f5f9; }
        .info { margin: 16px 0; }
        .info div { margin: 4px 0; }
    </style>
</head>
<body>
    <div class="header">
        <h1>MechaLend</h1>
        <p>Bukti Peminjaman Alat — Laboratorium Mekatronika</p>
        <p>#{{ $borrowing->id }} | {{ $borrowing->created_at->format('d M Y H:i') }}</p>
    </div>

    <div class="info">
        <div><strong>Nama Peminjam:</strong> {{ $borrowing->user->name }}</div>
        <div><strong>NIM/NIDN:</strong> {{ $borrowing->user->nim_nidn }}</div>
        <div><strong>Tanggal Pinjam:</strong> {{ $borrowing->borrow_date->format('d M Y') }}</div>
        <div><strong>Tanggal Kembali:</strong> {{ $borrowing->return_date->format('d M Y') }}</div>
        <div><strong>Status:</strong> {{ $borrowing->status }}</div>
        <div><strong>Keperluan:</strong> {{ $borrowing->notes ?? '-' }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Alat</th>
                <th>Nomor Seri</th>
                <th>Jumlah</th>
            </tr>
        </thead>
        <tbody>
            @foreach($borrowing->equipments as $i => $equipment)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $equipment->name }}</td>
                    <td>{{ $equipment->serial_number }}</td>
                    <td>{{ $equipment->pivot->quantity }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p style="margin-top: 40px; text-align: right;">_________________________<br>Tanda Tangan Laboran</p>
</body>
</html>
