<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Pemasukan</title>
</head>
<body>
    <h1>Riwayat Pemasukan Keuangan</h1>

    @if($incomes->isEmpty())
        <p>Belum ada data pemasukan.</p>
    @else
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Sumber (Source)</th>
                    <th>Jumlah (Amount)</th>
                </tr>
            </thead>
            <tbody>
                @foreach($incomes as $index => $income)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $income->source }}</td>
                        <td>Rp {{ number_format($income->amount, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>