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
                        <h4 class="title">Library</h4>
                    </div>
                    <div class="content table-responsive table-full-width">
                        <table class="table table-hover">
                            <thead>
                                <th>ID</th>
                                <th>Image</th>
                                <th>Title</th>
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
                                                <img src="{{ $library->image_url }}" alt="" style="width: 50px; height: auto; border-radius: 2px;">
                                            @else
                                                <div style="width: 50px; height: 70px; background: #eee; display: flex; align-items: center; justify-content: center; font-size: 10px; color: #999;">No Image</div>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ url('/library/' . $library->id) }}" class="text-blue-600 hover:underline">
                                                {{ $library->name }}
                                            </a>
                                        </td>
                                        <td>{{ $library->author }}</td>
                                        <td>{{ $library->publisher }}</td>
                                        @if ($library->user_id === 0)
                                            <td>
                                                <a class="btn btn-info" href="{{ url('library/borrow/'. $library->id) }}">borrow</a>
                                            </td>
                                        @elseif ($library->user_id === $user->id)
                                            <td>
                                                <form action="{{ url('library/return') }}" method="post">
                                                    @csrf
                                                    <input type="submit" class="btn btn-danger" value="return">
                                                    <input type="hidden" name="id" value="{{ $library->id }}">
                                                </form>
                                            </td>
                                        @else
                                            <td>
                                                <button class="btn btn-success" type="button" disabled>borrowing</button>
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