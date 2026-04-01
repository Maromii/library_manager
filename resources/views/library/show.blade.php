<h1>{{ $library->name }}</h1>

<p>ID: {{ $library->id }}</p>

<div style="display: flex; gap: 20px; margin-bottom: 20px;">
    @if($library->image_url)
        <div style="flex-shrink: 0;">
            <img src="{{ $library->image_url }}" alt="" style="max-width: 200px; height: auto; border: 1px solid #ddd; padding: 5px;">
        </div>
    @endif
    <div>
        <ul style="list-style: none; padding: 0;">
            <li><strong>著者:</strong> {{ $library->author }}</li>
            <li><strong>出版社:</strong> {{ $library->publisher }}</li>
        </ul>
    </div>
</div>

<div class="mt-4" style="padding: 15px; background-color: #f9f9f9; border-radius: 5px;">
    <h3 style="font-size: 1.2rem; font-weight: bold;">本の説明・紹介</h3>
    <p style="margin-top: 10px; white-space: pre-wrap;">{{ $library->description }}</p>
</div>

<div style="margin-top: 20px;">
    @if ($library->user_id === 0)
        <a class="btn btn-info" href="{{ url('library/borrow/'. $library->id) }}">borrow</a>
    @elseif ($library->user_id === $user->id)
        <form action="{{ url('library/return') }}" method="post" style="display: inline;">
            @csrf
            <input type="submit" class="btn btn-danger" value="return">
            <input type="hidden" name="id" value="{{ $library->id }}">
        </form>
    @else
        <button class="btn btn-success" type="button" disabled>borrowing</button>
    @endif
</div>

<hr>

<a href="{{ url('/library/index') }}" class="text-blue-500 hover:underline">
    ← 本の一覧に戻る
</a>