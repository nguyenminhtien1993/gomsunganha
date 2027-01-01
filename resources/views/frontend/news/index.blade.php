@extends('frontend.layout.app')

@section('content')
<!-- breadcrumb-area -->
<section class="breadcrumb-area breadcrumb-bg" style="background-image: url('{{ $banner_static?->image ? asset('backend/img/banners/' . $banner_static->image) : '' }}')">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb-content">
                    <h2>Tin Tức</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home.index') }}">Trang chủ</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Tin tức</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb-area-end -->

<!-- news-area -->
<section class="shop-area pt-10 pb-120">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="section-title text-center mb-50">
                    <h2>Tất cả bài viết</h2>
                </div>
                
                <!-- News Filter Tabs -->
                <div class="news-filter-tabs mb-50">
                    <ul class="nav nav-tabs justify-content-center" id="newsTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ empty($category) ? 'active' : '' }}" 
                                    id="all-tab" 
                                    type="button" 
                                    role="tab" 
                                    data-category=""
                                    aria-selected="{{ empty($category) ? 'true' : 'false' }}">
                                Tất cả ({{ $categoryCounts['all'] }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $category === 'events' ? 'active' : '' }}" 
                                    id="events-tab" 
                                    type="button" 
                                    role="tab" 
                                    data-category="events"
                                    aria-selected="{{ $category === 'events' ? 'true' : 'false' }}">
                                Sự kiện/Giải thưởng ({{ $categoryCounts['events'] }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $category === 'promotions' ? 'active' : '' }}" 
                                    id="promotions-tab" 
                                    type="button" 
                                    role="tab" 
                                    data-category="promotions"
                                    aria-selected="{{ $category === 'promotions' ? 'true' : 'false' }}">
                                Khuyến mãi ({{ $categoryCounts['promotions'] }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $category === 'community' ? 'active' : '' }}" 
                                    id="community-tab" 
                                    type="button" 
                                    role="tab" 
                                    data-category="community"
                                    aria-selected="{{ $category === 'community' ? 'true' : 'false' }}">
                                Cộng đồng ({{ $categoryCounts['community'] }})
                            </button>
                        </li>
                    </ul>
                </div>

                <!-- News List -->
                <div class="tab-content" id="newsTabContent">
                    <div class="tab-pane fade show active" id="news-content" role="tabpanel">
                        <div id="news-container">
                            @include('frontend.news._news_list', ['news' => $news])
                        </div>
                        
                        <!-- Pagination -->
                        <div id="pagination-container" class="d-flex justify-content-center mt-50">
                            {{ $news->appends(request()->query())->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- news-area-end -->
@endsection

@push('css')
<style>
.news-filter-tabs .nav-tabs {
    border: none;
    gap: 10px;
}

.news-filter-tabs .nav-link {
    border: 2px solid #e5e5e5;
    border-radius: 25px;
    padding: 10px 25px;
    color: #666;
    font-weight: 600;
    background: white;
    transition: all 0.3s ease;
}

.news-filter-tabs .nav-link:hover,
.news-filter-tabs .nav-link.active {
    background: #007bff;
    border-color: #007bff;
    color: white;
}

.news-item {
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    margin-bottom: 30px;
}

.news-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
}

.news-item-image {
    /* height: 200px; */
    overflow: hidden;
}

.news-item-image img {
    width: 100%;
    height: 300px;
    /* object-fit: cover; */
    transition: transform 0.3s ease;
}

.news-item:hover .news-item-image img {
    transform: scale(1.05);
}

.news-item-content {
    padding: 25px;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    font-size: 14px;
    color: #666;
}

.news-category {
    background: #007bff;
    color: white;
    padding: 3px 10px;
    border-radius: 15px;
    font-size: 12px;
}

.news-title {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 15px;
    line-height: 1.4;
}

.news-title a {
    color: #333;
    text-decoration: none;
    transition: color 0.3s ease;
}

.news-title a:hover {
    color: #007bff;
}

.news-summary {
    color: #666;
    line-height: 1.6;
    margin-bottom: 20px;
}

.read-more {
    color: #007bff;
    font-weight: 600;
    text-decoration: none;
    font-size: 14px;
    transition: color 0.3s ease;
}

.read-more:hover {
    color: #0056b3;
}

.loading {
    text-align: center;
    padding: 50px 0;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    const baseUrl = '{{ route("frontend.news.index") }}';

    function setActiveTab(category) {
        const selectedCategory = category || '';

        $('.news-filter-tabs .nav-link').removeClass('active').attr('aria-selected', 'false');

        const $activeTab = $('.news-filter-tabs .nav-link').filter(function() {
            return ($(this).data('category') || '') === selectedCategory;
        }).first();

        if ($activeTab.length) {
            $activeTab.addClass('active').attr('aria-selected', 'true');
        }
    }

    function renderLoading() {
        $('#news-container').html('<div class="loading"><i class="fas fa-spinner fa-spin"></i> Đang tải...</div>');
        $('#pagination-container').hide();
    }

    function fetchNews(url, pushState = false) {
        const requestUrl = new URL(url, window.location.origin);
        const category = requestUrl.searchParams.get('category') || '';

        renderLoading();
        setActiveTab(category);

        $.ajax({
            url: requestUrl.pathname + requestUrl.search,
            type: 'GET',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            success: function(response) {
                if (response && response.html !== undefined) {
                    $('#news-container').html(response.html);
                    $('#pagination-container').html(response.pagination || '').show();
                } else {
                    $('#news-container').html('<div class="alert alert-warning">Không thể tải dữ liệu.</div>');
                    $('#pagination-container').hide();
                }

                if (pushState) {
                    window.history.pushState({ url: requestUrl.pathname + requestUrl.search }, '', requestUrl.pathname + requestUrl.search);
                }
            },
            error: function() {
                $('#news-container').html('<div class="alert alert-danger">Có lỗi xảy ra. Vui lòng thử lại.</div>');
                $('#pagination-container').hide();
            }
        });
    }

    $('.news-filter-tabs .nav-link').on('click', function() {
        const category = $(this).data('category') || '';
        const url = new URL(baseUrl, window.location.origin);

        if (category) {
            url.searchParams.set('category', category);
        }

        fetchNews(url.toString(), true);
    });

    $(document).on('click', '#pagination-container a', function(e) {
        e.preventDefault();

        const href = $(this).attr('href');
        if (href) {
            fetchNews(href, true);
        }
    });

    window.addEventListener('popstate', function() {
        fetchNews(window.location.href, false);
    });
});
</script>
@endpush