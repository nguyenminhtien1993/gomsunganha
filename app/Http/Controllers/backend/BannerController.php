<?php

namespace App\Http\Controllers\backend;

use App\Enums\BannerEnum;
use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $banners = Banner::orderBy('sort_order', 'ASC')->orderBy('id', 'DESC')->paginate(10);
        return view('backend.admin.banner.index', compact('banners'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('backend.admin.banner.create_update');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'type' => 'required|in:auto,static',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề banner',
            'type.required' => 'Vui lòng chọn loại banner',
            'type.in' => 'Loại banner không hợp lệ',
            'image.required' => 'Vui lòng chọn hình ảnh banner',
            'image.image' => 'File tải lên phải là hình ảnh',
            'image.mimes' => 'Định dạng ảnh hỗ trợ: jpeg, png, jpg, webp',
            'image.max' => 'Kích thước ảnh không được vượt quá 3MB',
            'status.required' => 'Vui lòng chọn trạng thái',
        ]);

        $data = $request->only(['title', 'type', 'sort_order', 'status']);
        $data['type'] = $request->input('type', BannerEnum::AUTO->value);
        $data['sort_order'] = (int) ($request->input('sort_order', 0));

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('backend/img/banners/'), $imageName);
            $data['image'] = $imageName;
        }

        Banner::create($data);

        return redirect()->route('banners.index')->with('success', 'Thêm banner thành công');
    }

    /**
     * Display the specified resource.
     */
    public function show(Banner $banner)
    {
        return redirect()->route('banners.edit', $banner->id);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Banner $banner)
    {
        return view('backend.admin.banner.create_update', compact('banner'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'required|string|max:150',
            'type' => 'required|in:auto,static',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1',
        ], [
            'title.required' => 'Vui lòng nhập tiêu đề banner',
            'type.required' => 'Vui lòng chọn loại banner',
            'type.in' => 'Loại banner không hợp lệ',
            'image.image' => 'File tải lên phải là hình ảnh',
            'image.mimes' => 'Định dạng ảnh hỗ trợ: jpeg, png, jpg, webp',
            'image.max' => 'Kích thước ảnh không được vượt quá 3MB',
            'status.required' => 'Vui lòng chọn trạng thái',
        ]);

        $data = $request->only(['title', 'type', 'sort_order', 'status']);
        $data['type'] = $request->input('type', BannerEnum::AUTO->value);
        $data['sort_order'] = (int) ($request->input('sort_order', 0));

        if ($request->hasFile('image')) {
            $oldImagePath = public_path('backend/img/banners/' . $banner->image);
            if ($banner->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('backend/img/banners/'), $imageName);
            $data['image'] = $imageName;
        }

        $banner->update($data);

        return redirect()->route('banners.index')->with('success', 'Cập nhật banner thành công');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Banner $banner)
    {
        $imagePath = public_path('backend/img/banners/' . $banner->image);
        if ($banner->image && file_exists($imagePath)) {
            unlink($imagePath);
        }

        $banner->delete();

        return redirect()->route('banners.index')->with('success', 'Xóa banner thành công');
    }
}
