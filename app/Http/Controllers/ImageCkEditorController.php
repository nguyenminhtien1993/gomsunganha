<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class ImageCkEditorController extends Controller
{
    public function upload(Request $request): JsonResponse
    {
        // SimpleUploadAdapter gửi file qua trường "upload".
        $validator = Validator::make(
            $request->all(),
            [
                'upload' => [
                    'required',
                    'file',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
            ],
            [
                'upload.required' => 'Vui lòng chọn hình ảnh.',
                'upload.file' => 'File tải lên không hợp lệ.',
                'upload.image' => 'File tải lên phải là hình ảnh.',
                'upload.mimes' => 'Chỉ chấp nhận JPG, JPEG, PNG hoặc WEBP.',
                'upload.max' => 'Dung lượng ảnh tối đa là 5 MB.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'error' => [
                    'message' => $validator->errors()->first(),
                ],
            ], 422);
        }

        try {
            $image = $request->file('upload');

            // Chỉ lưu tạm; ảnh chính thức được chuyển vào ckeditor khi lưu sản phẩm.
            $directory = public_path('uploads/ckeditor-temp');

            if (!File::isDirectory($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            // Dùng phần mở rộng dựa trên MIME, không dùng tên gốc.
            $extensions = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

            $extension = $extensions[$image->getMimeType()] ?? null;

            if ($extension === null) {
                return response()->json([
                    'error' => [
                        'message' => 'Định dạng hình ảnh không được hỗ trợ.',
                    ],
                ], 422);
            }

            $filename = Str::uuid()->toString() . '.' . $extension;

            $image->move($directory, $filename);

            // SimpleUploadAdapter cần JSON có thuộc tính "url".
            return response()->json([
                'url' => asset('uploads/ckeditor-temp/' . $filename),
            ]);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'error' => [
                    'message' => 'Không thể lưu ảnh. Vui lòng kiểm tra quyền ghi thư mục public/uploads/ckeditor.',
                ],
            ], 500);
        }
    }
}