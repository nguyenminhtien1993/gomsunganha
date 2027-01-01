@extends('backend.admin.layouts.app')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card shadow-lg">
                <div class="card-body text-center px-4 px-md-5">
                <div class="mb-4">
                    <b>{{ isset($category) ? 'CHỈNH SỬA DANH MỤC' : 'THÊM MỚI DANH MỤC' }}</b>
                </div>
                <h6 class="mb-4 text-muted">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li style="list-style-type: none;">{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </h6>
                <form action="{{ isset($category) ? route('categories.update', $category->id) : route('categories.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(isset($category))
                        @method('PUT')
                    @endif
                    <div class="mb-3 text-start">
                        <label for="name" class="form-label">Tên danh mục: </label>
                        <input id="name" type="text" class="form-control" name="name" value="{{ old('name', $category->name ?? '') }}" required autocomplete="name" autofocus placeholder="Vui lòng nhập tên danh mục!">
                        @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="mb-3 text-start">
                        <label for="status" class="form-label">Trạng thái: </label>
                        <div class="radio">
                            <label><input type="radio" name="status" value="1" {{ old('status', $category->status ?? 1) == 1 ? 'checked' : '' }}> Hiển thị </label>
                            &nbsp; &nbsp;
                            <label><input type="radio" name="status" value="0" {{ old('status', $category->status ?? 1) == 0 ? 'checked' : '' }}> Ẩn </label>
                        </div>
                        @error('status')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                        @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <button type="submit" class="btn btn-primary mb-4">
                                <i class="fas {{ isset($category) ? 'fa-save' : 'fa-plus' }}"></i> {{ isset($category) ? 'Cập nhật' : 'Thêm mới' }}
                            </button>
                        </div>
                        <div class="col-md-6">
                            <a href="{{ route('categories.index') }}" class="btn btn-warning"><i class="fas fa-undo"></i> Quay lại</a>
                        </div>
                    </div>
                </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
