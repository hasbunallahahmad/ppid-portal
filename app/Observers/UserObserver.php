<?php

namespace App\Observers;

use App\Models\User;
use App\Models\UserLandingPage;
use Illuminate\Support\Str;

class UserObserver
{
  /**
   * Handle the User "created" event - Auto generate landing page
   */
  public function created(User $user): void
  {
    $slug = Str::slug($user->name) . '-' . $user->id;

    UserLandingPage::create([
      'user_id' => $user->id,
      'title' => $user->name,
      'slug' => $slug,
      'description' => 'Landing page untuk ' . $user->name,
      'is_published' => false,
      'meta_title' => $user->name,
      'meta_description' => 'Halaman resmi dari ' . $user->name,
    ]);
  }

  /**
   * Handle the User "updated" event
   */
  public function updated(User $user): void
  {
    // Update landing page title jika user name berubah
    if ($user->isDirty('name')) {
      $user->landingPage()?->update([
        'title' => $user->name,
        'meta_title' => $user->name,
      ]);
    }
  }

  /**
   * Handle the User "deleted" event
   */
  public function deleted(User $user): void
  {
    // Landing page akan dihapus otomatis via cascade delete
  }

  /**
   * Handle the User "restored" event
   */
  public function restored(User $user): void
  {
    //
  }

  /**
   * Handle the User "force deleted" event
   */
  public function forceDeleted(User $user): void
  {
    //
  }
}
