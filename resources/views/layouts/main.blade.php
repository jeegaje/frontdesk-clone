<!DOCTYPE html>
<html lang="en">

<head>
    @include('layouts.head')
</head>

<body>
    <div id="app">
        <div id="sidebar" class="active">
            @include('layouts.sidebar')
        </div>

        <div id="main" class="layout-navbar">
            <header>
                @include('layouts.header')
            </header>

            <div id="main-content">
                @yield('content')
            </div>

            <footer>
                @include('layouts.footer')
            </footer>
        </div>
    </div>

    @include('layouts.scripts')
</body>
</html>