 <div id="sticky-header" class="menu-area">
                <div class="container custom-container">
                    <div class="row">
                        <div class="col-12">
                            <div class="menu-wrap">
                                <div class="mobile-nav-toggler"><i class="fas fa-bars"></i></div>
                                <nav class="menu-nav">
                                    <div class="logo">
                                        {{-- <a href="index-2.html"><img src="{{ asset('img/logo/logo_nganha-removebg-preview.png') }}" alt="Logo" width="200px" height="200px"></a> --}}
                                        <h4 style="font-family: 'Great Vibes', cursive; font-size: 32px; color: #6b21a8;">
    Ngân Hà
</h4>
                                    </div>
                                    <div class="navbar-wrap main-menu d-none d-lg-flex">
                                        <ul class="navigation">
                                            <li class="active menu-item-has-children"><a href="{{ route('home.index') }}">Trang chủ</a>
                                                {{-- <ul class="sub-menu">
                                                    <li class="active"><a href="index-2.html">Home One</a></li>
                                                    <li><a href="index-3.html">Home Two</a></li>
                                                    <li><a href="index-4.html">Home Three</a></li>
                                                </ul> --}}
                                            </li>
                                            {{-- <li><a href="about.html">Về chúng tôi</a></li> --}}
                                            <li class="menu-item-has-children"><a href="#">SẢN PHẨM</a>
                                                <ul class="sub-menu">
                                                    @foreach ($categories as $cath )
                                                         <li><a href="{{ route('home.category', $cath->slug) }}">{{$cath->name}}</a></li>
                                                    @endforeach
                                                   
                                                    
                                                </ul>
                                            </li>
                                            
                                            <li><a href="{{ route('frontend.news.index') }}">Tin tức</a></li>
                                            <li><a href="{{ route('contact.index') }}">Liên hệ</a></li>
                                        </ul>
                                    </div>
                                    <div class="header-action d-none d-md-block">
                                        <ul class="list-wrap">
                                            <li class="header-search">
                                                <a href="#"><i class="flaticon-search"></i></a>
                                            </li>
                                            {{-- <li class="header-shop-cart">
                                                <a href="#">
                                                    <i class="flaticon-shopping-basket"></i>
                                                    <span>0</span>
                                                </a>
                                            </li> --}}
                                            <li class="header-btn"><a href="tel:0384118212" class="btn"> <i class="fas fa-phone-volume">  0384118212</i> </a></li>
                                        </ul>
                                    </div>
                                </nav>
                            </div>

                            <!-- Mobile Menu  -->
                            <div class="mobile-menu">
                                <nav class="menu-box">
                                    <div class="close-btn"><i class="fas fa-times"></i></div>
                                    <div class="nav-logo">
                                        <a href="index-2.html"><img src="{{ asset('img/logo/logo.png') }}" alt="Logo"></a>
                                    </div>
                                    <div class="menu-outer">
                                        <!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header-->
                                    </div>
                                    <div class="social-links">
                                        <ul class="clearfix list-wrap">
                                            <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                            <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                            <li><a href="#"><i class="fab fa-instagram"></i></a></li>
                                            <li><a href="#"><i class="fab fa-linkedin-in"></i></a></li>
                                            <li><a href="#"><i class="fab fa-youtube"></i></a></li>
                                        </ul>
                                    </div>
                                </nav>
                            </div>
                            <div class="menu-backdrop"></div>
                            <!-- End Mobile Menu -->

                        </div>
                    </div>
                </div>
            </div>

            <!-- header-search -->
            <div class="search-popup-wrap" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="search-wrap text-center">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <div class="search-form">
                                    <form action="#">
                                        <input type="text" placeholder="Enter your keyword...">
                                        <button class="search-btn"><i class="flaticon-search"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="search-backdrop"></div>
            <!-- header-search-end -->