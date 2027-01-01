@extends('frontend.layout.app')
@section('content')
    <section class="breadcrumb-area breadcrumb-bg" data-background="{{ asset('backend/img/banners/' . $banner_static->image) }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="breadcrumb-content">
                                <h2 class="title">Liên hệ</h2>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('home.index') }}">Trang chủ</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Liên hệ Gốm Sứ Ngân Hà</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
    </section>
   <section class="contact-area">
                <div class="contact-info-wrap contact-info-bg" data-background="">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-3 col-md-6">
                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="flaticon-call"></i>
                                    </div>
                                    <div class="content">
                                        <h4 class="title">Hotline</h4>
                                        <span>0384 118 212</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="flaticon-email"></i>
                                    </div>
                                    <div class="content">
                                        <h4 class="title">Email</h4>
                                        <span>gomsunganha@gmail.com</span>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="flaticon-location"></i>
                                    </div>
                                    <div class="content">
                                        <h4 class="title">Nhà máy sản xuất</h4>
                                        <span >Tổ 6, Bình Hòa 2,Tân Phước Khánh, Tp.HCM</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6">
                                <div class="contact-info-item">
                                    <div class="icon">
                                        <i class="flaticon-location-1"></i>
                                    </div>
                                    <div class="content">
                                        <h4 class="title">Văn phòng chính</h4>
                                        <span>Tổ 6, Bình Hòa 2,Tân Phước Khánh, Tp.HCM</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="contact-wrap">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6">
                                <div class="contact-content">
                                    <div class="section-title mb-15">
                                         {{-- <div id="contact-response" class="mt-3"></div> --}}
                                        <span class="sub-title">LIÊN HỆ</span>
                                        <h2 class="title">Liên hệ <span>chúng tôi</span></h2>
                                    </div>
                                    <p>Chúng tôi sẽ giải đáp thắc mắc của bạn qua email sớm nhất đến bạn</p>
                                    <form id="contact-form" method="POST">
                                        <div class="contact-form-wrap">
                                            <div class="form-grp">
                                                <input name="name" type="text" placeholder="Họ tên *" required>
                                            </div>
                                            <div class="form-grp">
                                                <input name="email" type="email" placeholder="Địa chỉ email *" required>
                                            </div>
                                            <div class="form-grp">
                                                <input name="subject" type="text" placeholder="Chủ đề *" required>
                                            </div>
                                            <div class="form-grp">
                                                <textarea name="message" placeholder="Nội dung *" required></textarea>
                                            </div>
                                            <button type="button" id="submit-btn" onclick="saveContact()">Gửi đến chúng tôi</button>
                                        </div>
                                    </form>
                                   
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="contact-map">
                                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1958.235953264891!2d106.71103574442748!3d11.003176600000005!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3174d106841b25a7%3A0x9b972fd2323b3202!2zQ8agIFPhu54gR-G7kE0gTeG7uCBOR0jhu4YgTkfDgk4gSMOA!5e0!3m2!1svi!2s!4v1770608082757!5m2!1svi!2s" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
@endsection

<script>
function saveContact() {
    let form = document.getElementById('contact-form');
    let formData = new FormData(form);
    let submitBtn = document.getElementById('submit-btn');
    // let responseDiv = document.getElementById('contact-response');

    // Disable button to prevent multiple submissions
    submitBtn.disabled = true;
    submitBtn.innerHTML = 'Đang gửi...';

    // Clear previous response
    // responseDiv.innerHTML = '';

    fetch("{{ route('contact.create') }}", {
        method: "POST",
        body: formData,
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "error") {
           Swal.fire({
                icon: 'error',
                title: 'Lỗi',
                text: data.message,
            });
        } else {
           Swal.fire({
                icon: 'success',
                title: 'Thành công',
                text: data.message,
            });
            // Reset form on success
            form.reset();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Lỗi',
            text: 'Có lỗi xảy ra khi gửi form. Vui lòng thử lại sau.',
        });
    })
    .finally(() => {
        // Re-enable button
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Gửi đến chúng tôi';
    });
}

// Prevent form submission on Enter key
document.getElementById('contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    saveContact();
});
</script>
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>  
@endpush
<style>
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid transparent;
    border-radius: 4px;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}

.alert-danger {
    color: #721c24;
    background-color: #f8d7da;
    border-color: #f5c6cb;
}

.alert-dismissible {
    position: relative;
    padding-right: 35px;
}

.btn-close {
    position: absolute;
    top: 5px;
    right: 10px;
    padding: 5px;
    background: none;
    border: none;
    font-size: 18px;
    cursor: pointer;
}

#submit-btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>