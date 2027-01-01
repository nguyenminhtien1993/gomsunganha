@if($news->count() > 0)
    <div class="row">
        @foreach($news as $item)
        <div class="col-lg-4 col-md-6 mb-4">
            <article class="news-item">
                <div class="news-item-image">
                    <a href="{{ route('frontend.news.show', $item->slug) }}">
                        <img src="{{ asset('backend/img/news/' . $item->image) }}" alt="{{ $item->title }}" loading="lazy">
                    </a>
                </div>
                <div class="news-item-content">
                    <div class="news-meta">
                        <span class="news-category">{{ $item->category_name }}</span>
                        <span class="news-date">
                            <i class="far fa-calendar"></i> 
                            {{ $item->published_at ? $item->published_at->format('d/m/Y') : $item->created_at->format('d/m/Y') }}
                        </span>
                    </div>
                    
                    <h3 class="news-title">
                        <a href="{{ route('frontend.news.show', $item->slug) }}">{{ Str::limit($item->title,35) }}</a>
                    </h3>
                    
                    @if($item->summary)
                    <div class="news-summary">
                        {{ Str::limit($item->summary, 40) }}
                    </div>
                    @endif
                    
                    <div class="news-footer d-flex justify-content-between align-items-center">
                        <a href="{{ route('frontend.news.show', $item->slug) }}" class="read-more">
                            Đọc tiếp <i class="fas fa-arrow-right"></i>
                        </a>
                        
                        @if($item->views > 0)
                        <span class="news-views">
                            <i class="far fa-eye"></i> {{ number_format($item->views) }} lượt xem
                        </span>
                        @endif
                    </div>
                </div>
            </article>
        </div>
        @endforeach
    </div>
@else
    <div class="text-center py-5">
        <div class="mb-4">
            <i class="fas fa-newspaper" style="font-size: 80px; color: #e0e0e0;"></i>
        </div>
        <h4 class="text-muted">Chưa có bài viết nào</h4>
        <p class="text-muted">Hiện tại chưa có bài viết nào trong danh mục này.</p>
    </div>
@endif