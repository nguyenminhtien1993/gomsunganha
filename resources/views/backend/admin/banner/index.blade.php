@extends('backend.admin.layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mt-3 mb-3">
        <h3 class="m-0" style="color:blue;">DANH SÁCH BANNER</h3>
        <a href="{{ route('banners.create') }}" class="btn btn-primary">+ Thêm banner</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr class="text-center">
                            <th style="width: 70px;">STT</th>
                            <th style="width: 120px;">Ảnh</th>
                            <th>Tiêu đề</th>
                            <th style="width: 120px;">Loại</th>
                            <th style="width: 110px;">Thứ tự</th>
                            <th style="width: 120px;">Trạng thái</th>
                            <th style="width: 190px;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($banners as $index => $banner)
                            <tr>
                                <td class="text-center">{{ $banners->firstItem() + $index }}</td>
                                <td class="text-center">
                                    <img src="{{ asset('backend/img/banners/' . $banner->image) }}" alt="{{ $banner->title }}" style="width: 90px; height: 60px; object-fit: cover; border-radius: 6px;">
                                </td>
                                <td>{{ $banner->title }}</td>
                                <td class="text-center">
                                    @if(($banner->type?->value ?? $banner->type) === 'static')
                                        <span class="badge bg-info">Static</span>
                                    @else
                                        <span class="badge bg-primary">Auto</span>
                                    @endif
                                </td>
                                <td class="text-center">{{ $banner->sort_order }}</td>
                                <td class="text-center">
                                    @if($banner->status == 1)
                                        <span class="badge bg-success">Hiển thị</span>
                                    @else
                                        <span class="badge bg-secondary">Ẩn</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('banners.edit', $banner->id) }}" class="btn btn-primary btn-sm">Sửa</a>
                                    <form action="{{ route('banners.destroy', $banner->id) }}" method="POST" class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">Chưa có banner nào</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end">
            {{ $banners->links('pagination::bootstrap-5') }}
        </div>
    </div>
</div>
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.delete-form').forEach(function(form) {
            form.addEventListener('submit', function(e) {
                if (!confirm('Bạn có chắc chắn muốn xóa banner này?')) {
                    e.preventDefault();
                }
            });
        });
    });
</script>
@endpush
