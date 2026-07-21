<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Classroom;
use App\Models\Major;
use App\Models\PunishmentRecord;
use App\Models\PunishmentType;
use App\Models\RewardRecord;
use App\Models\RewardType;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $superAdmin = User::query()->updateOrCreate([
            'email' => 'superadmin@example.com',
        ], [
            'name' => 'Super Admin BK',
            'password' => Hash::make('password'),
            'role' => 'super_admin',
            'is_active' => true,
        ]);

        $admin = User::query()->updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin OSIS MPK',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        DB::transaction(function () use ($superAdmin, $admin): void {
            $majors = collect(['RPL', 'TKJ', 'DKV', 'AKL'])
                ->mapWithKeys(fn (string $name) => [
                    $name => Major::query()->firstOrCreate(['name' => $name]),
                ]);

            $classrooms = $this->seedClassrooms($majors);
            $students = $this->seedStudents($classrooms);
            $rewardTypes = $this->seedRewardTypes();
            $punishmentTypes = $this->seedPunishmentTypes();

            $this->seedRewardRecords($students, $rewardTypes, collect([$admin, $superAdmin]));
            $this->seedPunishmentRecords($students, $punishmentTypes, collect([$admin, $superAdmin]));
            $this->seedAuditLogs($admin, $superAdmin);
        });
    }

    private function seedClassrooms($majors)
    {
        $classroomBlueprints = [
            ['X RPL 1', 'RPL', '2026'],
            ['X TKJ 1', 'TKJ', '2026'],
            ['X DKV 1', 'DKV', '2026'],
            ['X AKL 1', 'AKL', '2026'],
            ['XI RPL 1', 'RPL', '2025'],
            ['XI TKJ 1', 'TKJ', '2025'],
            ['XI DKV 1', 'DKV', '2025'],
            ['XI AKL 1', 'AKL', '2025'],
            ['XII RPL 1', 'RPL', '2024'],
            ['XII TKJ 1', 'TKJ', '2024'],
            ['XII DKV 1', 'DKV', '2024'],
            ['XII AKL 1', 'AKL', '2024'],
        ];

        return collect($classroomBlueprints)->map(function (array $classroom) use ($majors) {
            return Classroom::query()->firstOrCreate([
                'name' => $classroom[0],
                'major_id' => $majors[$classroom[1]]->id,
                'cohort' => $classroom[2],
            ]);
        });
    }

    private function seedStudents($classrooms)
    {
        $firstNames = [
            'Ahmad', 'Aisyah', 'Akbar', 'Anisa', 'Bagas', 'Bella', 'Bima', 'Citra', 'Daffa', 'Dewi',
            'Eka', 'Elsa', 'Fajar', 'Farhan', 'Fitri', 'Gilang', 'Hana', 'Ilham', 'Indah', 'Intan',
            'Jihan', 'Kevin', 'Laras', 'Maya', 'Nadia', 'Naufal', 'Nayla', 'Putri', 'Rafi', 'Raka',
            'Rani', 'Reza', 'Rizky', 'Salsa', 'Satria', 'Tania', 'Tiara', 'Vina', 'Wahyu', 'Zahra',
        ];
        $lastNames = [
            'Pratama', 'Saputra', 'Ramadhan', 'Kusuma', 'Wijaya', 'Permana', 'Lestari', 'Maulana',
            'Santoso', 'Hidayat', 'Aulia', 'Fauzi', 'Nugraha', 'Utami', 'Pangestu', 'Oktaviani',
        ];

        $students = collect();
        $targetPerClass = 25;

        foreach ($classrooms as $classroom) {
            for ($number = 1; $number <= $targetPerClass; $number++) {
                $name = $firstNames[($number + $classroom->id) % count($firstNames)].' '
                    .$lastNames[($number * 3 + $classroom->id) % count($lastNames)].' '
                    .str_pad((string) $number, 2, '0', STR_PAD_LEFT);

                $student = Student::query()->where([
                    'classroom_id' => $classroom->id,
                    'name' => $name,
                ])->first();

                $students->push($student ?? Student::factory()->create([
                    'classroom_id' => $classroom->id,
                    'name' => $name,
                ]));
            }
        }

        return Student::query()
            ->whereIn('classroom_id', $classrooms->pluck('id'))
            ->orderBy('classroom_id')
            ->orderBy('name')
            ->get();
    }

    private function seedRewardTypes()
    {
        $types = [
            ['Juara 1 Lomba Akademik', 100, 'Prestasi akademik tingkat kota atau lebih tinggi.'],
            ['Juara 2 Lomba Akademik', 85, 'Prestasi akademik peringkat kedua.'],
            ['Juara 3 Lomba Akademik', 75, 'Prestasi akademik peringkat ketiga.'],
            ['Juara 1 Lomba Non Akademik', 90, 'Prestasi non akademik tingkat kota atau lebih tinggi.'],
            ['Juara 2 Lomba Non Akademik', 75, 'Prestasi non akademik peringkat kedua.'],
            ['Juara 3 Lomba Non Akademik', 65, 'Prestasi non akademik peringkat ketiga.'],
            ['Petugas Upacara Teladan', 35, 'Menjalankan tugas upacara dengan baik.'],
            ['Kehadiran Sempurna Bulanan', 40, 'Hadir penuh dalam satu bulan pembelajaran.'],
            ['Kebersihan Kelas Terbaik', 30, 'Berkontribusi menjaga kebersihan kelas.'],
            ['Sikap Disiplin Konsisten', 45, 'Menunjukkan kedisiplinan secara konsisten.'],
            ['Membantu Kegiatan Sekolah', 35, 'Aktif membantu kegiatan sekolah.'],
            ['Menjadi Tutor Sebaya', 45, 'Membantu teman dalam proses belajar.'],
            ['Karya Kreatif Terpilih', 55, 'Karya siswa terpilih pada kegiatan sekolah.'],
            ['Aktif Organisasi', 40, 'Aktif menjalankan tanggung jawab organisasi.'],
            ['Duta Literasi', 50, 'Berperan aktif dalam kegiatan literasi.'],
            ['Duta Kebersihan', 45, 'Berperan aktif menjaga lingkungan sekolah.'],
            ['Sopan Santun Teladan', 35, 'Menunjukkan perilaku santun dan positif.'],
            ['Pengumpulan Tugas Tepat Waktu', 25, 'Konsisten mengumpulkan tugas sesuai tenggat.'],
            ['Partisipasi Kegiatan BK', 30, 'Aktif mengikuti kegiatan bimbingan konseling.'],
            ['Apresiasi Khusus Guru BK', 60, 'Apresiasi khusus berdasarkan penilaian Guru BK.'],
        ];

        return collect($types)->map(fn (array $type) => RewardType::query()->updateOrCreate([
            'name' => $type[0],
        ], [
            'points' => $type[1],
            'description' => $type[2],
        ]));
    }

    private function seedPunishmentTypes()
    {
        $types = [
            ['Terlambat Masuk Sekolah', -20, 'Datang setelah waktu masuk sekolah.'],
            ['Tidak Memakai Atribut Lengkap', -15, 'Atribut seragam tidak lengkap.'],
            ['Tidak Mengikuti Upacara', -30, 'Tidak hadir dalam upacara tanpa keterangan.'],
            ['Meninggalkan Kelas Tanpa Izin', -40, 'Keluar kelas tanpa izin guru.'],
            ['Tidak Mengerjakan Tugas', -25, 'Tidak menyelesaikan tugas yang diberikan.'],
            ['Mengganggu Ketertiban Kelas', -30, 'Mengganggu proses pembelajaran.'],
            ['Membuang Sampah Sembarangan', -20, 'Tidak menjaga kebersihan lingkungan.'],
            ['Berkata Tidak Sopan', -35, 'Menggunakan bahasa yang tidak pantas.'],
            ['Membawa Barang Terlarang Ringan', -50, 'Membawa barang yang tidak sesuai aturan sekolah.'],
            ['Merusak Fasilitas Sekolah', -75, 'Merusak fasilitas milik sekolah.'],
            ['Tidak Hadir Tanpa Keterangan', -45, 'Absen tanpa informasi yang jelas.'],
            ['Bolos Jam Pelajaran', -55, 'Tidak mengikuti pelajaran tanpa izin.'],
            ['Tidak Mengikuti Piket', -20, 'Tidak menjalankan jadwal piket kelas.'],
            ['Rambut atau Penampilan Tidak Rapi', -15, 'Penampilan tidak sesuai tata tertib.'],
            ['Menggunakan Gawai Saat Pembelajaran', -30, 'Menggunakan gawai tanpa izin saat pelajaran.'],
            ['Menyontek Saat Evaluasi', -80, 'Melakukan kecurangan saat evaluasi.'],
            ['Berperilaku Tidak Jujur', -60, 'Melakukan tindakan tidak jujur.'],
            ['Konflik dengan Teman', -50, 'Terlibat konflik yang mengganggu ketertiban.'],
            ['Tidak Mematuhi Instruksi Guru', -35, 'Mengabaikan instruksi guru.'],
            ['Pelanggaran Khusus Guru BK', -90, 'Pelanggaran khusus berdasarkan penilaian Guru BK.'],
        ];

        return collect($types)->map(fn (array $type) => PunishmentType::query()->updateOrCreate([
            'name' => $type[0],
        ], [
            'points' => $type[1],
            'description' => $type[2],
        ]));
    }

    private function seedRewardRecords($students, $rewardTypes, $users): void
    {
        $descriptions = [
            'Juara 1 LKS Kota',
            'Membantu kegiatan literasi sekolah',
            'Menjadi petugas upacara dengan baik',
            'Aktif sebagai tutor sebaya',
            'Kehadiran penuh selama satu bulan',
            'Mewakili sekolah dalam lomba',
            'Menjaga kebersihan kelas secara konsisten',
            'Berpartisipasi aktif dalam kegiatan BK',
        ];

        $existing = RewardRecord::query()->count();
        for ($index = $existing; $index < 1000; $index++) {
            $type = $rewardTypes[$index % $rewardTypes->count()];

            RewardRecord::query()->create([
                'student_id' => $students[$index % $students->count()]->id,
                'reward_type_id' => $type->id,
                'created_by_user_id' => $users[$index % $users->count()]->id,
                'points' => $type->points,
                'description' => $descriptions[$index % count($descriptions)],
                'recorded_on' => Carbon::now()->subDays(($index * 3) % 180)->toDateString(),
            ]);
        }
    }

    private function seedPunishmentRecords($students, $punishmentTypes, $users): void
    {
        $descriptions = [
            'Terlambat masuk sekolah',
            'Atribut seragam tidak lengkap',
            'Tidak mengikuti piket kelas',
            'Menggunakan gawai saat pembelajaran',
            'Tidak mengerjakan tugas',
            'Meninggalkan kelas tanpa izin',
            'Mengganggu ketertiban kelas',
            'Tidak hadir tanpa keterangan',
        ];

        $existing = PunishmentRecord::query()->count();
        for ($index = $existing; $index < 700; $index++) {
            $type = $punishmentTypes[$index % $punishmentTypes->count()];

            PunishmentRecord::query()->create([
                'student_id' => $students[($index * 2) % $students->count()]->id,
                'punishment_type_id' => $type->id,
                'created_by_user_id' => $users[$index % $users->count()]->id,
                'points' => $type->points,
                'description' => $descriptions[$index % count($descriptions)],
                'recorded_on' => Carbon::now()->subDays(($index * 5) % 180)->toDateString(),
            ]);
        }
    }

    private function seedAuditLogs(User $admin, User $superAdmin): void
    {
        if (AuditLog::query()->count() >= 8) {
            return;
        }

        $events = [
            [$superAdmin, 'login', 'super_admin', null, ['area' => 'dashboard']],
            [$superAdmin, 'student.created', 'super_admin', null, ['module' => 'students']],
            [$admin, 'login', 'admin', ['name' => 'Rafi Pratama', 'class' => 'XI RPL 1', 'nis' => '25260123'], ['area' => 'input']],
            [$admin, 'reward.created', 'admin', ['name' => 'Rafi Pratama', 'class' => 'XI RPL 1', 'nis' => '25260123'], ['description' => 'Juara 1 LKS Kota']],
            [$admin, 'punishment.created', 'admin', ['name' => 'Rafi Pratama', 'class' => 'XI RPL 1', 'nis' => '25260123'], ['description' => 'Terlambat masuk sekolah']],
            [$superAdmin, 'reward_type.updated', 'super_admin', null, ['module' => 'reward_types']],
            [$superAdmin, 'report.exported', 'super_admin', null, ['format' => 'pdf', 'scope' => 'kelas']],
            [$admin, 'logout', 'admin', ['name' => 'Rafi Pratama', 'class' => 'XI RPL 1', 'nis' => '25260123'], ['area' => 'input']],
        ];

        foreach ($events as $index => [$user, $event, $role, $officer, $context]) {
            AuditLog::query()->create([
                'user_id' => $user->id,
                'event' => $event,
                'role' => $role,
                'officer' => $officer,
                'context' => $context,
                'ip_address' => '127.0.0.1',
                'user_agent' => 'Demo Seeder',
                'created_at' => Carbon::now()->subMinutes((count($events) - $index) * 7),
            ]);
        }
    }
}
