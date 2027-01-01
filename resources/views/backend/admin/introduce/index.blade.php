@extends('backend.admin.layouts.app')

@section('content')
<div class="container-fluid">
	<div class="d-flex justify-content-between align-items-center mt-3 mb-3">
		<h3 class="m-0" style="color:blue;">NỘI DUNG GIỚI THIỆU</h3>
		<a href="{{ route('introduce.edit') }}" class="btn btn-primary">Chỉnh sửa</a>
	</div>

	@if(session('success'))
		<div class="alert alert-success">{{ session('success') }}</div>
	@endif

	<div class="card">
		<div class="card-body">
			@if($introduce)
				<div class="row g-3">
					<div class="col-md-4">
						@if($introduce->image)
							<img src="{{ asset('backend/img/introduce/' . $introduce->image) }}" alt="Ảnh giới thiệu" style="width: 100%; max-height: 320px; object-fit: cover; border-radius: 8px;">
						@else
							<div class="border rounded p-4 text-center text-muted">Chưa có hình ảnh</div>
						@endif
					</div>
					<div class="col-md-8">
						<h5 class="fw-bold">Nội dung</h5>
						<div class="border rounded p-3" style="white-space: pre-line; min-height: 160px;">{{ $introduce->content }}</div>
					</div>
				</div>
			@else
				<div class="text-center py-5">
					<p class="mb-3">Bạn chưa thêm nội dung giới thiệu.</p>
					<a href="{{ route('introduce.edit') }}" class="btn btn-primary">Thêm ngay</a>
				</div>
			@endif
		</div>
	</div>
</div>
@endsection
