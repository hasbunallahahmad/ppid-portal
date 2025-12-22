<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserLandingPage;
use Illuminate\Database\Seeder;

class UserLandingPageSeeder extends Seeder
{
  /**
   * Run the database seeds.
   */
  public function run(): void
  {
    // Ambil semua user yang belum memiliki landing page
    $users = User::whereDoesntHave('landingPage')->get();

    foreach ($users as $user) {
      UserLandingPage::create([
        'user_id' => $user->id,
        'title' => $user->name,
        'slug' => \Illuminate\Support\Str::slug($user->name) . '-' . $user->id,
        'description' => 'Landing page untuk ' . $user->name,
        'is_published' => false,
        'meta_title' => $user->name,
        'meta_description' => 'Halaman resmi dari ' . $user->name,
      ]);
    }
  }
}
