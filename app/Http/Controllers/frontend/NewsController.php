<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class NewsController extends Controller
{
    public function index(Request $request)
    {
       
        $category = $request->get('category');
       
        $perPage = 5;

        // Get category counts with caching
        $categoryCounts = Cache::remember('news_category_counts', 3600, function () {
            return [
                'all' => News::published()->count(),
                'events' => News::published()->where('category', 'events')->count(),
                'promotions' => News::published()->where('category', 'promotions')->count(),
                'community' => News::published()->where('category', 'community')->count(),
              
            ];
        });

        // Get news with pagination
        $news = News::with('author')
            ->published() //Nếu cột published_at của các bản ghi trong bảng news lớn hơn now(), các bản ghi đó sẽ không được trả về do điều kiện trong scope published().
            ->byCategory($category)
            ->orderBy('published_at', 'desc')
            ->paginate($perPage);

        $banner_static = Banner::where('type', 'static')
            ->where('status', 1)
            ->orderBy('sort_order', 'ASC')
            ->orderBy('id', 'DESC')
            ->first();
        
        // If AJAX request, return partial view
        if ($request->ajax()) {
            $html = view('frontend.news._news_list', compact('news'))->render();
            $pagination = $news->appends($request->query())->links('pagination::bootstrap-5')->toHtml();

            return response()->json([
                'html' => $html,
                'pagination' => $pagination
            ]);
        }
        return view('frontend.news.index', compact('news', 'category', 'categoryCounts', 'banner_static'));
    }

    public function show($slug)
    {
        $newsItem = News::with('author')
            ->where('slug', $slug)
            ->published()
            ->firstOrFail();

        // Increment views
        $newsItem->incrementViews();

        // Get related news (same category, exclude current)
        $relatedNews = News::published()
            ->where('category', $newsItem->category)
            ->where('id', '!=', $newsItem->id)
            ->orderBy('published_at', 'desc')
            ->limit(5)
            ->get();

        return view('frontend.news.show', compact('newsItem', 'relatedNews'));
    }
}
