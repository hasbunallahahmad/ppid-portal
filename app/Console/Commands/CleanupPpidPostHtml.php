<?php

namespace App\Console\Commands;

use App\Models\PpidPost;
use Illuminate\Console\Command;

class CleanupPpidPostHtml extends Command
{
  /**
   * The name and signature of the console command.
   *
   * @var string
   */
  protected $signature = 'ppid-posts:cleanup-html {--dry-run : Show what would be cleaned without modifying}';

  /**
   * The command description.
   *
   * @var string
   */
  protected $description = 'Remove HTML tags from PPID Post content, keeping only plain text';

  /**
   * Execute the console command.
   */
  public function handle()
  {
    $dryRun = $this->option('dry-run');

    if ($dryRun) {
      $this->info('🔍 DRY RUN MODE - Tidak ada perubahan yang akan disimpan');
      $this->newLine();
    }

    // Get all PPID Posts with HTML content
    $posts = PpidPost::all();

    if ($posts->isEmpty()) {
      $this->info('ℹ️ Tidak ada PPID Posts di database.');
      return 0;
    }

    $this->info("📝 Memproses " . $posts->count() . " PPID Posts...");
    $this->newLine();

    $cleanedCount = 0;
    $modifiedPosts = [];

    foreach ($posts as $post) {
      $originalContent = $post->content;
      $cleanedContent = $this->cleanHtmlContent($originalContent);

      // Check if content was modified
      if ($cleanedContent !== $originalContent) {
        $cleanedCount++;
        $modifiedPosts[] = [
          'id' => $post->id,
          'title' => $post->title,
          'originalLength' => strlen($originalContent),
          'cleanedLength' => strlen($cleanedContent),
        ];

        if (!$dryRun) {
          $post->update(['content' => $cleanedContent]);
        }
      }
    }

    // Display results
    if ($modifiedPosts) {
      $this->info("✅ Found " . count($modifiedPosts) . " posts dengan HTML tags yang perlu dibersihkan:\n");

      foreach ($modifiedPosts as $modified) {
        $this->line("  ID: {$modified['id']} | {$modified['title']}");
        $this->line("    Original: {$modified['originalLength']} chars → Cleaned: {$modified['cleanedLength']} chars");
      }

      $this->newLine();

      if ($dryRun) {
        $this->warn("⚠️  Dry run complete. Use without --dry-run to apply changes.");
      } else {
        $this->info("✅ Semua HTML tags berhasil dihapus dari {$cleanedCount} PPID Posts!");
      }
    } else {
      $this->info("ℹ️ Tidak ada HTML tags ditemukan yang perlu dibersihkan.");
    }

    return 0;
  }

  /**
   * Clean HTML content by removing tags but preserving text
   */
  private function cleanHtmlContent(string $content): string
  {
    // Remove all HTML tags
    $cleaned = strip_tags($content);

    // Decode HTML entities
    $cleaned = html_entity_decode($cleaned, ENT_QUOTES, 'UTF-8');

    // Trim extra whitespace
    $cleaned = trim($cleaned);

    // Replace multiple spaces with single space
    $cleaned = preg_replace('/\s+/', ' ', $cleaned);

    return $cleaned;
  }
}
