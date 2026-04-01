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
                        <table class="table table-hover" style="font-size: 1.6rem;">
                            <thead>
                                <th style="font-size: 1.8rem;">ID</th>
                                <th style="font-size: 1.8rem;">Image</th>
                                <th style="font-size: 1.8rem;">Title</th>
                                <th style="font-size: 1.8rem;">Review</th>
                                <th style="font-size: 1.8rem;">Author</th>
                                <th style="font-size: 1.8rem;">Publisher</th>
                                <th></th>
                            </thead>
                            <tbody>
                                @foreach ($libraries as $library)
                                    <tr>
                                        <td>{{ $library->id }}</td>
                                        <td>
                                            @if($library->image_url)
                                                <img src="{{ $library->image_url }}" alt="" style="width: 80px; height: auto; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                                            @else
                                                <div style="width: 80px; height: 110px; background: #eee; display: flex; align-items: center; justify-content: center; font-size: 12px; color: #999; border-radius: 4px;">No Image</div>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ url('/library/' . $library->id) }}" class="text-blue-600 hover:underline" style="font-weight: bold; font-size: 1.8rem;">
                                                {{ $library->name }}
                                            </a>
                                        </td>
                                        <td style="white-space: nowrap;">
                                            <span style="color: #f39c12; font-size: 2.0rem;">
                                                @php $rating = round($library->reviews_avg_rating ?? 0); @endphp
                                                {{ str_repeat('★', $rating) }}{{ str_repeat('☆', 5 - $rating) }}
                                            </span>
                                            @if($library->reviews_avg_rating)
                                                <small style="color: #999; font-size: 1.5rem;">({{ number_format($library->reviews_avg_rating, 1) }})</small>
                                            @endif
                                        </td>
                                        <td>{{ $library->author }}</td>
                                        <td>{{ $library->publisher }}</td>
                                        @if ($library->user_id === 0)
                                            <td>
                                                <a class="btn btn-info btn-fill" href="{{ url('library/borrow/'. $library->id) }}" style="padding: 8px 20px; font-size: 1.5rem;">borrow</a>
                                            </td>
                                        @elseif ($library->user_id === $user->id)
                                            <td>
                                                <form action="{{ url('library/return') }}" method="post">
                                                    @csrf
                                                    <input type="submit" class="btn btn-danger btn-fill" value="return" style="padding: 8px 20px; font-size: 1.2rem;">
                                                    <input type="hidden" name="id" value="{{ $library->id }}">
                                                </form>
                                            </td>
                                        @else
                                            <td>
                                                <button class="btn btn-success btn-fill" type="button" disabled style="padding: 8px 20px; font-size: 1.2rem;">borrowing</button>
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