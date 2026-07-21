<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #0f172a; }
        h2 { margin: 0 0 16px; text-align: center; font-size: 18px; }
        h3 { margin: 18px 0 8px; font-size: 14px; color: #1e293b; }
        h4 { margin: 12px 0 6px; font-size: 12px; color: #334155; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #cbd5e1; padding: 6px; text-align: left; }
        th { background: #f1f5f9; }
        .number { text-align: center; width: 44px; }
        .points { text-align: right; width: 80px; }
    </style>
</head>
<body>
    <h2>Rekap Poin Reward dan Punishment</h2>

    @foreach ($groupedStudents as $cohort => $classrooms)
        <h3>Angkatan {{ $cohort }}</h3>

        @foreach ($classrooms as $classroomName => $students)
            @php($firstStudent = $students->first())
            <h4>Kelas {{ $classroomName }} - {{ $firstStudent?->classroom?->major?->name }}</h4>
            <table>
                <thead>
                    <tr>
                        <th class="number">Absen</th>
                        <th>Nama</th>
                        <th class="points">Reward</th>
                        <th class="points">Punishment</th>
                        <th class="points">Total Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        @php($reward = (int) ($student->total_reward ?? 0))
                        @php($punishment = (int) ($student->total_punishment ?? 0))
                        <tr>
                            <td class="number">{{ $loop->iteration }}</td>
                            <td>{{ $student->name }}</td>
                            <td class="points">{{ $reward }}</td>
                            <td class="points">{{ $punishment }}</td>
                            <td class="points">{{ $reward + $punishment }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @endforeach

    @if ($groupedStudents->isEmpty())
        <table>
            <tbody>
                <tr><td>Belum ada data siswa.</td></tr>
            </tbody>
        </table>
    @endif
</body>
</html>
