<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class InternSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->seedUsers();
            $this->seedPpidPosts();
            $this->seedProcurement();
            $this->seedOrganizationalStructures();
            $this->seedBudgets();
            $this->seedPpidServices();
        });
    }

    private function seedUsers(): void
    {
        $now = Carbon::now();

        DB::table('users')->insert([
            [
                'name' => 'Admin PPID',
                'email' => 'admin@ppid.semarangkota.go.id',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'phone' => '0241234567',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Petugas PPID',
                'email' => 'ppid@semarangkota.go.id',
                'password' => Hash::make('password123'),
                'role' => 'ppid',
                'phone' => '0247654321',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Staff Perpustakaan',
                'email' => 'staff@semarangkota.go.id',
                'password' => Hash::make('password123'),
                'role' => 'staff',
                'phone' => '0241112233',
                'email_verified_at' => $now,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }

    private function seedPpidPosts(): void
    {
        $now = Carbon::now();

        DB::table('ppid_posts')->insert([
            [
                'title' => 'Laporan Tahunan 2023 Dinas Perpustakaan',
                'slug' => 'laporan-tahunan-2023-dinas-perpustakaan',
                'content' => '<h2>Laporan Tahunan 2023</h2><p>Dinas Perpustakaan dan Kearsipan Kota Semarang telah melaksanakan berbagai program dan kegiatan selama tahun 2023.</p>',
                'category' => 'berkala',
                'excerpt' => 'Laporan kinerja tahun 2023 Dinas Perpustakaan dan Kearsipan Kota Semarang',
                'attachment_path' => '/uploads/laporan-tahunan-2023.pdf',
                'user_id' => 1,
                'is_published' => true,
                'published_at' => $now,
                'views_count' => 150,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'title' => 'Struktur Organisasi Dinas Perpustakaan',
                'slug' => 'struktur-organisasi-dinas-perpustakaan',
                'content' => '<h2>Struktur Organisasi</h2><p>Struktur organisasi Dinas Perpustakaan dan Kearsipan Kota Semarang tahun 2024.</p>',
                'category' => 'setiap_saat',
                'excerpt' => 'Struktur organisasi Dinas Perpustakaan dan Kearsipan Kota Semarang',
                'attachment_path' => null,
                'user_id' => 2,
                'is_published' => true,
                'published_at' => $now,
                'views_count' => 89,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'title' => 'Informasi Serta Merta: Kesiapan Perpustakaan Musim Hujan',
                'slug' => 'informasi-serta-merta-kesiapan-perpustakaan',
                'content' => '<h2>Kesiapan Perpustakaan</h2><p>Informasi kesiapan perpustakaan menghadapi musim hujan tahun 2024.</p>',
                'category' => 'serta_merta',
                'excerpt' => 'Informasi kesiapan perpustakaan menghadapi musim hujan',
                'attachment_path' => null,
                'user_id' => 1,
                'is_published' => true,
                'published_at' => $now,
                'views_count' => 42,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }

    private function seedProcurement(): void
    {
        $now = Carbon::now();

        // Procurement Items
        DB::table('procurement_items')->insert([
            [
                'title' => 'Pengadaan Buku Bacaan Anak',
                'description' => 'Pengadaan buku bacaan untuk anak usia dini dan sekolah dasar',
                'procurement_category' => 'barang',
                'year' => 2024,
                'budget_amount' => 50000000,
                'realization_amount' => 47500000,
                'pdf_file_path' => '/procurement/buku-anak-2024.pdf',
                'status' => 'completed',
                'announcement_date' => '2024-01-15',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'title' => 'Jasa Perawatan Perpustakaan Digital',
                'description' => 'Layanan perawatan sistem perpustakaan digital selama 1 tahun',
                'procurement_category' => 'jasa',
                'year' => 2024,
                'budget_amount' => 75000000,
                'realization_amount' => null,
                'pdf_file_path' => '/procurement/jasa-perpustakaan-digital.pdf',
                'status' => 'ongoing',
                'announcement_date' => '2024-03-01',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);

        // Procurement Details
        DB::table('procurement_details')->insert([
            [
                'procurement_item_id' => 1,
                'item_name' => 'Buku Cerita Anak Bergambar',
                'specification' => 'Hard cover, full color, 32 halaman, kertas art paper',
                'quantity' => 500,
                'unit' => 'buah',
                'unit_price' => 50000,
                'total_price' => 25000000,
                'vendor_name' => 'Penerbit Anak Cerdas',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'procurement_item_id' => 1,
                'item_name' => 'Buku Ensiklopedia Anak',
                'specification' => 'Soft cover, full color, 200 halaman',
                'quantity' => 200,
                'unit' => 'buah',
                'unit_price' => 75000,
                'total_price' => 15000000,
                'vendor_name' => 'Penerbit Ilmu Pengetahuan',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }

    private function seedOrganizationalStructures(): void
    {
        $now = Carbon::now();

        // PERBAIKAN: Hapus parent_id dari array kedua
        DB::table('organizational_structures')->insert([
            [
                'name' => 'Dr. John Doe, M.Si',
                'position' => 'Kepala Dinas',
                'parent_id' => null, // Kepala dinas tidak punya parent
                'level' => 'kepala_dinas',
                'order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Jane Smith, S.Sos',
                'position' => 'Sekretaris Dinas',
                'parent_id' => 1, // Sekretaris berada di bawah kepala dinas
                'level' => 'sekretaris',
                'order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Michael Johnson, S.Kom',
                'position' => 'Kepala Bidang Perpustakaan',
                'parent_id' => 1,
                'level' => 'kabid',
                'order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Sarah Williams, S.Sos',
                'position' => 'Kepala Sub Bagian Kepegawaian',
                'parent_id' => 2,
                'level' => 'kasubag',
                'order' => 4,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'name' => 'Robert Brown, A.Md',
                'position' => 'Staff Administrasi',
                'parent_id' => 4,
                'level' => 'staff',
                'order' => 5,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }

    private function seedBudgets(): void
    {
        $now = Carbon::now();

        // Budget Categories
        DB::table('budget_categories')->insert([
            [
                'code' => '5.1.01',
                'name' => 'Belanja Barang',
                'type' => 'belanja',
                'description' => 'Belanja untuk pengadaan barang habis pakai',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'code' => '5.2.01',
                'name' => 'Belanja Jasa',
                'type' => 'belanja',
                'description' => 'Belanja untuk pembayaran jasa',
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);

        // Budget Transparencies
        DB::table('budget_transparencies')->insert([
            [
                'fiscal_year' => 2024,
                'budget_type' => 'murni',
                'program_name' => 'Program Pelayanan Perpustakaan',
                'activity_name' => 'Pengadaan Koleksi Buku',
                'budget_code' => '5.1.01.01.01',
                'budget_category_id' => 1,
                'allocation_amount' => 100000000,
                'realization_amount' => 75000000,
                'percentage' => 75.00,
                'quarter' => 1,
                'month' => 3,
                'description' => 'Pengadaan buku untuk koleksi perpustakaan umum',
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'fiscal_year' => 2024,
                'budget_type' => 'pergeseran',
                'program_name' => 'Program Pengembangan Perpustakaan Digital',
                'activity_name' => 'Pengembangan Sistem',
                'budget_code' => '5.2.01.02.01',
                'budget_category_id' => 2,
                'allocation_amount' => 50000000,
                'realization_amount' => 30000000,
                'percentage' => 60.00,
                'quarter' => 2,
                'month' => 6,
                'description' => 'Pengembangan sistem perpustakaan digital',
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }

    private function seedPpidServices(): void
    {
        $now = Carbon::now();

        DB::table('ppid_services')->insert([
            [
                'service_name' => 'Permohonan Informasi Publik',
                'service_type' => 'permohonan_informasi',
                'description' => 'Layanan untuk mengajukan permohonan informasi publik sesuai UU Keterbukaan Informasi Publik',
                'required_documents' => json_encode(['KTP', 'Formulir Permohonan']),
                'processing_time' => '10 hari kerja',
                'service_flow' => json_encode([
                    'Pengajuan Online/Offline',
                    'Verifikasi Administratif',
                    'Proses Pencarian Informasi',
                    'Penyerahan Hasil'
                ]),
                'contact_info' => json_encode([
                    'email' => 'ppid@semarangkota.go.id',
                    'phone' => '0241234567',
                    'jam_operasional' => 'Senin-Jumat, 08:00-16:00'
                ]),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ],
            [
                'service_name' => 'Pengajuan Keberatan',
                'service_type' => 'keberatan',
                'description' => 'Layanan pengajuan keberatan atas penolakan atau tidak dipenuhinya permohonan informasi',
                'required_documents' => json_encode(['Surat Keberatan', 'Bukti Pengajuan Sebelumnya']),
                'processing_time' => '7 hari kerja',
                'service_flow' => json_encode([
                    'Pengajuan Keberatan',
                    'Verifikasi',
                    'Pemeriksaan Ulang',
                    'Keputusan'
                ]),
                'contact_info' => json_encode([
                    'email' => 'keberatan@semarangkota.go.id',
                    'phone' => '0247654321'
                ]),
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now
            ]
        ]);
    }
}
