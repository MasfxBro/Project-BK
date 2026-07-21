<?php

namespace App\Support\Exports;

use App\Models\Student;
use App\Support\Filters\StudentFilter;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StudentRecapExport implements FromArray, ShouldAutoSize, WithStyles
{
    public function __construct(
        private readonly array $filters = [],
        private readonly ?StudentFilter $studentFilter = null
    ) {}

    public function array(): array
    {
        $students = ($this->studentFilter ?? new StudentFilter)->apply(Student::query(), $this->filters, includeSearch: false)
            ->select(['id', 'classroom_id', 'name'])
            ->with(['classroom:id,major_id,name,cohort', 'classroom.major:id,name'])
            ->withSum('rewardRecords as total_reward', 'points')
            ->withSum('punishmentRecords as total_punishment', 'points')
            ->get()
            ->sortBy([
                fn (Student $student) => $student->classroom->cohort,
                fn (Student $student) => $student->classroom->name,
                fn (Student $student) => $student->name,
            ])
            ->values();

        $rows = [
            ['Rekap Poin Reward dan Punishment'],
            [],
        ];

        $students->groupBy([
            fn (Student $student) => $student->classroom->cohort,
            fn (Student $student) => $student->classroom->name,
        ])->each(function (Collection $classrooms, string|int $cohort) use (&$rows): void {
            $rows[] = ["Angkatan {$cohort}"];

            $classrooms->each(function (Collection $classStudents, string $classroomName) use (&$rows): void {
                $firstStudent = $classStudents->first();
                $major = $firstStudent?->classroom?->major?->name;

                $rows[] = ["Kelas {$classroomName}".($major ? " - {$major}" : '')];
                $rows[] = ['Absen', 'Nama', 'Reward', 'Punishment', 'Total Akhir'];

                foreach ($classStudents->values() as $index => $student) {
                    $reward = (int) ($student->total_reward ?? 0);
                    $punishment = (int) ($student->total_punishment ?? 0);

                    $rows[] = [
                        $index + 1,
                        $student->name,
                        $reward,
                        $punishment,
                        $reward + $punishment,
                    ];
                }

                $rows[] = [];
            });
        });

        if ($students->isEmpty()) {
            $rows[] = ['Belum ada data siswa.'];
        }

        return $rows;
    }

    public function styles(Worksheet $sheet): array
    {
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        foreach ($sheet->getRowIterator() as $row) {
            $rowIndex = $row->getRowIndex();
            $firstCell = (string) $sheet->getCell("A{$rowIndex}")->getValue();

            if (str_starts_with($firstCell, 'Angkatan ') || str_starts_with($firstCell, 'Kelas ')) {
                $sheet->mergeCells("A{$rowIndex}:E{$rowIndex}");
                $sheet->getStyle("A{$rowIndex}")->getFont()->setBold(true);
            }

            if ($firstCell === 'Absen') {
                $sheet->getStyle("A{$rowIndex}:E{$rowIndex}")->getFont()->setBold(true);
                $sheet->getStyle("A{$rowIndex}:E{$rowIndex}")->getFill()
                    ->setFillType('solid')
                    ->getStartColor()
                    ->setRGB('F1F5F9');
            }
        }

        return [];
    }
}
