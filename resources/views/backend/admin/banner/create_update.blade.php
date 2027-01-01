@extends('backend.admin.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow border-0 mt-3">
                <div class="card-header text-center bg-primary text-white fw-bold">
                    {{ isset($banner) ? 'CHỈNH SỬA BANNER' : 'THÊM MỚI BANNER' }}
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ isset($banner) ? route('banners.update', $banner->id) : route('banners.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @isset($banner)
                            @method('PUT')
                        @endisset

                        <div class="row">
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Tiêu đề</label>
                                    <input type="text" name="title" class="form-control" value="{{ old('title', $banner->title ?? '') }}" required maxlength="150">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Loại banner</label>
                                    <select name="type" class="form-select" required>
                                        <option value="auto" {{ old('type', isset($banner) ? ($banner->type?->value ?? $banner->type) : 'auto') === 'auto' ? 'selected' : '' }}>Auto</option>
                                        <option value="static" {{ old('type', isset($banner) ? ($banner->type?->value ?? $banner->type) : 'auto') === 'static' ? 'selected' : '' }}>Static</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Thứ tự hiển thị</label>
                                    <input type="number" name="sort_order" class="form-control" min="0" value="{{ old('sort_order', $banner->sort_order ?? 0) }}">
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold d-block">Trạng thái</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" value="1" {{ old('status', $banner->status ?? 1) == 1 ? 'checked' : '' }}>
                                        <label class="form-check-label">Hiển thị</label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="status" value="0" {{ old('status', $banner->status ?? 1) == 0 ? 'checked' : '' }}>
                                        <label class="form-check-label">Ẩn</label>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Hình ảnh banner {{ isset($banner) ? '' : '*' }}</label>
                                    <input type="file" id="image-input" name="image" class="form-control" accept="image/*" {{ isset($banner) ? '' : 'required' }}>
                                </div>

                                <div class="mb-2">
                                    <img id="preview-image"
                                         src="{{ isset($banner) ? asset('backend/img/banners/' . $banner->image) : '' }}"
                                         alt="preview"
                                         style="width: 100%; max-height: 180px; object-fit: cover; border-radius: 6px; {{ isset($banner) ? '' : 'display:none;' }}">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-3">
                            <button type="submit" class="btn btn-primary">
                                {{ isset($banner) ? 'Cập nhật' : 'Thêm mới' }}
                            </button>
                            <a href="{{ route('banners.index') }}" class="btn btn-secondary">Quay lại</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const imageInput = document.getElementById('image-input');
        const previewImage = document.getElementById('preview-image');

        imageInput.addEventListener('change', function (event) {
            const file = event.target.files[0];
            if (!file) {
                return;
            }

            const reader = new FileReader();
            reader.onload = function (e) {
                previewImage.src = e.target.result;
                previewImage.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    });
</script>
@endpush
