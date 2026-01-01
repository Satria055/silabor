<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Cetak Laporan' ?></title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Peminjaman Laboratorium</h2>
    <p><strong>Periode:</strong> <?= date('d F Y', strtotime($startDate)) ?> - <?= date('d F Y', strtotime($endDate)) ?></p>
    <table>
        <thead>
            <tr>
                <th>Pemesan</th>
                <th>Laboratorium</th>
                <th>Kegiatan</th>
                <th>Waktu Mulai</th>
                <th>Waktu Selesai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bookings as $booking): ?>
            <tr>
                <td><?= esc($booking['pemesan']) ?></td>
                <td><?= esc($booking['labs_booked']) ?></td>
                <td><?= esc($booking['judul_kegiatan']) ?></td>
                <td><?= date('d M Y, H:i', strtotime($booking['waktu_mulai'])) ?></td>
                <td><?= date('d M Y, H:i', strtotime($booking['waktu_selesai'])) ?></td>
                <td><?= ucfirst($booking['status']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <script>
        // Otomatis membuka dialog print saat halaman dimuat
        window.print();
    </script>
</body>
</html>