@extends('main')
@include('sidebar')
@include('footer')
@section('contents')
<nav class="navbar navbar-default">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle"></button>
            <span class="navbar-brand" id="page-title">Book Details</span>
        </div>
    </div>
</nav>
<div id="area-book-details" class="area content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="content">
                        <div class="book-detail-container">
                            @if($library->image_url)
                                <div style="flex-shrink: 0;">
                                    <img src="{{ $library->image_url }}" alt="" class="book-detail-image">
                                </div>
                            @endif
                            <div style="flex: 1; min-width: 300px;">
                                <h3 class="text-huge" style="margin-top: 30px; margin-bottom: 0;">{{ $library->name }}</h3>
                                <div style="margin-top: 0; margin-bottom: 5px;">
                                    <span class="text-rating text-large">
                                        @php $avgRating = round($library->reviews_avg_rating ?? 0); @endphp
                                        {{ str_repeat('★', $avgRating) }}{{ str_repeat('☆', 5 - $avgRating) }}
                                    </span>
                                    @if($library->reviews_avg_rating)
                                        <span style="color: #888; margin-left: 10px; font-size: 1.3rem;">({{ number_format($library->reviews_avg_rating, 1) }})</span>
                                    @endif
                                </div>
                                <p class="text-muted" style="margin-bottom: 20px; font-size: 1.2rem;">ID: {{ $library->id }}</p>

                                <ul class="book-info-list">
                                    <li><strong>著者:</strong> {{ $library->author }}</li>
                                    <li><strong>出版社:</strong> {{ $library->publisher }}</li>
                                </ul>
                                <div style="margin-top: 25px;">
                                    @if ($library->user_id === 0)
                                        <a class="btn btn-info btn-fill btn-standard" href="{{ url('library/borrow/'. $library->id) }}">borrow</a>
                                    @elseif ($library->user_id === $user->id)
                                        <form action="{{ url('library/return') }}" method="post" style="display: inline;">
                                            @csrf
                                            <input type="submit" class="btn btn-danger btn-fill btn-standard" value="return">
                                            <input type="hidden" name="id" value="{{ $library->id }}">
                                        </form>
                                    @else
                                        <button class="btn btn-success btn-fill btn-standard" type="button" disabled>borrowing</button>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="footer description-box">
                            <h5 class="description-title">本の説明・紹介</h5>
                            <p class="description-content">{{ $library->description }}</p>
                        </div>

                        <hr>

                        <!-- レビュー一覧 -->
                        <div class="reviews-section">
                            <h5 style="font-weight: bold; margin-bottom: 20px;"><i class="ti-comment-alt"></i> カスタマーレビュー</h5>
                            
                            @forelse($library->reviews as $review)
                                <div class="review-item">
                                    <div style="display: flex; justify-content: space-between;">
                                        <strong style="color: #555;">{{ $review->user->name }}</strong>
                                        <span class="text-rating" style="font-size: 1.1rem;">
                                            {{ str_repeat('★', $review->rating) }}{{ str_repeat('☆', 5 - $review->rating) }}
                                        </span>
                                    </div>
                                    <p style="margin-top: 5px; color: #666;">{{ $review->comment }}</p>
                                    <small style="color: #999;">{{ $review->created_at->format('Y/m/d H:i') }}</small>
                                </div>
                            @empty
                                <p style="color: #999; font-style: italic;">まだレビューはありません。</p>
                            @endforelse
                        </div>

                        <!-- レビュー投稿フォーム -->
                        <div class="review-form review-form-container">
                            <h5 style="font-weight: bold; margin-bottom: 15px;">この本を評価する</h5>
                            <form action="{{ url('/library/' . $library->id . '/review') }}" method="POST">
                                @csrf
                                <div class="form-group">
                                    <label>評価 (1〜5)</label>
                                    <div style="display: flex; gap: 15px; margin-bottom: 10px;">
                                        @foreach(range(5, 1) as $i)
                                            <label style="cursor: pointer; font-weight: normal;">
                                                <input type="radio" name="rating" value="{{ $i }}" {{ $i == 5 ? 'checked' : '' }}>
                                                {{ $i }} <span style="color: #f39c12;">★</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="comment">コメント</label>
                                    <textarea name="comment" id="comment" class="form-control border-input" rows="3" placeholder="感想を入力してください"></textarea>
                                </div>
                                <button type="submit" class="btn btn-info btn-fill">レビューを送信</button>
                            </form>
                        </div>

                        <hr>
                        <a href="{{ url('/library/index') }}" class="btn btn-default">
                            <i class="ti-angle-left"></i> 本の一覧に戻る
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection