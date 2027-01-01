@extends('frontend.layout.app')

@section('content')
<!-- breadcrumb-area -->
<section class="breadcrumb-area breadcrumb-bg" style="background-image: url('{{ asset('img/bg/breadcrumb_bg.jpg') }}');">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="breadcrumb-content">
                    <h2>{{ $newsItem->title }}</h2>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('home.index') }}">Trang chủ</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('frontend.news.index') }}">Tin tức</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($newsItem->title, 50) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- breadcrumb-area-end -->

<!-- news-detail-area -->
<section class="news-detail-area pt-120 pb-80">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <!-- News Detail Content -->
                <article class="news-detail-content">
                    <div class="news-detail-meta mb-4">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <div class="meta-info">
                                <span class="news-category me-3">{{ $newsItem->category_name }}</span>
                                <span class="news-date me-3">
                                    <i class="far fa-calendar"></i> 
                                    {{ $newsItem->published_at ? $newsItem->published_at->format('d/m/Y') : $newsItem->created_at->format('d/m/Y') }}
                                </span>
                                <span class="news-author me-3">
                                    <i class="far fa-user"></i> {{ $newsItem->author->name }}
                                </span>
                            </div>
                            <div class="meta-stats">
                                <span class="news-views">
                                    <i class="far fa-eye"></i> {{ number_format($newsItem->views) }} lượt xem
                                </span>
                            </div>
                        </div>
                    </div>

                    <h1 class="news-detail-title mb-4">{{ $newsItem->title }}</h1>

                    @if($newsItem->summary)
                    <div class="news-detail-summary mb-4">
                        <strong>{{ $newsItem->summary }}</strong>
                    </div>
                    @endif

                    @if($newsItem->image)
                    <div class="news-detail-image mb-4" style="text-align: center; ">
                        <img src="{{ $newsItem->image_url }}" alt="{{ $newsItem->title }}" class="img-fluid rounded" style="height: 300px; object-fit: cover;">
                    </div>
                    @endif

                    <div class="news-detail-body">
                        {!! nl2br(e($newsItem->content)) !!}
                    </div>

                    {{-- <!-- Social Share -->
                    <div class="news-share mt-5 pt-4 border-top">
                        <h6>Chia sẻ bài viết:</h6>
                        <div class="share-buttons mt-3">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('news.show', $newsItem->slug)) }}" 
                               target="_blank" 
                               class="btn btn-primary btn-sm me-2">
                                <i class="fab fa-facebook-f"></i> Facebook
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(route('news.show', $newsItem->slug)) }}&text={{ urlencode($newsItem->title) }}" 
                               target="_blank" 
                               class="btn btn-info btn-sm me-2">
                                <i class="fab fa-twitter"></i> Twitter
                            </a>
                            <a href="mailto:?subject={{ urlencode($newsItem->title) }}&body={{ urlencode(route('news.show', $newsItem->slug)) }}" 
                               class="btn btn-secondary btn-sm">
                                <i class="far fa-envelope"></i> Email
                            </a>
                        </div>
                    </div> --}}
                </article>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-4">
                <div class="sidebar">
                    <!-- Related News -->
                    @if($relatedNews->count() > 0)
                    <div class="widget mb-50">
                        <h4 class="widget-title">Bài viết liên quan</h4>
                        <div class="related-news">
                            @foreach($relatedNews as $related)
                            <div class="related-news-item d-flex mb-4">
                                <div class="related-news-image me-3">
                                    <a href="{{ route('news.show', $related->slug) }}">
                                        <img src="{{ asset('backend/img/news/' . $related->image) }}" alt="{{ $related->title }}" class="img-fluid rounded" style="width: 80px; height: 60px; object-fit: cover;">
                                    </a>
                                </div>
                                <div class="related-news-content">
                                    <h6 class="related-news-title mb-1">
                                        <a href="{{ route('news.show', $related->slug) }}" class="text-decoration-none">
                                            {{ Str::limit($related->title, 80) }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="far fa-calendar"></i> 
                                        {{ $related->published_at ? $related->published_at->format('d/m/Y') : $related->created_at->format('d/m/Y') }}
                                    </small>
                                </div>
                            </div>
                            @endforeach
                        </div>
                        
                        <div class="text-center mt-4">
                            <a href="{{ route('news.index', ['category' => $newsItem->category]) }}" class="btn btn-outline-primary btn-sm">
                                Xem tất cả {{ $newsItem->category_name }}
                            </a>
                        </div>
                    </div>
                    @endif

                    <!-- Back to News -->
                    <div class="widget">
                        <div class="text-center">
                            <a href="{{ route('frontend.news.index') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Quay lại danh sách tin tức
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- news-detail-area-end -->
@endsection

@push('css')
<style>
.news-detail-meta {
    background: #f8f9fa;
    padding: 15px 20px;
    border-radius: 8px;
}

.news-category {
    background: #007bff;
    color: white;
    padding: 4px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
}

.news-detail-title {
    font-size: 2rem;
    font-weight: bold;
    line-height: 1.3;
    color: #333;
}

.news-detail-summary {
    background: #e3f2fd;
    padding: 20px;
    border-left: 4px solid #007bff;
    border-radius: 5px;
    font-size: 1.1rem;
    line-height: 1.6;
    color: #333;
}

.news-detail-body {
    font-size: 1rem;
    line-height: 1.8;
    color: #444;
}

.news-detail-body p {
    margin-bottom: 1.5rem;
}

.news-share {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
}

.share-buttons .btn {
    min-width: 100px;
}

.widget {
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

.widget-title {
    font-size: 1.3rem;
    font-weight: bold;
    margin-bottom: 25px;
    color: #333;
    position: relative;
    padding-bottom: 10px;
}

.widget-title:after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 3px;
    background: #007bff;
}

.related-news-title a {
    color: #333;
    font-weight: 600;
    font-size: 14px;
    line-height: 1.4;
}

.related-news-title a:hover {
    color: #007bff;
}

.meta-info span {
    font-size: 14px;
    color: #666;
}

.meta-stats {
    font-size: 14px;
    color: #666;
}

@media (max-width: 768px) {
    .news-detail-title {
        font-size: 1.6rem;
    }
    
    .news-detail-meta .d-flex {
        flex-direction: column;
        gap: 10px;
    }
    
    .share-buttons .btn {
        min-width: auto;
        margin-bottom: 10px;
    }
}
</style>
@endpush