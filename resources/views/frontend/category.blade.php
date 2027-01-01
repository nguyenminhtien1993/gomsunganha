@extends('frontend.layout.app')
@section('content')
{{-- Banner --}}

      <!-- breadcrumb-area -->
            <section class="breadcrumb-area tg-motion-effects breadcrumb-bg" data-background="{{ $banner_static?->image ? asset('backend/img/banners/' . $banner_static->image) : '' }}">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="breadcrumb-content">
                                <h2 class="title">{{ $category->name }}</h2>
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a href="{{ route('home.index') }}">Trang chủ</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Sản phẩm</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- breadcrumb-area-end -->
    {{-- End Banner --}}
    <!-- shop-area -->
            <section class="shop-area shop-bg" data-background="assets/img/bg/shop_bg.jpg">
                <div class="container-fluid custom-container-five">
                    <div class="shop-inner-wrap">
                        <div class="row">
                            <div class="col-xl-9 col-lg-8">
                                <div class="shop-top-wrap">
                                    <div class="row align-items-center">
                                        <div class="col-md-6">
                                            <div class="shop-showing-result">
                                                <p>
                                                    @if ($products->total() > 0)
                                                        Hiển thị {{ $products->firstItem() }}-{{ $products->lastItem() }} của {{ $products->total() }} kết quả
                                                    @else
                                                        Không tìm thấy sản phẩm nào
                                                    @endif
                                                </p>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            {{-- <div class="shop-ordering">
                                                <select name="orderby" class="orderby">
                                                    <option value="Default sorting">Sort by Top Rating</option>
                                                    <option value="Sort by popularity">Sort by popularity</option>
                                                    <option value="Sort by average rating">Sort by average rating</option>
                                                    <option value="Sort by latest">Sort by latest</option>
                                                    <option value="Sort by latest">Sort by latest</option>
                                                </select>
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                                <div class="shop-item-wrap">
                                    <div class="row">
                                        @foreach ($products as $productItem)

                                        <div class="col-xl-4 col-md-6">
                                            <div class="product-item-three inner-product-item">
                                                <div class="product-thumb-three">
                                                    <a href="{{ route('home.product', $productItem->slug) }}"><img src="{{ asset('backend/img/products/' . $productItem->image) }}" alt="" style="height:220px;object-fit:cover;"></a>
                                                    <span class="batch">New<i class="fas fa-star"></i></span>
                                                </div>
                                                <div class="product-content-three">
                                                    {{-- <a href="shop.html" class="tag">{{$productItem->category->name}}</a> --}}
                                                    <h4 class=""><a href="{{ route('home.product', $productItem->slug) }}">{{$productItem->name}}</a></h4>
                                                    @if ($productItem->sale_price>0)
                                                    <div><s>{{number_format($productItem->price)}} </s>  | {{number_format($productItem->sale_price)}}VNĐ </div>
                                                       
                                                    @else
                                                        <span >{{number_format($productItem->price)}} VNĐ</span>
                                                    @endif
                                                    {{-- <div class="product-cart-wrap">
                                                        <form action="#">
                                                            <div class="cart-plus-minus">
                                                                <input type="text" value="1">
                                                            </div>
                                                        </form>
                                                    </div> --}}
                                                </div>
                                                <div class="product-shape-two">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 303 445" preserveAspectRatio="none">
                                                        <path d="M319,3802H602c5.523,0,10,5.24,10,11.71l-10,421.58c0,6.47-4.477,11.71-10,11.71H329c-5.523,0-10-5.24-10-11.71l-10-421.58C309,3807.24,313.477,3802,319,3802Z" transform="translate(-309 -3802)" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                          
                                        @endforeach

                                        @if ($products->isEmpty())
                                            <div class="col-12">
                                                <p>Không hiển thị sản phẩm nào có giá phù hợp</p>
                                            </div>
                                        @endif
                                   
                                    </div>
                                </div>
                                <div class="pagination-wrap mt-30">
                                    {{ $products->links() }}
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-4">
                                <div class="shop-sidebar">
                                    <div class="shop-widget">
                                        <h4 class="sw-title">LỌC THEO</h4>
                                        <form class="price_filter" action="{{ route('home.category', $category->slug) }}" method="GET">
                                            <div id="slider-range"></div>
                                            <div class="price_slider_amount mt-3">
                                                <input type="hidden" id="min_price" name="min_price" value="{{ (int) $selectedMinPrice }}">
                                                <input type="hidden" id="max_price" name="max_price" value="{{ (int) $selectedMaxPrice }}">
                                                <input type="submit" class="btn btn-primary" value="Filter" style="font-size:9px">
                                                <span>Giá :</span>
                                                <input type="text" id="amount" name="price_display" readonly style="font-size:10px"/>
                                            </div>
                                            <div class="clear-btn">
                                                <a class="btn" href="{{ route('home.category', $category->slug) }}"><i class="far fa-trash-alt"> Xóa</i>    </a>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="shop-widget">
                                        <h4 class="sw-title">Category</h4>
                                        <div class="shop-cat-list">
                                            <ul class="list-wrap">
                                                @foreach ($categories as $cat)
                                                    <li>
                                                    <div class="shop-cat-item">
                                                        
                                                        <label class="form-check-label" for="cat{{$cat->id}}"><a href="{{route('home.category', $cat->slug)}}">{{$cat->name}}</a><span>{{$cat->products()->where('status',1)->count()}}</span></label>
                                                    </div>
                                                </li>
                                                @endforeach
                                                
                                               
                                            </ul>
                                        </div>
                                    </div>
                                    <div class="shop-widget">
                                        <h4 class="sw-title">Sản phẩm mới</h4>
                                        <div class="latest-products-wrap">
                                            @foreach ($new_products as $new_product)
                                                <div class="lp-item">
                                                    <div class="lp-thumb">
                                                        <a href="{{ route('home.product', $new_product->slug)}}"><img src="{{asset('backend/img/products/' . $new_product->image)}}" alt=""></a>
                                                    </div>
                                                    <div class="lp-content">
                                                        <h4 class="title"><a href="{{ route('home.product', $new_product->slug)}}">{{$new_product->name}}</a></h4>
                                                        <span class="price">${{$new_product->price}}</span>
                                                    </div>
                                                </div>
                                            @endforeach
                                            </div>
                                           
                                        </div>
                                    </div>
                                    {{-- <div class="shop-widget">
                                        <h4 class="sw-title">instagram</h4>
                                        <div class="sidebar-instagram">
                                            <ul class="list-wrap">
                                                <li>
                                                    <a href="#"><img src="assets/img/product/s_insta_img01.jpg" alt=""></a>
                                                </li>
                                                <li>
                                                    <a href="#"><img src="assets/img/product/s_insta_img02.jpg" alt=""></a>
                                                </li>
                                                <li>
                                                    <a href="#"><img src="assets/img/product/s_insta_img03.jpg" alt=""></a>
                                                </li>
                                                <li>
                                                    <a href="#"><img src="assets/img/product/s_insta_img04.jpg" alt=""></a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div> --}}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            
            
@endsection

@push('scripts')
<script>
    (function ($) {
        $(function () {
            var $slider = $("#slider-range");
            if (!$slider.length || typeof $.fn.slider !== 'function') {
                return;
            }

            var minPrice = {{ (int) floor($minAvailablePrice) }};
            var maxPrice = {{ (int) ceil($maxAvailablePrice) }};
            var selectedMin = {{ (int) floor($selectedMinPrice) }};
            var selectedMax = {{ (int) ceil($selectedMaxPrice) }};

            if (minPrice === maxPrice) {
                maxPrice = minPrice + 1;
            }

            if ($slider.hasClass("ui-slider")) {
                $slider.slider("destroy");
            }

            $slider.slider({
                range: true,
                min: minPrice,
                max: maxPrice,
                values: [selectedMin, selectedMax],
                slide: function (event, ui) {
                    $("#amount").val(ui.values[0].toLocaleString('vi-VN') + " - " + ui.values[1].toLocaleString('vi-VN') + "");
                    $("#min_price").val(ui.values[0]);
                    $("#max_price").val(ui.values[1]);
                }
            });

            $("#amount").val(
                $slider.slider("values", 0).toLocaleString('vi-VN') + " - " +
                $slider.slider("values", 1).toLocaleString('vi-VN') + ""
            );
        });
    })(jQuery);
</script>
@endpush