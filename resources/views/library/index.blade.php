@extends('main')
@include('sidebar')
@include('footer')
@section('contents')
<nav class="navbar navbar-default">
    <div class="container-fluid">
        <div class="navbar-header">
            <button type="button" class="navbar-toggle"></button>
            <span class="navbar-brand" id="page-title">Book List</span>
        </div>
    </div>
</nav>
<div id="area-book-list" class="area content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="header">
                        <h4 class="title" style="font-size: 2rem;">Library</h4>
                    </div>
                    <div class="content table-responsive table-full-width">
                        <table class="table table-hover book-table">
                            <thead>
                                <th style="width: 60px;">ID</th>
                                <th style="width: 100px;">Image</th>
                                <th class="col-title">Title</th>
                                <th class="col-review">Review</th>
                                <th>Author</th>
                                <th>Publisher</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($libraries as $library)
                                    <tr>
                                        <td>{{ $library->id }}</td>
                                        <td>
                                            @if($library->image_url)
                                                <img src="{{ $library->image_url }}" alt="" class="book-image-thumb">
                                            @else
                                                <div class="no-image-thumb">No Image</div>
                                            @endif
                                        </td>
                                        <td class="col-title">
                                            <a href="{{ url('/library/' . $library->id) }}" class="text-blue-600 hover:underline" style="font-weight: bold;">
                                                {{ $library->name }}
                                            </a>
                                        </td>
                                        <td class="col-review">
                                            <span class="text-rating text-xlarge">
                                                @php $rating = round($library->reviews_avg_rating ?? 0); @endphp
                                                {{ str_repeat('★', $rating) }}{{ str_repeat('☆', 5 - $rating) }}
                                            </span>
                                            @if($library->reviews_avg_rating)
                                                <small class="text-muted-small">({{ number_format($library->reviews_avg_rating, 1) }})</small>
                                            @endif
                                        </td>
                                        <td>{{ $library->author }}</td>
                                        <td>{{ $library->publisher }}</td>
                                        @if ($library->user_id === 0)
                                            <td>
                                                <a class="btn btn-info btn-fill btn-table" href="{{ url('library/borrow/'. $library->id) }}">borrow</a>
                                            </td>
                                        @elseif ($library->user_id === $user->id)
                                            <td>
                                                <form action="{{ url('library/return') }}" method="post">
                                                    @csrf
                                                    <input type="submit" class="btn btn-danger btn-fill btn-table" value="return">
                                                    <input type="hidden" name="id" value="{{ $library->id }}">
                                                </form>
                                            </td>
                                        @else
                                            <td>
                                                <button class="btn btn-success btn-fill btn-table" type="button" disabled>borrowing</button>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection