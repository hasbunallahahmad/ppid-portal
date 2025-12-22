<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\PpidPost;
use App\Models\Event;
use App\Models\Category;
use App\Models\PpidService;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Show landing page
     */
    public function index()
    {
        $latestNews = News::published()
            ->orderBy('published_at', 'desc')
            ->limit(6)
            ->get();

        $latestInformation = PpidPost::published()
            ->orderBy('published_at', 'desc')
            ->limit(4)
            ->get();

        $upcomingEvents = Event::upcoming()
            ->limit(6)
            ->get();

        $newsCount = News::published()->count();
        $informationCount = PpidPost::published()->count();
        $eventCount = Event::upcoming()->count();

        return view('public.landing', compact(
            'latestNews',
            'latestInformation',
            'upcomingEvents',
            'newsCount',
            'informationCount',
            'eventCount'
        ));
    }

    /**
     * Show all news
     */
    public function news(Request $request)
    {
        $query = News::published();

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $newsList = $query->orderBy('published_at', 'desc')
            ->paginate(12);

        return view('public.news.index', compact('newsList'));
    }

    /**
     * Show single news
     */
    public function newsDetail($slug)
    {
        $news = News::where('slug', $slug)
            ->published()
            ->firstOrFail();

        $news->incrementViews();

        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        return view('public.news.show', compact('news', 'relatedNews'));
    }

    /**
     * Show all information by type
     */
    public function information(Request $request)
    {
        $type = $request->route('type', 'berkala');

        $typeLabels = [
            'berkala' => 'Informasi Berkala',
            'setiap_saat' => 'Informasi Setiap Saat',
            'serta_merta' => 'Informasi Serta Merta',
            'dikecualikan' => 'Informasi Dikecualikan'
        ];

        $query = PpidPost::published()
            ->where('category', $type);

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $informationList = $query->orderBy('published_at', 'desc')
            ->paginate(12);

        $typeLabel = $typeLabels[$type] ?? 'Informasi';

        return view('public.information.index', compact('informationList', 'typeLabel', 'type'));
    }

    /**
     * Show single information
     */
    public function informationDetail($type, $slug)
    {
        $ppidPost = PpidPost::where('slug', $slug)
            ->where('category', $type)
            ->published()
            ->firstOrFail();

        $ppidPost->incrementViews();

        $relatedPosts = PpidPost::published()
            ->where('id', '!=', $ppidPost->id)
            ->where('category', $type)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        $typeLabels = [
            'berkala' => 'Informasi Berkala',
            'setiap_saat' => 'Informasi Setiap Saat',
            'serta_merta' => 'Informasi Serta Merta',
            'dikecualikan' => 'Informasi Dikecualikan'
        ];

        $typeLabel = $typeLabels[$type] ?? 'Informasi';

        return view('public.information.show', compact('ppidPost', 'relatedPosts', 'typeLabel', 'type'));
    }

    /**
     * Show all events
     */
    public function events(Request $request)
    {
        $query = Event::query();

        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $events = $query->orderBy('start_date', 'asc')
            ->paginate(12);

        return view('public.events.index', compact('events'));
    }

    /**
     * Show services
     */
    public function services()
    {
        $services = PpidService::active()
            ->orderBy('service_name', 'asc')
            ->get();

        return view('public.services.index', compact('services'));
    }

    /**
     * Show service detail
     */
    public function serviceDetail($id)
    {
        $service = PpidService::active()->findOrFail($id);

        return view('public.services.show', compact('service'));
    }

    /**
     * Show about page
     */
    public function about()
    {
        return view('public.about');
    }

    /**
     * Show contact page
     */
    public function contact()
    {
        return view('public.contact');
    }
}
