@extends('frontend.layout.app')
@section('content')
    <!-- area-bg -->
            <div class="area-bg" data-background="{{ asset('img/bg/area_bg.jpg') }}">

        {{-- banner area  --}}
                <style>
                    .hero-slider-wrap {
                        width: 100%;
                        padding: 0;
                        position: relative;
                    }

                    .slideshow-container {
                        width: 100%;
                        height: 100vh;
                        margin: 0 auto;
                        border-radius: 0;
                        overflow: hidden;
                        position: relative;
                        background: linear-gradient(135deg, #f8f1e7 0%, #f2dfc8 100%);
                        box-shadow: none;
                    }

                    .mySlides {
                        display: block;
                        position: relative;
                        width: 100%;
                        height: 100%;
                        position: absolute;
                        inset: 0;
                        opacity: 0;
                        visibility: hidden;
                        z-index: 1;
                        transition: opacity 1.05s cubic-bezier(0.22, 1, 0.36, 1), visibility 1.05s;
                        will-change: opacity;
                    }

                    .mySlides.is-active {
                        opacity: 1;
                        visibility: visible;
                        z-index: 2;
                    }

                    .mySlides img {
                        width: 100%;
                        height: 100%;
                        object-fit: cover;
                        display: block;
                        transform: scale(1.06);
                        transition: transform 6.5s ease;
                        will-change: transform;
                    }

                    .mySlides.is-active img {
                        transform: scale(1);
                    }

                    .mySlides::after {
                        content: "";
                        position: absolute;
                        inset: 0;
                        background: linear-gradient(to top, rgba(41, 30, 20, 0.62) 0%, rgba(41, 30, 20, 0.08) 60%);
                    }

                    .text {
                        position: absolute;
                        left: clamp(16px, 5vw, 72px);
                        right: clamp(16px, 5vw, 72px);
                        bottom: clamp(50px, 9vh, 84px);
                        z-index: 2;
                        color: #fff8ef;
                        font-size: clamp(16px, 2.2vw, 34px);
                        font-weight: 600;
                        max-width: 760px;
                        line-height: 1.3;
                        letter-spacing: 0.3px;
                        text-shadow: 0 4px 16px rgba(0, 0, 0, 0.28);
                    }

                    .numbertext {
                        position: absolute;
                        top: 14px;
                        left: 14px;
                        z-index: 2;
                        color: #fff8ef;
                        background: rgba(45, 30, 20, 0.42);
                        padding: 4px 10px;
                        border-radius: 14px;
                        font-size: 12px;
                        font-weight: 600;
                    }

                    .slider-dots {
                        display: flex;
                        justify-content: center;
                        gap: 8px;
                        margin: 0;
                        position: absolute;
                        left: 50%;
                        bottom: 28px;
                        transform: translateX(-50%);
                        z-index: 3;
                    }

                    .dot {
                        width: 11px;
                        height: 11px;
                        border-radius: 50%;
                        background-color: #d2b48c;
                        transition: all 0.35s ease;
                    }

                    .dot.active {
                        width: 28px;
                        border-radius: 999px;
                        background-color: #8c5a2f;
                    }

                    @media (max-width: 991px) {
                        .slideshow-container {
                            height: 72vh;
                            min-height: 420px;
                        }
                    }

                    @media (max-width: 575px) {
                        .slideshow-container {
                            height: 66vh;
                            min-height: 360px;
                        }

                        .text {
                            bottom: 56px;
                            left: 14px;
                            right: 14px;
                            font-size: 18px;
                        }

                        .slider-dots {
                            bottom: 18px;
                        }
                    }
                </style>
                <section class="hero-slider-wrap">
                    <div class="slideshow-container">
                        @forelse ($banners as $banner)
                            <div class="mySlides fade">
                                <div class="numbertext">{{ $banner->sort_order }}</div>
                                <img src="{{ asset('backend/img/banners/' . $banner->image) }}" alt="{{ $banner->title }}">
                                <div class="text">{{ $banner->title }}</div>
                            </div>
                        @empty
                            <div class="mySlides is-active">
                                <img src="{{ asset('backend/img/logo/logo_nganha.png') }}" alt="Banner">
                                <div class="text">Thương hiệu Việt</div>
                            </div>
                        @endforelse
                    </div>

                    <div class="slider-dots" aria-label="Slider indicators">
                        @foreach ($banners as $banner)
                            <span class="dot" aria-hidden="true"></span>
                        @endforeach
                    </div>
                </section>
                <script>
                    let slideIndex = 0;
                    const slideDelay = 4500;
                    let slideTimer = null;

                    function setActiveSlide(index, slides, dots) {
                        for (let i = 0; i < slides.length; i++) {
                            slides[i].classList.remove('is-active');
                        }

                        for (let i = 0; i < dots.length; i++) {
                            dots[i].classList.remove('active');
                        }

                        slides[index].classList.add('is-active');
                        if (dots[index]) {
                            dots[index].classList.add('active');
                        }
                    }

                    function initSlider() {
                        const slides = document.getElementsByClassName('mySlides');
                        const dots = document.getElementsByClassName('dot');

                        if (!slides.length) {
                            return;
                        }

                        setActiveSlide(slideIndex, slides, dots);

                        slideTimer = setInterval(() => {
                            slideIndex = (slideIndex + 1) % slides.length;
                            setActiveSlide(slideIndex, slides, dots);
                        }, slideDelay);

                        document.addEventListener('visibilitychange', () => {
                            if (document.hidden) {
                                clearInterval(slideTimer);
                                return;
                            }

                            clearInterval(slideTimer);
                            slideTimer = setInterval(() => {
                                slideIndex = (slideIndex + 1) % slides.length;
                                setActiveSlide(slideIndex, slides, dots);
                            }, slideDelay);
                        });
                    }

                    initSlider();
                </script>
        {{-- banner end --}}
                <!-- features-area -->
                <section class="features-area pt-130 pb-70">
                    <div class="container">
                        <div class="row">
                            @foreach ($new_products as $new_product)
                                 <div class="col-lg-6">
                                <div class="features-item tg-motion-effects">
                                    <div class="features-content">
                                        <span>{{ $new_product->category->name }}</span>
                                        <h4 class="title"><a href="{{ route('home.product', $new_product->slug) }}">{{ $new_product->name }}</a></h4>
                                        @if ($new_product->sale_price>0)
                                                    <div><s>{{number_format($new_product->price)}} </s>    </div>
                                                    <div class="price">{{number_format($new_product->sale_price)}} VNĐ</div>
                                                    @else
                                                        <span >{{number_format($new_product->price)}} VNĐ</span>
                                                    @endif
                                    </div>
                                    <div class="features-img">
                                        <img src="{{ asset('backend/img/products/' . $new_product->image) }}" alt="" style="border-radius: 50%; width: 240px; height: 240px; object-fit: cover;">
                                        <div class="features-shape">
                                            <img src="{{ asset('img/images/features_shape.png') }}" alt="" class="tg-motion-effects4">
                                        </div>
                                    </div>
                                    <div class="features-overlay-shape" data-background="{{ asset('img/images/features_overlay.png') }}"></div>
                                </div>
                            </div>
                            @endforeach
                           
                          
                        </div>
                    </div>
                </section>
                <!-- features-area-end -->

            </div>
            <!-- area-bg-end -->

            <!-- product-area -->
            {{-- <section class="product-area product-bg" data-background="{{ asset('img/bg/product_bg01.jpg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title text-center mb-60">
                                <span class="sub-title">Organic Shop</span>
                                <h2 class="title">Our Organic Products</h2>
                                <div class="title-shape" data-background="{{ asset('img/images/title_shape.png') }}"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="product-item">
                                <div class="product-img">
                                    <a href="shop-details.html"><img src="{{ asset('img/product/product_img01.png') }}" alt=""></a>
                                </div>
                                <div class="product-content">
                                    <div class="line" data-background="{{ asset('img/images/line.png') }}"></div>
                                    <h4 class="title"><a href="shop-details.html">hamburg meat</a></h4>
                                    <h6 class="price">$6.99</h6>
                                    <div class="product-tag">
                                        <ul class="list-wrap">
                                            <li><a href="shop.html">Garden,</a></li>
                                            <li><a href="shop.html">Tools</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="product-shape">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 401 314" preserveAspectRatio="none">
                                        <path d="M331.5,1829h361a20,20,0,0,1,20,20l-29,274a20,20,0,0,1-20,20h-292a20,20,0,0,1-20-20l-40-274A20,20,0,0,1,331.5,1829Z" transform="translate(-311.5 -1829)" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="product-item">
                                <div class="product-img">
                                    <a href="shop-details.html"><img src="{{ asset('img/product/product_img02.png') }}" alt=""></a>
                                </div>
                                <div class="product-content">
                                    <div class="line" data-background="{{ asset('img/images/line.png') }}"></div>
                                    <h4 class="title"><a href="shop-details.html">roast chicken</a></h4>
                                    <h6 class="price">$4.99</h6>
                                    <div class="product-tag">
                                        <ul class="list-wrap">
                                            <li><a href="shop.html">Garden,</a></li>
                                            <li><a href="shop.html">Tools</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="product-shape">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 401 314" preserveAspectRatio="none">
                                        <path d="M331.5,1829h361a20,20,0,0,1,20,20l-29,274a20,20,0,0,1-20,20h-292a20,20,0,0,1-20-20l-40-274A20,20,0,0,1,331.5,1829Z" transform="translate(-311.5 -1829)" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="product-item">
                                <div class="product-img">
                                    <a href="shop-details.html"><img src="{{ asset('img/product/product_img03.png') }}" alt=""></a>
                                </div>
                                <div class="product-content">
                                    <div class="line" data-background="{{ asset('img/images/line.png') }}"></div>
                                    <h4 class="title"><a href="shop-details.html">stack meats</a></h4>
                                    <h6 class="price">$8.99</h6>
                                    <div class="product-tag">
                                        <ul class="list-wrap">
                                            <li><a href="shop.html">Garden,</a></li>
                                            <li><a href="shop.html">Tools</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="product-shape">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 401 314" preserveAspectRatio="none">
                                        <path d="M331.5,1829h361a20,20,0,0,1,20,20l-29,274a20,20,0,0,1-20,20h-292a20,20,0,0,1-20-20l-40-274A20,20,0,0,1,331.5,1829Z" transform="translate(-311.5 -1829)" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="shop-shape">
                    <img src="{{ asset('img/product/product_shape01.png') }}" alt="">
                </div>
            </section> --}}
            
            <!-- product-area-end -->

            <!-- gallery-area -->
            <div class="gallery-area gallery-bg" data-background="assets/img/bg/product_bg01.jpg">
                <div class="container">
                    <div class="gallery-item-wrap">
                        <div class="row justify-content-center">
                            <div class="col-88">
                                <div class="gallery-active">
                                    @foreach ( $banners_body as $banner )
                                         <div class="gallery-item">
                                        <a href="{{ asset('backend/img/banners/' . $banner->image) }}" class="popup-image"><img src="{{ asset('backend/img/banners/' . $banner->image) }}" alt=""></a>
                                    </div>
                                    @endforeach
                                   
                                   
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- gallery-area-end -->

            <!-- product-area -->
            <section class="product-area-two product-bg-two" data-background="{{ asset('img/bg/product_bg02.jpg') }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title text-center mb-70">
                                <span class="sub-title">GỐM SỨ NGÂN HÀ</span>
                                <h2 class="title">VỀ CHÚNG TÔI</h2>
                                <div class="title-shape" data-background="{{ asset('img/images/title_shape.png') }}"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                       <div class="col-md-3">
                        <img src="{{ asset('backend/img/introduce/' . $introduce->image) }}" alt="Gom su Ngan Ha" srcset="" width="100%" height="350px">
                       </div>
                       <div class="col-md-9" data-readmore-wrapper>
                        <style>
                            .about-readmore-content {
                                position: relative;
                                overflow: hidden;
                                max-height: 300px;
                                transition: max-height 0.35s ease;
                            }

                            .about-readmore-content::after {
                                content: "";
                                position: absolute;
                                left: 0;
                                right: 0;
                                bottom: 0;
                                height: 56px;
                                background: linear-gradient(to bottom, rgba(242, 229, 214, 0), rgba(242, 229, 214, 1));
                            }

                            .about-readmore-content.is-expanded {
                                max-height: 2000px;
                            }

                            .about-readmore-content.is-expanded::after {
                                display: none;
                            }

                            .about-readmore-toggle {
                                display: none;
                                margin-top: 10px;
                                padding: 0;
                                border: 0;
                                background: transparent;
                                color: #8c5a2f;
                                font-weight: 700;
                                cursor: pointer;
                            }

                            .about-readmore-toggle.is-visible {
                                display: inline-block;
                            }
                        </style>
                        <div class="about-readmore-content" data-readmore-content>
                            {!! nl2br(e($introduce->content)) !!}
                        </div>
                        <button type="button" class="about-readmore-toggle" data-readmore-toggle>Xem thêm</button>
                       </div>
                    </div>
                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                            const wrapper = document.querySelector('[data-readmore-wrapper]');

                            if (!wrapper) {
                                return;
                            }

                            const content = wrapper.querySelector('[data-readmore-content]');
                            const toggle = wrapper.querySelector('[data-readmore-toggle]');

                            if (!content || !toggle) {
                                return;
                            }

                            if (content.scrollHeight <= content.clientHeight + 7) {
                                return;
                            }

                            toggle.classList.add('is-visible');

                            toggle.addEventListener('click', () => {
                                const isExpanded = content.classList.toggle('is-expanded');
                                toggle.textContent = isExpanded ? 'Thu gọn' : 'Xem thêm';
                            });
                        });
                    </script>
                    {{-- <div class="shop-now-btn text-center mt-40">
                        <a href="shop.html" class="btn">Shop Now</a>
                    </div> --}}
                </div>
            </section>
            <!-- product-area-end -->

            <!-- team-area -->
            {{-- <section class="team-area team-bg" data-background="{{ asset('img/bg/team_bg.jpg') }}">
                <div class="container custom-container-two">
                    <div class="row align-items-center">
                        <div class="col-lg-4">
                            <div class="team-content-wrap">
                                <div class="section-title white-title mb-50">
                                    <span class="sub-title">Meet Our Team</span>
                                    <h2 class="title">Our CREATIVE Team</h2>
                                </div>
                                <p>BUY SMOKEY GRILLED meats and CHICKEN <span>GET catling</span>  FREE</p>
                                <a href="shop.html" class="btn">Shop Now</a>
                            </div>
                        </div>
                        <div class="col-lg-8">
                            <div class="team-item-wrap">
                                <div class="row justify-content-center">
                                    <div class="col-lg-4 col-md-6 col-sm-8">
                                        <div class="team-item">
                                            <div class="team-thumb">
                                                <img src="{{ asset('img/team/team_img01.jpg') }}" alt="">
                                                <a href="team-details.html" class="link-btn"><i class="fas fa-plus"></i></a>
                                            </div>
                                            <div class="team-content">
                                                <div class="line" data-background="{{ asset('img/images/line.png') }}"></div>
                                                <h4 class="title"><a href="team-details.html">Alaxzender pilot</a></h4>
                                                <span>stack expert</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-8">
                                        <div class="team-item">
                                            <div class="team-thumb">
                                                <img src="{{ asset('img/team/team_img02.jpg') }}" alt="">
                                                <a href="team-details.html" class="link-btn"><i class="fas fa-plus"></i></a>
                                            </div>
                                            <div class="team-content">
                                                <div class="line" data-background="{{ asset('img/images/line.png') }}"></div>
                                                <h4 class="title"><a href="team-details.html">Starlee jonson</a></h4>
                                                <span>stack expert</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-4 col-md-6 col-sm-8">
                                        <div class="team-item">
                                            <div class="team-thumb">
                                                <img src="{{ asset('img/team/team_img03.jpg') }}" alt="">
                                                <a href="team-details.html" class="link-btn"><i class="fas fa-plus"></i></a>
                                            </div>
                                            <div class="team-content">
                                                <div class="line" data-background="{{ asset('img/images/line.png') }}"></div>
                                                <h4 class="title"><a href="team-details.html">Alaxzender pilot</a></h4>
                                                <span>stack expert</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> --}}
            <!-- team-area-end -->

            <!-- faq-area -->
            {{-- <section class="faq-area tg-motion-effects faq-bg" data-background="{{ asset('img/bg/faq_bg.jpg') }}">
                <div class="container">
                    <div class="row align-items-center justify-content-center">
                        <div class="col-lg-6 col-md-10">
                            <div class="faq-img-wrap">
                                <img src="{{ asset('img/images/faq_img01.png') }}" alt="">
                                <img src="{{ asset('img/images/faq_img02.png') }}" alt="">
                                <img src="{{ asset('img/images/faq_img03.png') }}" alt="">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="faq-content">
                                <div class="section-title mb-60">
                                    <span class="sub-title">Customer Quotes</span>
                                    <h2 class="title">Frequently <span>Asked</span> Questions.</h2>
                                </div>
                                <div class="faq-wrap">
                                    <div class="accordion" id="accordionExample">
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                                    hamburg Meat is animal flesh food.
                                                </button>
                                            </h2>
                                            <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <p>Meat provide well shaped fresh and the organic meat well animals is Humans have hunted schistoric times</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                                    Revolution allowed the of animals
                                                </button>
                                            </h2>
                                            <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <p>Meat provide well shaped fresh and the organic meat well animals is Humans have hunted schistoric times</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header">
                                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                                    Meat is animal flesh food.
                                                </button>
                                            </h2>
                                            <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionExample">
                                                <div class="accordion-body">
                                                    <p>Meat provide well shaped fresh and the organic meat well animals is Humans have hunted schistoric times</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="faq-shape-wrap">
                    <img src="{{ asset('img/images/faq_shape01.png') }}" alt="" class="tg-motion-effects3">
                    <img src="{{ asset('img/images/faq_shape02.png') }}" alt="" class="tg-motion-effects2">
                </div>
            </section> --}}
            <!-- faq-area-end -->

            <!-- cta-area -->
            {{-- <section class="cta-area position-relative">
                <div class="cta-bg" data-background="assets/img/bg/cta_bg.jpg"></div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="cta-content">
                                <img src="{{ asset('img/icons/cta_icon.png') }}" alt="">
                                <h2 class="title">Get a Free Quote</h2>
                                <div class="cta-bottom">
                                    <a href="shop.html" class="btn">buy now</a>
                                    <a href="tel:0123456789" class="btn call-btn"><i class="fas fa-headphones-alt"></i>make a call</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> --}}
            <!-- cta-area-end -->

            <!-- blog-post-area -->
            {{-- <section class="blog-post-area">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="section-title text-center mb-70">
                                <span class="sub-title">Latest News</span>
                                <h2 class="title">Latest News Update</h2>
                                <div class="title-shape" data-background="{{ asset('img/images/title_shape.png') }}"></div>
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-post-item">
                                <div class="blog-post-thumb">
                                    <a href="blog-details.html"><img src="{{ asset('img/blog/blog_post01.jpg') }}" alt=""></a>
                                </div>
                                <div class="blog-post-content">
                                    <div class="blog-meta">
                                        <ul class="list-wrap">
                                            <li><a href="blog.html"><i class="fas fa-user"></i>Hamolin Pilot</a></li>
                                            <li><i class="fas fa-comments"></i>03</li>
                                        </ul>
                                    </div>
                                    <h4 class="title"><a href="blog-details.html">Hamburg Meat is Animal Flesh Food</a></h4>
                                    <p>Meat provide well shapd fresh and organic meat well animals is Humans.</p>
                                    <div class="blog-post-bottom">
                                        <a href="blog-details.html" class="link-btn">Read More</a>
                                        <a href="blog-details.html" class="link-arrow"><i class="fas fa-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-post-item">
                                <div class="blog-post-thumb">
                                    <a href="blog-details.html"><img src="{{ asset('img/blog/blog_post02.jpg') }}" alt=""></a>
                                </div>
                                <div class="blog-post-content">
                                    <div class="blog-meta">
                                        <ul class="list-wrap">
                                            <li><a href="blog.html"><i class="fas fa-user"></i>Hamolin Pilot</a></li>
                                            <li><i class="fas fa-comments"></i>03</li>
                                        </ul>
                                    </div>
                                    <h4 class="title"><a href="blog-details.html">Good Source of Iron And Flesh Food</a></h4>
                                    <p>Meat provide well shapd fresh and organic meat well animals is Humans.</p>
                                    <div class="blog-post-bottom">
                                        <a href="blog-details.html" class="link-btn">Read More</a>
                                        <a href="blog-details.html" class="link-arrow"><i class="fas fa-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-post-item">
                                <div class="blog-post-thumb">
                                    <a href="blog-details.html"><img src="{{ asset('img/blog/blog_post03.jpg') }}" alt=""></a>
                                </div>
                                <div class="blog-post-content">
                                    <div class="blog-meta">
                                        <ul class="list-wrap">
                                            <li><a href="blog.html"><i class="fas fa-user"></i>Hamolin Pilot</a></li>
                                            <li><i class="fas fa-comments"></i>03</li>
                                        </ul>
                                    </div>
                                    <h4 class="title"><a href="blog-details.html">Chicken Sausage For Sale Humanely Raised</a></h4>
                                    <p>Meat provide well shapd fresh and organic meat well animals is Humans.</p>
                                    <div class="blog-post-bottom">
                                        <a href="blog-details.html" class="link-btn">Read More</a>
                                        <a href="blog-details.html" class="link-arrow"><i class="fas fa-angle-right"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section> --}}
            <!-- blog-post-area-end -->

@endsection