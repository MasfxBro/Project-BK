<?php

namespace App\Support\Exports;

use App\Models\PunishmentRecord;
use App\Support\Filters\TransactionRecordFilter;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PunishmentRecordsExport implements FromCollection, ShouldAutoSize, WithHeadings
{
    public function __construct(
        private readonly array $filters = [],
        private readonly ?TransactionRecordFilter $recordFilter = null
    ) {}

    public function collection(): Collection
    {
        return ($this->recordFilter ?? new TransactionRecordFilter)
            ->applyPunishmentFilters(PunishmentRecord::query(), $this->filters)
            ->select(['id', 'student_id', 'punishment_type_id', 'points', 'description', 'recorded_on'])
            ->with(['student:id,classroom_id,name', 'student.classroom:id,major_id,name,cohort', 'student.classroom.major:id,name', 'punishmentType:id,name'])
            ->latest('recorded_on')
            ->get()
            ->map(fn (PunishmentRecord $record) => [
                'recorded_on' => $record->recorded_on->format('Y-m-d'),
                'student' => $record->student->name,
                'classroom' => $record->student->classroom->name,
                'major' => $record->student->classroom->major->name,
                'cohort' => $record->student->classroom->cohort,
                'type' => $record->punishmentType->name,
                'points' => $record->points,
                'description' => $record->description,
            ]);
    }

    public function headings(): array
    {
        return ['Tanggal', 'Nama', 'Kelas', 'Jurusan', 'Angkatan', 'Jenis Punishment', 'Poin', 'Deskripsi'];
    }
}
