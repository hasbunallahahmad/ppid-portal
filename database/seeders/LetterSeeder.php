<?php
// database/seeders/LetterSeeder.php
namespace Database\Seeders;

use App\Models\Letter;
use App\Models\LetterDisposition;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class LetterSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan ada user untuk assigned_to
        $users = User::factory()->count(3)->create([
            'role' => 'staff'
        ]);

        // Tambahkan admin dan ppid user jika belum ada
        $admin = User::firstOrCreate(
            ['email' => 'admin@ppid.semarangkota.go.id'],
            [
                'name' => 'Admin PPID',
                'password' => bcrypt('password123'),
                'role' => 'admin',
                'phone' => '0241234567'
            ]
        );

        $ppidStaff = User::firstOrCreate(
            ['email' => 'ppid@semarangkota.go.id'],
            [
                'name' => 'Petugas PPID',
                'password' => bcrypt('password123'),
                'role' => 'ppid',
                'phone' => '0247654321'
            ]
        );

        $allUsers = $users->push($admin, $ppidStaff);

        // 1. Surat Masuk (Incoming Letters)
        $incomingLetters = [
            [
                'letter_number' => 'SM/001/PPID/XII/2024',
                'letter_type' => 'incoming',
                'subject' => 'Permohonan Data Laporan Tahunan 2023',
                'sender' => 'Badan Pusat Statistik Kota Semarang',
                'recipient' => 'Kepala Dinas Perpustakaan dan Kearsipan',
                'letter_date' => Carbon::now()->subDays(10),
                'received_date' => Carbon::now()->subDays(8),
                'priority' => 'high',
                'status' => 'processing',
                'file_path' => 'letters/sm-001-2024.pdf',
                'notes' => 'Segera ditindaklanjuti dan didisposisikan'
            ],
            [
                'letter_number' => 'SM/002/PPID/XII/2024',
                'letter_type' => 'incoming',
                'subject' => 'Undangan Rapat Koordinasi PPID Se-Kota Semarang',
                'sender' => 'Sekretaris Daerah Kota Semarang',
                'recipient' => 'Pejabat Pengelola Informasi dan Dokumentasi',
                'letter_date' => Carbon::now()->subDays(5),
                'received_date' => Carbon::now()->subDays(4),
                'priority' => 'urgent',
                'status' => 'registered',
                'file_path' => 'letters/sm-002-2024.pdf',
                'notes' => 'Rapat hari Jumat, 13 Desember 2024'
            ],
            [
                'letter_number' => 'SM/003/PPID/XII/2024',
                'letter_type' => 'incoming',
                'subject' => 'Pengajuan Kerjasama Perpustakaan Digital',
                'sender' => 'Universitas Diponegoro',
                'recipient' => 'Kepala Bidang Perpustakaan',
                'letter_date' => Carbon::now()->subDays(15),
                'received_date' => Carbon::now()->subDays(14),
                'priority' => 'medium',
                'status' => 'completed',
                'file_path' => 'letters/sm-003-2024.pdf',
                'notes' => 'Sudah ditindaklanjuti dan diarsipkan'
            ],
            [
                'letter_number' => 'SM/004/PPID/XII/2024',
                'letter_type' => 'incoming',
                'subject' => 'Permintaan Data Statistik Pengunjung Perpustakaan',
                'sender' => 'Dinas Komunikasi dan Informatika',
                'recipient' => 'Kasubag Data dan Informasi',
                'letter_date' => Carbon::now()->subDays(3),
                'received_date' => Carbon::now()->subDays(2),
                'priority' => 'medium',
                'status' => 'draft',
                'file_path' => null,
                'notes' => 'Masih dalam proses input data'
            ],
            [
                'letter_number' => 'SM/005/PPID/XII/2024',
                'letter_type' => 'incoming',
                'subject' => 'Pemberitahuan Audit Internal',
                'sender' => 'Inspektorat Kota Semarang',
                'recipient' => 'Seluruh Unit Kerja',
                'letter_date' => Carbon::now()->subDays(20),
                'received_date' => Carbon::now()->subDays(18),
                'priority' => 'high',
                'status' => 'archived',
                'file_path' => 'letters/sm-005-2024.pdf',
                'notes' => 'Sudah selesai dan diarsipkan'
            ],
        ];

        // 2. Surat Keluar (Outgoing Letters)
        $outgoingLetters = [
            [
                'letter_number' => 'SK/001/PPID/XII/2024',
                'letter_type' => 'outgoing',
                'subject' => 'Balasan Permohonan Data Laporan Tahunan',
                'sender' => 'Kepala Dinas Perpustakaan dan Kearsipan',
                'recipient' => 'Badan Pusat Statistik Kota Semarang',
                'letter_date' => Carbon::now()->subDays(6),
                'received_date' => null,
                'priority' => 'medium',
                'status' => 'completed',
                'file_path' => 'letters/sk-001-2024.pdf',
                'notes' => 'Telah dikirim via email dan hardcopy'
            ],
            [
                'letter_number' => 'SK/002/PPID/XII/2024',
                'letter_type' => 'outgoing',
                'subject' => 'Undangan Launching Perpustakaan Digital',
                'sender' => 'Pejabat Pengelola Informasi dan Dokumentasi',
                'recipient' => 'Seluruh Mitra Kerja',
                'letter_date' => Carbon::now()->subDays(2),
                'received_date' => null,
                'priority' => 'high',
                'status' => 'processing',
                'file_path' => 'letters/sk-002-2024.pdf',
                'notes' => 'Sedang dalam proses pengiriman'
            ],
            [
                'letter_number' => 'SK/003/PPID/XII/2024',
                'letter_type' => 'outgoing',
                'subject' => 'Laporan Bulanan Kegiatan PPID',
                'sender' => 'Sekretaris Dinas Perpustakaan',
                'recipient' => 'Walikota Semarang',
                'letter_date' => Carbon::now()->subDays(30),
                'received_date' => null,
                'priority' => 'low',
                'status' => 'archived',
                'file_path' => 'letters/sk-003-2024.pdf',
                'notes' => 'Arsip bulan November 2024'
            ],
            [
                'letter_number' => 'SK/004/PPID/XII/2024',
                'letter_type' => 'outgoing',
                'subject' => 'Permohonan Anggaran Tambahan',
                'sender' => 'Kepala Bidang Perpustakaan',
                'recipient' => 'Badan Pengelola Keuangan Daerah',
                'letter_date' => Carbon::now()->subDays(1),
                'received_date' => null,
                'priority' => 'urgent',
                'status' => 'registered',
                'file_path' => 'letters/sk-004-2024.pdf',
                'notes' => 'Menunggu disposisi kepala dinas'
            ],
        ];

        // Gabungkan semua surat
        $allLetters = array_merge($incomingLetters, $outgoingLetters);

        foreach ($allLetters as $letterData) {
            $letter = Letter::create($letterData);

            // Buat disposisi untuk surat yang sedang diproses atau teregistrasi
            if (in_array($letter->status, ['processing', 'registered'])) {
                $this->createDispositionsForLetter($letter, $allUsers);
            }
        }

        echo "Seeder Letter berhasil dijalankan!\n";
        echo "Total Surat: " . count($allLetters) . "\n";
        echo "Surat Masuk: " . count($incomingLetters) . "\n";
        echo "Surat Keluar: " . count($outgoingLetters) . "\n";
    }

    private function createDispositionsForLetter(Letter $letter, $users): void
    {
        $dispositionTypes = [
            'Untuk ditindaklanjuti',
            'Untuk dipelajari',
            'Untuk diketahui',
            'Untuk diarsipkan',
            'Untuk disebarluaskan',
            'Untuk dibalas'
        ];

        // Tentukan jumlah disposisi (1-3 per surat)
        $numDispositions = rand(1, 3);

        for ($i = 0; $i < $numDispositions; $i++) {
            $assignedUser = $users->random();

            // Tentukan status berdasarkan tanggal
            $dueDate = Carbon::now()->addDays(rand(1, 7));
            $isOverdue = $dueDate->lt(Carbon::now());
            $isCompleted = rand(0, 1) && !$isOverdue;

            $status = $isCompleted ? 'completed' : ($isOverdue ? 'pending' : 'in_progress');

            LetterDisposition::create([
                'letter_id' => $letter->id,
                'assigned_to' => $assignedUser->id,
                'disposition_note' => $dispositionTypes[array_rand($dispositionTypes)] .
                    ($i === 0 ? ' (Prioritas Utama)' : ''),
                'status' => $status,
                'due_date' => $dueDate,
                'completed_at' => $status === 'completed' ? Carbon::now() : null,
            ]);
        }
    }
}
