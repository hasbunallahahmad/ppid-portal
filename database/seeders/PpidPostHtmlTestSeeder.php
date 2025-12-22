<?php

namespace Database\Seeders;

use App\Models\PpidPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class PpidPostHtmlTestSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    $user = User::first() ?? User::factory()->create();

    // Valid categories: berkala, setiap_saat, serta_merta, dikecualikan
    $validCategories = ['berkala', 'setiap_saat', 'serta_merta', 'dikecualikan'];

    // Test 1: Plain text
    PpidPost::create([
      'title' => 'Test Plain Text',
      'slug' => 'test-plain-text',
      'content' => 'Ini adalah konten plain text tanpa HTML tags. Cocok untuk testing apakah sanitizer berfungsi dengan baik.',
      'category' => $validCategories[0],
      'user_id' => $user->id,
      'is_published' => true,
      'published_at' => now(),
    ]);

    // Test 2: Raw HTML dengan bold dan italic
    PpidPost::create([
      'title' => 'Test With Bold and Italic',
      'slug' => 'test-with-bold-and-italic',
      'content' => '<p>Ini adalah <strong>konten dengan bold</strong> dan <em>italic</em>. Ini adalah test untuk RichEditor content.</p>',
      'category' => $validCategories[1],
      'user_id' => $user->id,
      'is_published' => true,
      'published_at' => now(),
    ]);

    // Test 3: Raw HTML dengan list
    PpidPost::create([
      'title' => 'Test With HTML List',
      'slug' => 'test-with-html-list',
      'content' => '<p>Daftar informasi publik:</p><ul><li>Item pertama</li><li>Item kedua</li><li>Item ketiga</li></ul><p>Silakan hubungi kami untuk detail lebih lanjut.</p>',
      'category' => $validCategories[2],
      'user_id' => $user->id,
      'is_published' => true,
      'published_at' => now(),
    ]);

    // Test 4: Raw HTML dengan link
    PpidPost::create([
      'title' => 'Test With HTML Link',
      'slug' => 'test-with-html-link',
      'content' => '<p>Untuk informasi lebih lanjut, <a href="https://example.com">klik di sini</a> atau hubungi kami melalui email.</p>',
      'category' => $validCategories[3],
      'user_id' => $user->id,
      'is_published' => true,
      'published_at' => now(),
    ]);

    // Test 5: Raw HTML dengan heading
    PpidPost::create([
      'title' => 'Test With HTML Heading',
      'slug' => 'test-with-html-heading',
      'content' => '<h2>Informasi Penting</h2><p>Ini adalah konten dengan heading HTML. Perhatikan bahwa heading harus ditampilkan sebagai plain text di preview.</p><p>Silakan baca selengkapnya di halaman detail.</p>',
      'category' => $validCategories[0],
      'user_id' => $user->id,
      'is_published' => true,
      'published_at' => now(),
    ]);

    // Test 6: Complex HTML
    PpidPost::create([
      'title' => 'Test Complex HTML',
      'slug' => 'test-complex-html',
      'content' => '<p><strong>Pengumuman Penting:</strong></p><p>Kami dengan ini mengumumkan perubahan jam operasional. <em>Mulai dari tanggal 1 Januari</em>, kami akan melayani dengan jadwal sebagai berikut:</p><ul><li><strong>Senin - Jumat:</strong> 08:00 - 16:00</li><li><strong>Sabtu:</strong> 08:00 - 12:00</li></ul><p>Terima kasih atas perhatian dan pengertian Anda.</p>',
      'category' => $validCategories[1],
      'user_id' => $user->id,
      'is_published' => true,
      'published_at' => now(),
    ]);

    $this->command->info('✅ 6 PPID Posts dengan raw HTML berhasil dibuat untuk testing!');
  }
}
