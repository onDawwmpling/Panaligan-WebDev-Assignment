<nav class="navbar m-3 rounded-4 navbar-expand-lg navbar-dark glass-navbar fixed-top shadow-lg">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('blog.list') }}">
            <img src="{{ asset('image/frog.png') }}" alt="" width="30" height="24" class="rounded-3 d-inline-block align-text-top">
            Memeable Thoughts
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blog.users') ? 'active nav-link-current bi-people-fill' : 'bi-people' }}" href="{{ route('blog.users') }}"> Authors</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blog.list') ? 'active nav-link-current bi-book-fill' : 'bi-book' }}" href="{{ route('blog.list') }}"> Thoughts</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('blog.create') ? 'active nav-link-current bi-cloud-plus-fill' : 'bi-cloud-plus' }}" href="{{ route('blog.create') }}"> New Thought</a>
                </li>
            </ul>
        </div>
    </div>
</nav>