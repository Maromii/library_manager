@section('sidebar')
<div class="sidebar" data-background-color="white" data-active-color="danger">
    <div class="sidebar-wrapper">
        <div class="logo">
            <a href="{{ url('library/index') }}" class="simple-text">
                XX  Library
            </a>
        </div>


        <ul class="nav">
            <!-- 本の一覧 -->
            <li class="{{ Request::is('library/index') ? 'active' : '' }}">
                <a href="{{ url('/library/index') }}">
                    <i class="ti-view-list-alt"></i>
                    <p>Book List</p>
                </a>
            </li>

            <!-- 詳細ページを表示している時だけ「Book Details」を表示する -->
            @if(isset($library) && isset($library->id) && Request::is('library/' . $library->id))
                <li class="active">
                    <a href="{{ url('/library/' . $library->id) }}">
                        <i class="ti-book"></i>
                        <p>Book Details</p>
                    </a>
                </li>
            @endif

            <!-- 貸出履歴 -->
            <li class="{{ Request::is('library/history') ? 'active' : '' }}">
                <a href="{{ url('/library/history') }}">
                    <i class="ti-time"></i>
                    <p>Borrow History</p>
                </a>
            </li>
        </ul>
        <ul class="nav">
            <li class="text-center">
                <p>{{ Auth::user()->name }}さんがログイン中</p>
            </li>
        </ul>
        <form class="text-center" action="{{ url('logout') }}" method="post">
            @csrf
            <button class="btn btn-default btn-sm" type="submit">
                <span class="glyphicon glyphicon-log-out"></span> Log out
            </button>
        </form>
    </div>
</div>
@endsection