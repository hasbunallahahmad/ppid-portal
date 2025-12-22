<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\UserLandingPage;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class GenerateUserLandingPages extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'landing-pages:generate {--force : Generate untuk semua user, termasuk yang sudah punya}';

  /**
   * The console command description.
   *
   * @var string
   */
  protected $description = 'Generate landing pages untuk user yang belum memiliki';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    $force = $this->option('force');

    if ($force) {
      $users = User::all();
      $this->info('Generating landing pages untuk SEMUA users...');
    } else {
      $users = User::whereDoesntHave('landingPage')->get();
      $this->info('Generating landing pages untuk users yang belum punya...');
    }

    if ($users->isEmpty()) {
      $this->comment('Tidak ada user yang perlu landing page.');
      return Command::SUCCESS;
    }

    $createdCount = 0;

    foreach ($users as $user) {
      // Cek apakah sudah punya landing page
      if (!$force && $user->landingPage) {
        continue;
      }

      try {
        UserLandingPage::create([
          'user_id' => $user->id,
          'title' => $user->name,
          'slug' => Str::slug($user->name) . '-' . $user->id,
          'description' => 'Landing page untuk ' . $user->name,
          'is_published' => false,
          'meta_title' => $user->name,
          'meta_description' => 'Halaman resmi dari ' . $user->name,
        ]);
        $createdCount++;
        $this->line("✓ Landing page dibuat untuk: {$user->name}");
      } catch (\Exception $e) {
        $this->error("✗ Error membuat landing page untuk {$user->name}: {$e->getMessage()}");
      }
    }

    $this->info("\n{$createdCount} landing page berhasil dibuat!");

    return Command::SUCCESS;
  }
}
