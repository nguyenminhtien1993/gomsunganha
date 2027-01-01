    <div class="footer-area" style="background: linear-gradient(180deg, #72625f 0%, #7c4f4f 100%);">
                {{-- <div class="footer-logo-area">
                    <div class="container">
                        <div class="footer-logo-wrap">
                            <ul class="list-wrap">
                                <li class="order-0 order-lg-2">
                                    <div class="footer-logo">
                                        <a href="index-2.html"><img src="{{ asset('img/logo/w_logo.png') }}" alt=""></a>
                                    </div>
                                </li>
                                <li>
                                    <div class="footer-social">
                                        <ul class="list-wrap">
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fab fa-pinterest-p"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                        </ul>
                                    </div>
                                </li>
                                <li class="order-lg-3">
                                    <div class="footer-newsletter">
                                        <h4 class="title">Nhận thông tin qua email</h4>
                                        <form action="#">
                                            <input type="email" placeholder="Nhập email của bạn...">
                                            <button type="submit">Đăng ký</button>
                                        </form>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div> --}}
                <div class="footer-top">
                    <div class="container">
                        <div class="row">
                             <div class="col-lg-2 col-md-6 col-sm-4">
                                {{-- <h4 class="fw-title">Thương hiệu Vi</h4> --}}
                               <img src="{{ asset('backend/img/logo/logo_nganha.png') }}" alt="" srcset="" height="200px" style="border-radius: 12px;">
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="footer-widget">
                                    <h4 class="fw-title">Liên kết nhanh</h4>
                                    <div class="footer-link">
                                        <ul class="list-wrap">
                                            <li><a href="{{ route('products.index') }}">GỐM TRANG TRÍ</a></li>
                                            
                                            <li><a href="{{ route('products.index') }}">GỐM GIA DỤNG</a></li>
                                            <li><a href="{{ route('products.index') }}">VỀ CHÚNG TÔI</a></li>
                                            <li><a href="{{ route('news.index') }}">LIÊN HỆ</a></li>
                                            <li><a href="{{ route('news.index') }}">TIN TỨC</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-6">
                                <div class="footer-widget">
                                    <h4 class="fw-title">Liên hệ</h4>
                                    <div class="footer-contact">
                                        <ul class="list-wrap">
                                            <li><a href=""> Tổ 6, Bình Hòa 2, phường Tân Phước Khánh, Thành phố Hồ Chí Minh </a></li>
                                            <li><a href="tel:0384118212">0384118212</a></li>
                                            <li><a href="mailto:info@gomsunganha.com">info@gomsunganha.com</a></li>
                                        </ul>
                                    </div>
                                    <div class="footer-content">
                                        <h4 class="fw-title">Thời gian hoạt động</h4>
                                        <p>Thứ hai đến chủ nhật<span> 24/7</span></p>
                                    </div>
                                </div>
                            </div>
                           
                            
                             <div class="col-lg-4 col-md-6 col-sm-8">
                                     <div class="footer-widget">
                                    <h4 class="fw-title">Xưởng sản xuất</h4>
                                    <div class="footer-contact">
                                        <ul class="list-wrap">
                                            <li><a href=""> Tổ 6, Bình Hòa 2, phường Tân Phước Khánh, Thành phố Hồ Chí Minh </a></li>
                                            <li><a href="tel:0384118212">0384118212</a></li>
                                            <li><a href="mailto:info@gomsunganha.com">info@gomsunganha.com</a></li>
                                        </ul>
                                    </div>
                                    <div class="footer-content">
                                        <h4 class="fw-title">Thời gian hoạt động</h4>
                                        <p>Thứ hai đến chủ nhật<span> 24/7</span></p>
                                    </div>
                
                            </div>
                           
                        </div>
                    </div>
                </div>
                <div class="footer-bottom">
                    <div class="container">
                        <div class="row align-items-center">
                            <div class="col-lg-6 col-md-7">
                                <div class="copyright-text">
                                    <p>Bản quyền thuộc về <a href="index-2.html">Gốm Sứ Ngân Hà</a> © 2026</p>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-5">
                                <div class="footer-card text-end">
                                    <img src="{{ asset('img/images/card.png') }}" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            {{-- ----------------
             --}}
             {{-- nút gọi điện, zalo, mail --}}
             <script type="text/javascript" src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script type="text/javascript" src="https://web.cmbliss.com/webtools/hotline/js/hotline.js"></script>
<script type="text/javascript">$("body").hotline({phone:"0384118212",p_bottom:true,bottom:0,p_left:true,left:0,bg_color:"#e60808",abg_color:"rgba(230, 8, 8, 0.7)",show_bar:true,position:"fixed",});</script>