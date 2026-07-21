<!doctype html>
<html>
<head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:11px;color:#0f172a}table{width:100%;border-collapse:collapse}th,td{border:1px solid #cbd5e1;padding:6px;text-align:left}th{background:#f1f5f9}</style></head>
<body>
<h2>Rekap Punishment</h2>
<table><thead><tr><th>Tanggal</th><th>Nama</th><th>Kelas</th><th>Jurusan</th><th>Angkatan</th><th>Punishment</th><th>Poin</th><th>Deskripsi</th></tr></thead><tbody>
@foreach ($records as $record)
<tr><td>{{ $record->recorded_on->format('Y-m-d') }}</td><td>{{ $record->student->name }}</td><td>{{ $record->student->classroom->name }}</td><td>{{ $record->student->classroom->major->name }}</td><td>{{ $record->student->classroom->cohort }}</td><td>{{ $record->punishmentType->name }}</td><td>{{ $record->points }}</td><td>{{ $record->description }}</td></tr>
@endforeach
</tbody></table>
</body>
</html>
