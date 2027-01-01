@extends('backend.admin.layouts.app')

@section('content')
<div class="container">
	<div class="row justify-content-center">
		<div class="col-lg-10">
			<div class="card shadow border-0 mt-3">
				<div class="card-header text-center bg-primary text-white fw-bold">
					CẬP NHẬT NỘI DUNG GIỚI THIỆU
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

					<form action="{{ route('introduce.update') }}" method="POST" enctype="multipart/form-data">
						@csrf

						<div class="mb-3">
							<label class="form-label fw-semibold">Nội dung giới thiệu</label>
							<textarea name="content" class="form-control" rows="10" required>{{ old('content', $introduce->content ?? '') }}</textarea>
						</div>

						<div class="mb-3">
							<label class="form-label fw-semibold">Hình ảnh giới thiệu</label>
							<input type="file" id="image-input" name="image" class="form-control" accept="image/*">
							<small class="text-muted">Định dạng hỗ trợ: jpg, jpeg, png, webp. Tối đa 3MB.</small>
						</div>

						<div class="mb-3">
							<img id="preview-image"
								 src="{{ !empty($introduce?->image) ? asset('backend/img/introduce/' . $introduce->image) : '' }}"
								 alt="preview"
								 style="width: 100%; max-height: 280px; object-fit: cover; border-radius: 6px; {{ !empty($introduce?->image) ? '' : 'display:none;' }}">
						</div>

						<div class="d-flex justify-content-end gap-2 mt-3">
							<button type="submit" class="btn btn-primary">Lưu thay đổi</button>
							<a href="{{ route('introduce.index') }}" class="btn btn-secondary">Quay lại</a>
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

		if (!imageInput || !previewImage) {
			return;
		}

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
