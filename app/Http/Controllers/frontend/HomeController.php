<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Contact;
use App\Models\Introduce;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;
use App\Enums\BannerEnum;
use App\Models\News;

class HomeController extends Controller
{
    //
    public function index()
    {
        $new_products = Product::where('status', 1)->orderBy('created_at', 'DESC')->take(2)->get();
        $banners = Banner::where('type', BannerEnum::AUTO->value)->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->get();
        $banners_body = Banner::where('type', 'static')->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->get();
        
        $introduce = Introduce::latest('id')->first();
        return view('frontend.home', compact('new_products', 'banners', 'banners_body', 'introduce'));
    }

    // public function contact()
    // {
    //     $banner_static = Banner::where('type', 'static')->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->first();
    //     return view('frontend.contact', compact('banner_static'));
    // }
    // public function category(Request $request, $cat)
    // {
    //     $category = Category::where('id', $cat)->first();
    //     if (!$category) {
    //         abort(404);
    //     }

    //     $baseQuery = $category->products()->where('status', 1);

    //     $minAvailablePrice = (float) ($baseQuery->min('sale_price') ?? 0);
    //     $maxAvailablePrice = (float) ($baseQuery->max('sale_price') ?? 0);

    //     if ($maxAvailablePrice <= 0) {
    //         $maxAvailablePrice = 1000000;
    //     }

    //     $selectedMinPrice = (float) $request->query('min_price', $minAvailablePrice);
    //     $selectedMaxPrice = (float) $request->query('max_price', $maxAvailablePrice);

    //     // Clamp query values into the available range to avoid invalid filters.
    //     $selectedMinPrice = max($minAvailablePrice, min($selectedMinPrice, $maxAvailablePrice));
    //     $selectedMaxPrice = max($minAvailablePrice, min($selectedMaxPrice, $maxAvailablePrice));

    //     if ($selectedMinPrice > $selectedMaxPrice) {
    //         [$selectedMinPrice, $selectedMaxPrice] = [$selectedMaxPrice, $selectedMinPrice];
    //     }

    //     $products = $category->products()
    //         ->where('status', 1)
    //         ->whereBetween('sale_price', [$selectedMinPrice, $selectedMaxPrice])
    //         ->paginate(9)
    //         ->appends($request->query());

    //     $categories = Category::where('status', 1)->get();  // 1 collection
    //     $new_products = $category->products()->where('status', 1)->orderBy('created_at', 'DESC')->take(3)->get();
    //     $banner_static = Banner::where('type', 'static')->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->first();
    //     return view('frontend.category', compact(
    //         'category',
    //         'products',
    //         'categories',
    //         'new_products',
    //         'minAvailablePrice',
    //         'maxAvailablePrice',
    //         'selectedMinPrice',
    //         'selectedMaxPrice',
    //         'banner_static'
    //     ));
    // }

    // public function product(Product $product)
    // {
    //     $products = Product::where('category_id', $product->category_id)->limit(12)->get();
    //     $banner_static = Banner::where('type', 'static')->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->first();
    //     return view('frontend.product', compact('product', 'products', 'banner_static'));
    // }

    // public function createContact(Request $request)
    // {
    //     // Validation rules
    //     $validator = Validator::make($request->all(), [
    //         'name' => 'required|string|max:100',
    //         'email' => 'required|email|max:100',
    //         'subject' => 'required|string|max:100',
    //         'message' => 'required|string'
    //     ], [
    //         'name.required' => 'Vui lòng nhập họ tên',
    //         'name.max' => 'Họ tên không được quá 100 ký tự',
    //         'email.required' => 'Vui lòng nhập địa chỉ email',
    //         'email.email' => 'Địa chỉ email không hợp lệ',
    //         'email.max' => 'Email không được quá 100 ký tự',
    //         'subject.required' => 'Vui lòng nhập chủ đề',
    //         'subject.max' => 'Chủ đề không được quá 100 ký tự',
    //         'message.required' => 'Vui lòng nhập nội dung tin nhắn'
    //     ]);

    //     if ($validator->fails()) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => $validator->errors()->first()
    //         ]);
    //     }

    //     try {
    //         // Create new contact
    //         Contact::create([
    //             'name' => $request->name,
    //             'email' => $request->email,
    //             'subject' => $request->subject,
    //             'message' => $request->message
    //         ]);

    //         return response()->json([
    //             'status' => 'success',
    //             'message' => 'Cảm ơn bạn đã liên hệ! Chúng tôi sẽ phản hồi sớm nhất có thể.'
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'status' => 'error',
    //             'message' => 'Có lỗi xảy ra, vui lòng thử lại sau.'
    //         ]);
    //     }
    // }

    // public function news(Request $request)
    // {

    //     $category = $request->get('category');
    //     $perPage = 12;

    //     // Get category counts with caching
    //     $categoryCounts = Cache::remember('news_category_counts', 3600, function () {
    //         return [
    //             'all' => News::published()->count(),
    //             'events' => News::published()->where('category', 'events')->count(),
    //             'promotions' => News::published()->where('category', 'promotions')->count(),
    //             'community' => News::published()->where('category', 'community')->count(),
    //         ];
    //     });

    //     // Get news with pagination
    //     $news = News::with('author')
    //         ->published()
    //         ->byCategory($category)
    //         ->orderBy('published_at', 'desc')
    //         ->paginate($perPage);
    //         //banner ststic
    //     $banner_static = Banner::where('type', 'static')->where('status', 1)->orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->get();
    //     // If AJAX request, return partial view
    //     if ($request->ajax()) {
    //         $html = view('frontend.news._news_list', compact('news'))->render();
    //         $pagination = $news->appends($request->query())->links()->toHtml();

    //         return response()->json([
    //             'html' => $html,
    //             'pagination' => $pagination
    //         ]);
    //     }

    //     return view('frontend.news.index', compact('news', 'category', 'categoryCounts'));
    // }
}