@extends('backend.admin.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h3 style="color:blue">CHI TIẾT TIN TỨC</h3>
                <div>
                    <a href="{{ route('news.edit', $news->id) }}" class="btn btn-primary">Chỉnh sửa</a>
                    <a href="{{ route('news.index') }}" class="btn btn-secondary">Quay lại</a>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2 class="mb-3">{{ $news->title }}</h2>
                            
                            @if($news->summary)
                                <div class="alert alert-light">
                                    <strong>Tóm tắt:</strong><br>
                                    {{ $news->summary }}
                                </div>
                            @endif

                            <div class="content mt-3">
                                <strong>Nội dung:</strong>
                                <div class="mt-2" style="line-height: 1.6;">
                                    {!! nl2br(e($news->content)) !!}
                                </div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            @if($news->image)
                                <div class="mb-3">
                                    <img src="{{ $news->image_url }}" alt="{{ $news->title }}" 
                                         class="img-fluid" style="max-height: 300px; width: 100%; object-fit: cover;">
                                </div>
                            @endif

                            <div class="card bg-light">
                                <div class="card-body">
                                    <h6 class="card-title">Thông tin</h6>
                                    
                                    <div class="mb-2">
                                        <strong>Slug:</strong><br>
                                        <small class="text-muted">{{ $news->slug }}</small>
                                    </div>

                                    <div class="mb-2">
                                        <strong>Danh mục:</strong><br>
                                        <span class="badge bg-info">{{ $news->category_name }}</span>
                                    </div>

                                    <div class="mb-2">
                                        <strong>Trạng thái:</strong><br>
                                        <span class="badge {{ $news->status == 'published' ? 'bg-success' : ($news->status == 'draft' ? 'bg-warning' : 'bg-secondary') }}">
                                            {{ ucfirst($news->status) }}
                                        </span>
                                    </div>

                                    <div class="mb-2">
                                        <strong>Lượt xem:</strong><br>
                                        {{ number_format($news->views ?? 0) }}
                                    </div>

                                    <div class="mb-2">
                                        <strong>Tác giả:</strong><br>
                                        {{ $news->author->name ?? 'N/A' }}
                                    </div>

                                    <div class="mb-2">
                                        <strong>Ngày tạo:</strong><br>
                                        {{ $news->created_at->format('d/m/Y H:i') }}
                                    </div>

                                    <div class="mb-2">
                                        <strong>Ngày cập nhật:</strong><br>
                                        {{ $news->updated_at->format('d/m/Y H:i') }}
                                    </div>

                                    @if($news->published_at)
                                        <div class="mb-2">
                                            <strong>Ngày xuất bản:</strong><br>
                                            {{ $news->published_at->format('d/m/Y H:i') }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if($news->status == 'published')
                                <div class="mt-3">
                                    <a href="{{ route('frontend.news.show', $news->slug) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-external-link-alt"></i> Xem trên Frontend
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <form action="{{ route('news.destroy', $news->id) }}" method="POST" style="display:inline;" class="delete-form">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Xóa tin tức</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('script')
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Confirm before delete
            document.querySelectorAll('.delete-form').forEach(function(form) {
                form.addEventListener('submit', function(e) {
                    if(!confirm('Bạn có chắc chắn muốn xóa tin tức này? Hành động này không thể hoàn tác!')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush