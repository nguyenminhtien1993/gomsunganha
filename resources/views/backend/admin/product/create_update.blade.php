@extends('backend.admin.layouts.app')

@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="container">
    <div class="row justify-content-center">
        <div >
            <div class="card shadow border-0">

                {{-- Header --}}
                <div class="card-header text-center bg-primary text-white fw-bold">
                    {{ isset($product) ? 'CHỈNH SỬA SẢN PHẨM' : 'THÊM MỚI SẢN PHẨM' }}
                </div>

                <div class="card-body">
            
                    {{-- Hiển thị lỗi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

    

                    <form action="{{ isset($product) ? route('products.update', $product->id) : route('products.store') }}"
                          method="POST" enctype="multipart/form-data" id="product-form" >
                        @csrf
                        @isset($product)
                            @method('PUT')
                        @endisset
                        <div class="row">
        <div class="col-lg-9 col-xl-8">
                        {{-- Tên sản phẩm --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tên sản phẩm</label>
                            <input type="text" name="name" class="form-control"
                                   value="{{ old('name', $product->name ?? '') }}"
                                   placeholder="Nhập tên sản phẩm" required>
                        </div>

                        {{-- Mô tả --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Mô tả sản phẩm</label>
                            <textarea id="editor" name="description" class="form-control" rows="3"
                                      placeholder="Nhập mô tả sản phẩm">{{ old('description', $product->description ?? '') }}</textarea>
                        </div>
                        <div class="mb-3">
                             <label class="form-label fw-semibold">Hình ảnh khác</label>
                                <input type="file" name="other_images[]" class="form-control" multiple {{ isset($product) ? '' : 'required' }}>
                                <div class="row">
                                    
                                        @if(isset($product) && $product->images)
                                            @foreach($product->images as $otherImage)
                                            <div class="col-md-3" style="position: relative;">
                                                <img src="{{ asset('backend/img/products/other_images/' . $otherImage->image) }}"
                                                     class="img-thumbnail mt-2"
                                                     style="width:100%;height:150px">
                                               <a href="{{ route('other.destroyImage', $otherImage->id) }}" style="position: absolute;top:5px;right:10px"><i class="fa-regular fa-trash-can fa-xl" style="color: #e66565;" onclick="return confirm('Bạn chắc chắn muốn xóa hình này không ?')"></i></a>
                                            </div>
                                            @endforeach
                                        @endif
                                    
                                </div>       
                                {{-- @if(isset($product) && $product->image)
                                    <img src="{{ asset('backend/img/products/' . $product->image) }}"
                                         class="img-thumbnail mt-2"
                                         style="width:70%;height:150px">
                                @endif --}}
                        </div>
                
                    </div>
                      

<div class="col-lg-3 col-xl-4">
      {{-- Giá + Danh mục --}}
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Giá gốc (VNĐ)</label>
                                <input type="number" name="price" class="form-control"
                                       value="{{ old('price', $product->price ?? '') }}"
                                       min="0" step="1" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Giá sale (VNĐ)</label>
                                <input type="number" name="sale_price" class="form-control"
                                       value="{{ old('sale_price', $product->sale_price ?? '') }}"
                                       min="0" step="1">
                            </div>
                        </div>
                        <div class="row">
                              <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Danh mục</label>
                                <select name="category_id" class="form-control" required>
                                    <option value="" disabled selected>-- Chọn danh mục --</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ old('category_id', $product->category_id ?? '') == $cat->id ? 'selected' : '' }}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        {{-- Trạng thái + Hình ảnh --}}
                        <div class="row">
                            
                                <label class="form-label fw-semibold">Trạng thái</label>
                                <div class="col-md-6 mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" value="1"
                                        {{ old('status', $product->status ?? 1) == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label">Hiển thị</label>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">   
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="status" value="0"
                                        {{ old('status', $product->status ?? 1) == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label">Ẩn</label>
                                </div>
                            </div>

                            
                        </div>
                        <div class="row">
                            <div class="col-md-12 mb-3">
                                <label class="form-label fw-semibold">Hình ảnh</label>
                                <input type="file" name="image" class="form-control"
                                       {{ isset($product) ? '' : 'required' }}>
                                @if(isset($product) && $product->image)
                                    <img src="{{ asset('backend/img/products/' . $product->image) }}"
                                         class="img-thumbnail mt-2"
                                         style="width:70%;height:150px">
                                @endif
                            </div>
                        </div>
                        {{-- Nút --}}
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="submit" class="btn btn-primary" id="save-product">
                                <i class="fas {{ isset($product) ? 'fa-save' : 'fa-plus' }}"></i>
                                {{ isset($product) ? 'Cập nhật' : 'Thêm mới' }}
                            </button>

                            <a href="{{ route('products.index') }}" class="btn btn-secondary">
                                <i class="fas fa-undo"></i> Quay lại
                            </a>
                        </div>
</div>
</div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<style>
    .ck-editor__editable_inline {
        min-height: 350px;
    }

    .ck-content img {
        max-width: 100%;
        height: auto;
    }
</style>

<link rel="stylesheet"
      href="{{ asset('vendor/ckeditor5/ckeditor5.css') }}">

<script src="{{ asset('vendor/ckeditor5/ckeditor5.umd.js') }}"></script>

<script>
    function initializeProductEditor() {
        const textarea = document.querySelector('#editor');
        const form = document.querySelector('#product-form');
        const saveButton = document.querySelector('#save-product');

        function showEditorError(message) {
            let errorBox = document.querySelector('#editor-error');

            if (!errorBox) {
                errorBox = document.createElement('div');
                errorBox.id = 'editor-error';
                errorBox.className = 'alert alert-danger mt-2';
                errorBox.setAttribute('role', 'alert');
                textarea.insertAdjacentElement('afterend', errorBox);
            }

            errorBox.textContent = message;
        }

        if (!textarea || !form || !saveButton) {
            console.error('Thiếu #editor, #product-form hoặc #save-product.');
            return;
        }

        if (!window.CKEDITOR) {
            showEditorError(
                'Không tải được CKEditor. Vui lòng kiểm tra kết nối và tải lại trang.'
            );
            return;
        }

        const {
            ClassicEditor,
            Essentials,
            Paragraph,
            Heading,
            Bold,
            Italic,
            Link,
            List,
            Image,
            ImageUpload,
            ImageToolbar,
            ImageCaption,
            ImageStyle,
            ImageResize,
            SimpleUploadAdapter,
            PendingActions
        } = window.CKEDITOR;

        ClassicEditor.create(textarea, {
            // Chỉ dùng 'GPL' nếu dự án đáp ứng điều kiện giấy phép GPL.
            // Nếu không, thay bằng license key phù hợp của bạn.
            licenseKey: 'GPL',

            plugins: [
                Essentials,
                Paragraph,
                Heading,
                Bold,
                Italic,
                Link,
                List,
                Image,
                ImageUpload,
                ImageToolbar,
                ImageCaption,
                ImageStyle,
                ImageResize,
                SimpleUploadAdapter,
                PendingActions
            ],

            toolbar: [
                'undo',
                'redo',
                '|',
                'heading',
                '|',
                'bold',
                'italic',
                'link',
                '|',
                'bulletedList',
                'numberedList',
                '|',
                'uploadImage'
            ],

            image: {
                upload: {
                    types: ['jpeg', 'png', 'webp']
                },

                toolbar: [
                    'imageTextAlternative',
                    'toggleImageCaption',
                    '|',
                    'imageStyle:inline',
                    'imageStyle:block',
                    'imageStyle:side',
                    '|',
                    'resizeImage'
                ]
            },

            simpleUpload: {
                uploadUrl: @json(route('editor.upload')),

                headers: {
                    'X-CSRF-TOKEN': @json(csrf_token()),
                    'Accept': 'application/json'
                }
            }
        })
        .then(editor => {
            window.productEditor = editor;

            const pendingActions = editor.plugins.get('PendingActions');

            const uploadStatus = document.createElement('div');
            uploadStatus.className = 'text-primary small mt-2';
            uploadStatus.setAttribute('role', 'status');

            editor.ui.view.element.insertAdjacentElement(
                'afterend',
                uploadStatus
            );

            function updateUploadStatus() {
                const uploading = pendingActions.hasAny;

                saveButton.disabled = uploading;
                uploadStatus.textContent = uploading
                    ? 'Đang tải ảnh lên, vui lòng chờ...'
                    : '';
            }

            pendingActions.on('change:hasAny', updateUploadStatus);
            updateUploadStatus();

            form.addEventListener('submit', event => {
                if (pendingActions.hasAny) {
                    event.preventDefault();
                    alert('Vui lòng đợi ảnh tải lên hoàn tất.');
                    return;
                }

                // Đưa HTML có chứa ảnh về textarea trước khi gửi form.
                editor.updateSourceElement();
            });
        })
        .catch(error => {
            console.error('Lỗi khởi tạo CKEditor:', error);

            showEditorError(
                'Không khởi tạo được CKEditor. Nhấn F12 → Console để xem chi tiết.'
            );
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener(
            'DOMContentLoaded',
            initializeProductEditor,
            { once: true }
        );
    } else {
        initializeProductEditor();
    }
</script>
@endsection
