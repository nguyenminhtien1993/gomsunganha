<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Introduce;
use Illuminate\Http\Request;

class IntroduceController extends Controller
{
    public function index()
    {
        $introduce = Introduce::latest('id')->first();

        return view('backend.admin.introduce.index', compact('introduce'));
    }

    public function edit()
    {
        $introduce = Introduce::latest('id')->first();

        return view('backend.admin.introduce.update', compact('introduce'));
    }

    public function update(Request $request)
    {
        $introduce = Introduce::latest('id')->first();
        if (empty($introduce)) {

        $request->validate([
            'content' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'content.required' => 'Vui lòng nhập nội dung giới thiệu',
            'image.required' => 'Vui lòng tải lên hình ảnh',
            'image.image' => 'File tải lên phải là hình ảnh',
            'image.mimes' => 'Định dạng ảnh hỗ trợ: jpeg, png, jpg, webp',
            'image.max' => 'Kích thước ảnh không được vượt quá 3MB',
        ]);
        } else {
            $request->validate([
                'content' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            ], [
                'content.required' => 'Vui lòng nhập nội dung giới thiệu',
                'image.image' => 'File tải lên phải là hình ảnh',
                'image.mimes' => 'Định dạng ảnh hỗ trợ: jpeg, png, jpg, webp',
                'image.max' => 'Kích thước ảnh không được vượt quá 3MB',
            ]);
        }
        
        $data = [
            'content' => $request->input('content'),
        ];

        if ($request->hasFile('image')) {
            $uploadPath = public_path('backend/img/introduce/');
            if (!is_dir($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            if ($introduce && $introduce->image) {
                $oldImagePath = public_path('backend/img/introduce/' . $introduce->image);
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move($uploadPath, $imageName);
            $data['image'] = $imageName;
        }

        if ($introduce) {
            $introduce->update($data);
        } else {
            Introduce::create($data);
        }

        return redirect()->route('introduce.index')->with('success', 'Cập nhật nội dung giới thiệu thành công');
    }
}
