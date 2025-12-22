<?php

namespace App\Http\Controllers;

use App\Models\UserLandingPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserLandingPageController extends Controller
{
    /**
     * Show user landing page
     */
    public function show($slug)
    {
        $landingPage = UserLandingPage::where('slug', $slug)
            ->published()
            ->firstOrFail();

        $user = $landingPage->user;

        // Get user's resources/content untuk ditampilkan
        $news = $user->news() ? $user->news()->published()->limit(6)->get() : collect();
        $ppidPosts = $user->ppidPosts()->limit(6)->get();
        $informationRequests = $user->informationRequests()->limit(6)->get();

        return view('public.user-landing', compact(
            'landingPage',
            'user',
            'news',
            'ppidPosts',
            'informationRequests'
        ));
    }

    /**
     * Admin dapat melihat preview landing page
     */
    public function preview($userId)
    {
        $landingPage = UserLandingPage::where('user_id', $userId)->firstOrFail();

        // Check authorization
        if (Auth::check() && (Auth::id() == $userId || Auth::user()->role === 'admin')) {
            $user = $landingPage->user;
            $news = $user->news() ? $user->news()->published()->limit(6)->get() : collect();
            $ppidPosts = $user->ppidPosts()->limit(6)->get();
            $informationRequests = $user->informationRequests()->limit(6)->get();

            return view('public.user-landing', compact(
                'landingPage',
                'user',
                'news',
                'ppidPosts',
                'informationRequests'
            ));
        }

        abort(403, 'Unauthorized');
    }
}
