<!DOCTYPE html>
<html lang="en">
<head>
<title>Cetak Laporan Pengguna</title>
<style>
body{font-family:Arial,sans-serif}table{width:100%;border-collapse:collapse}th,td{border:1px solid #000;padding:8px;text-align:left}h2{text-align:center}
</style>
</head>
<body>
<h2>Laporan Data Pengguna</h2>
<table>
<thead>
<tr>
	<th>Nama Lengkap</th>
	<th>Username</th>
	<th>Email</th>
	<th>Nomor HP</th>
</tr>
</thead>
<tbody>
<?php foreach($users as $user):?>
<tr>
	<td>
<?= esc($user['nama_lengkap'])?></td>
	<td>
<?= esc($user['username'])?></td>
	<td>
<?= esc($user['email'])?></td>
	<td>
<?= esc($user['nomor_hp'])?></td>
</tr>
<?php endforeach;?></tbody>
</table>
<script>window.print();</script>
</body>
</html>