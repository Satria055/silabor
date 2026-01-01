<!DOCTYPE html>
<html lang="en">
<head>
<title>Cetak Laporan Aset</title>
<style>
body{font-family:Arial,sans-serif}table{width:100%;border-collapse:collapse}th,td{border:1px solid #000;padding:8px;text-align:left}h2{text-align:center}
</style>
</head>
<body>
<h2>Laporan Data Aset</h2>
<table>
<thead>
<tr>
	<th>Kode Aset</th>
	<th>Nama Aset</th>
	<th>Laboratorium</th>
	<th>Status</th>
</tr>
</thead>
<tbody>
<?php foreach($assets as $asset):?>
<tr>
	<td>
<?= esc($asset['kode_aset'])?></td>
	<td>
<?= esc($asset['nama_aset'])?></td>
	<td>
<?= esc($asset['nama_lab'])?></td>
	<td>
<?= esc($asset['status'])?></td>
</tr>
<?php endforeach;?></tbody>
</table>
<script>window.print();</script>
</body>
</html>