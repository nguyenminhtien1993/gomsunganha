<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\ProductImage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        if ($baseSlug === '') {
            $baseSlug = 'san-pham';
        }

        $slug = $baseSlug;
        $counter = 2;

        while (Product::when($ignoreId, function ($query, $ignoreId) {
            $query->where('id', '!=', $ignoreId);
        })->where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    /**
     * Kiểm tra tổng dung lượng file upload
     */
    private function checkUploadSize(Request $request)
    {
        $totalSize = 0;
        $maxPostSize = $this->parseSize(ini_get('post_max_size'));

        if ($request->hasFile('image')) {
            $totalSize += $request->file('image')->getSize();
        }

        if ($request->hasFile('other_images')) {
            foreach ($request->file('other_images') as $file) {
                $totalSize += $file->getSize();
            }
        }

        if ($totalSize > $maxPostSize * 0.9) { // 90% của giới hạn để có buffer
            return false;
        }

        return true;
    }

    /**
     * Chuyển đổi string size thành bytes
     */
    private function parseSize($size)
    {
        $unit = preg_replace('/[^bkmgtpezy]/i', '', $size);
        $size = preg_replace('/[^0-9\.]/', '', $size);

        if ($unit) {
            return round($size * pow(1024, stripos('bkmgtpezy', $unit[0])));
        }

        return round($size);
    }

    /**
     * Lấy tên các ảnh do CKEditor quản lý từ HTML mô tả.
     */
    private function descriptionImageNames(?string $description): array
    {
        if (!$description) {
            return [];
        }

        preg_match_all(
            '/<img\b[^>]*\bsrc=["\']([^"\']+)["\']/i',
            $description,
            $matches
        );

        $names = [];
        foreach ($matches[1] ?? [] as $source) {
            $path = parse_url($source, PHP_URL_PATH);
            if (!is_string($path)
                || !preg_match('~(?:^|/)uploads/ckeditor/([^/]+)$~', $path, $pathMatches)
            ) {
                continue;
            }

            $name = $pathMatches[1];
            if ($name !== '' && $name !== '.' && $name !== '..') {
                $names[] = $name;
            }
        }

        return array_values(array_unique($names));
    }

    private function promotePendingDescriptionImages(?string $description): ?string
    {
        if (!$description) {
            return $description;
        }

        $sourceDirectory = public_path('uploads/ckeditor-temp');
        $targetDirectory = public_path('uploads/ckeditor');

        if (!File::isDirectory($targetDirectory)) {
            File::makeDirectory($targetDirectory, 0755, true);
        }

        return preg_replace_callback(
            '/(<img\b[^>]*\bsrc=["\'])([^"\']+)(["\'])/i',
            function (array $matches) use ($sourceDirectory, $targetDirectory) {
                $path = parse_url($matches[2], PHP_URL_PATH);
                if (!is_string($path)
                    || !preg_match('~(?:^|/)uploads/ckeditor-temp/([^/]+)$~', $path, $pathMatches)
                ) {
                    return $matches[0];
                }

                $temporaryName = $pathMatches[1];
                $temporaryPath = $sourceDirectory . DIRECTORY_SEPARATOR . $temporaryName;
                if (!File::exists($temporaryPath)) {
                    throw new \RuntimeException(
                        'Không tìm thấy ảnh tạm của CKEditor: ' . $temporaryName
                    );
                }

                $finalName = Str::uuid()->toString() . '.' . File::extension($temporaryName);
                $finalPath = $targetDirectory . DIRECTORY_SEPARATOR . $finalName;
                if (!File::move($temporaryPath, $finalPath)) {
                    throw new \RuntimeException(
                        'Không thể chuyển ảnh CKEditor vào thư mục chính thức.'
                    );
                }

                return $matches[1] . asset('uploads/ckeditor/' . $finalName) . $matches[3];
            },
            $description
        );
    }

    private function deleteRemovedDescriptionImages(
        ?string $oldDescription,
        ?string $newDescription
    ): void {
        $oldImages = $this->descriptionImageNames($oldDescription);
        $newImages = $this->descriptionImageNames($newDescription);

        foreach (array_diff($oldImages, $newImages) as $imageName) {
            $path = public_path('uploads/ckeditor/' . $imageName);

            if (File::exists($path) && !File::delete($path)) {
                report(new \RuntimeException(
                    'Không thể xóa ảnh mô tả sản phẩm: ' . $path
                ));
            }
        }
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $data = Product::orderBy('id', 'ASC')->paginate(7);
        return view('backend.admin.product.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $categories = Category::orderBy('name', 'ASC')->select('id', 'name')->get();
        return view('backend.admin.product.create_update', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Kiểm tra tổng dung lượng file trước khi xử lý
        if (!$this->checkUploadSize($request)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tổng dung lượng file quá lớn. Giới hạn: ' . ini_get('post_max_size') . '. Vui lòng giảm số lượng hoặc kích thước file.');
        }

        $request->validate([
            'name' => 'required|string|min:4|max:150',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric|lte:price',
            'description' => 'nullable|string',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:3072',
            'other_images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:3072',
        ], [
            'name.required' => 'Vui lòng nhập tên sản phẩm',
            'category_id.required' => 'Vui lòng chọn danh mục',
            'price.required' => 'Vui lòng nhập giá',
            'sale_price.lte' => 'Giá khuyến mãi phải nhỏ hơn hoặc bằng giá gốc',
            'image.image' => 'File tải lên phải là hình ảnh',
            'image.max' => 'Kích thước hình ảnh không được vượt quá 3MB',
            'other_images.*.image' => 'Các file ảnh phụ phải là hình ảnh hợp lệ (jpeg,png,jpg,gif,svg)',
            'other_images.*.max' => 'Mỗi ảnh phụ không được vượt quá 3MB',

        ]);
        $description = $this->promotePendingDescriptionImages(
            $request->input('description')
        );
        $data = $request->all('name', 'category_id', 'price', 'sale_price', 'description', 'status');
        $data['description'] = $description;
        $data['slug'] = $this->generateUniqueSlug($request->name);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('backend/img/products/'), $imageName);
            $data['image'] = $imageName;
        }
        if ($product = Product::create($data)) {
            if ($request->hasFile('other_images')) {
                // vòng lặp

                foreach ($request->file('other_images') as $otherImage) {
                    $otherImageName = time() . '_' . $otherImage->getClientOriginalName();
                    $otherImage->move(public_path('backend/img/products/other_images/'), $otherImageName);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $otherImageName,
                        'status' => 1
                    ]);
                }
            }
            return redirect()->route('products.index')->with('success', 'Thêm sản phẩm thành công');
        } else {
            return redirect()->back()->with('error', 'Thêm sản phẩm thất bại');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
        $categories = Category::orderBy('name', 'ASC')->select('id', 'name')->get();
        return view('backend.admin.product.create_update', compact('categories', 'product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        // Kiểm tra tổng dung lượng file trước khi xử lý
        if (!$this->checkUploadSize($request)) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Tổng dung lượng file quá lớn. Giới hạn: ' . ini_get('post_max_size') . '. Vui lòng giảm số lượng hoặc kích thước file.');
        }

        $request->validate([
            'name' => 'required|string|min:4|max:150|unique:products,name,' . $product->id,
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric',
            'sale_price' => 'nullable|numeric|lte:price',
            'description' => 'nullable|string',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:3072',
            'other_images.*' => 'image|mimes:jpeg,png,jpg,gif,svg|max:3072',
        ], [
            'name.required' => 'Vui lòng nhập tên sản phẩm',
            'category_id.required' => 'Vui lòng chọn danh mục',
            'price.required' => 'Vui lòng nhập giá',
            'sale_price.lte' => 'Giá khuyến mãi phải nhỏ hơn hoặc bằng giá gốc',
            'image.image' => 'File tải lên phải là hình ảnh',
            'image.max' => 'Kích thước hình ảnh không được vượt quá 3MB',
            'other_images.*.image' => 'Các file ảnh phụ phải là hình ảnh hợp lệ (jpeg,png,jpg,gif,svg)',
            'other_images.*.max' => 'Mỗi ảnh phụ không được vượt quá 3MB',

        ]);
        $oldDescription = $product->description;
        $description = $this->promotePendingDescriptionImages(
            $request->input('description')
        );
        $data = $request->all('name', 'category_id', 'price', 'sale_price', 'description', 'status');
        $data['description'] = $description;
        $data['slug'] = $this->generateUniqueSlug($request->name, $product->id);
        if ($request->hasFile('image')) {  // nếu có chọn ảnh chính mới thì xóa ảnh cũ đi và cập nhật ảnh mới
            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            // Xóa ảnh main cũ trong thư mục đi

            $oldImagePath = public_path('backend/img/products/' . $product->image);
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
            $image->move(public_path('backend/img/products/'), $imageName); // di chuyển ảnh mới đến thư mục
            $data['image'] = $imageName; //cập nhật tên ảnh mới vào data
        }
        // xem đến video thứ 12 , cần update thêm phần other images
        if ($product->update($data)) {
            $this->deleteRemovedDescriptionImages(
                $oldDescription,
                $description
            );

            if ($request->hasFile('other_images')) { // kiểm tra xem có đính kèm other images ko
                //xóa tất cả other images cũ trước khi thêm mới
                if ($product->images->count() > 0) {
                    foreach ($product->images as $otherImage) {
                        $otherImageName = $otherImage->image;
                        $image_path = public_path('backend/img/products/other_images/' . $otherImageName);
                        if (file_exists($image_path)) {
                            unlink($image_path); //xóa luôn hình ảnh trong thư mục
                        }
                    }
                    ProductImage::where('product_id', $product->id)->delete(); // xóa các ảnh cũ trong db
                }
                // vòng lặp

                foreach ($request->file('other_images') as $otherImage) {
                    $otherImageName = time() . '_' . $otherImage->getClientOriginalName();
                    $otherImage->move(public_path('backend/img/products/other_images/'), $otherImageName);
                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $otherImageName,
                        'status' => 1
                    ]);
                }
            }
            return redirect()->route('products.index')->with('success', 'Cập nhật sản phẩm thành công');
        } else {
            return redirect()->back()->with('error', 'Cập nhật sản phẩm thất bại');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //trước khi xóa sản phẩm cần xóa hình ảnh liên quan
        // xóa image other trước vì co khóa ngoại
        if ($product->images->count() > 0) {
            foreach ($product->images as $otherImage) {
                $otherImageName = $otherImage->image;
                $image_path = public_path('backend/img/products/other_images/' . $otherImageName);
                if (file_exists($image_path)) {
                    unlink($image_path); //xóa luôn hình ảnh trong thư mục
                }
            }
            //xóa các record trong bảng product_images
            ProductImage::where('product_id', $product->id)->delete();
        }
        //xóa hình ảnh chính
        $image_main_name = $product->image;
        if ($image_main_name) {
            $image_path = public_path('backend/img/products/' . $image_main_name);
            if (file_exists($image_path)) {
                unlink($image_path); //xóa luôn hình ảnh trong thư mục
            }
        }
        if ($product->delete()) {
            return redirect()->route('products.index')->with('success', 'Xóa sản phẩm thành công');
        } else {
            return redirect()->back()->with('error', 'Xóa sản phẩm thất bại');
        }
    }
    //xóa từng ảnh  image other in edit
    public function destroyImage($id)
    {
        try {
            $imageRecord = ProductImage::find($id);
            if (!$imageRecord) {
                return redirect()->back()->with('error', 'Không tìm thấy hình ảnh');
            }

            //lấy tên hình ảnh
            $otherImageName = $imageRecord->image;
            // Xóa file hình ảnh trước
            $image_path = public_path('backend/img/products/other_images/' . $otherImageName);
            if (file_exists($image_path)) {
                unlink($image_path); //xóa luôn hình ảnh trong thư mục
            }
            // Sau đó xóa record trong database
            if ($imageRecord->delete()) {
                return redirect()->back()->with('success', 'Xóa ảnh thành công');
            } else {
                return redirect()->back()->with('error', 'Xóa ảnh thất bại');
            }
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Đã xảy ra lỗi: ' . $th->getMessage());
        }
    }
}
