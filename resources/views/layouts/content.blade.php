<main class="app-main">
    <div class="app-content-header">
        <div class="container-fluid">
            <h3>@yield('title')</h3>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @foreach ($errors->all() as $error)
                <div class="alert alert-danger">{{ $error }}</div>
            @endforeach

            @yield('content')
        </div>
    </div>
</main>