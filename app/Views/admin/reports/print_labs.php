<!DOCTYPE html>
<html lang="en">
<head>
<title>Cetak Laporan Laboratorium</title>
<style>
body{font-family:Arial,sans-serif}table{width:100%;border-collapse:collapse}th,td{border:1px solid #000;padding:8px;text-align:left}h2{text-align:center}
</style>
</head>
<body>
<h2>Laporan Data Laboratorium</h2>
<table>
<thead>
<tr>
	<th>Nama Lab</th>
	<th>Kapasitas</th>
	<th>Penanggung Jawab</th>
</tr>
</thead>
<tbody>
<?php foreach($labs as $lab):?>
<tr>
	<td>
<?= esc($lab['nama_lab'])?></td>
	<td>
<?= esc($lab['kapasitas'])?></td>
	<td>
<?= esc($lab['penanggung_jawab'])?></td>
</tr>
<?php endforeach;?></tbody>
</table>
<script>window.print();</script>
</body>
</html>