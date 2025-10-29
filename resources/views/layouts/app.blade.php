<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'object')</title>
    <link rel="stylesheet" href="/main.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="header-h1">
                <a href="/"><h1>crocheting</h1></a>
            </div>
		
            <nav class="header_navi">
                <ul>
                    @if (Auth::check())
                        <li><a href="/">making</a></li>  
                        <li><a href="{{ route('home') }}">mypage</a></li>
                        <li><a href="{{ route('patterns.index') }}">patterns</a></li>
                        <li>
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); if(confirm('ログアウトしますか？')) document.getElementById('logout-form').submit();">logout</a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                                @csrf
                            </form>
                        </li>
                        <li><a href="{{ route('howtomake') }}">how to make ?</a></li>
                    @else 
                        <li><a href="/">making</a></li>
                        <li><a href="{{ route('login') }}">login</a></li>
                        <li><a href="{{ route('register') }}">MenberRegistration</a></li>
                        <li><a href="{{ route('howtomake') }}">how to make ?</a></li>
                    @endif  
                </ul>
            </nav>

            <button class="menu-btn">
                <span class="line"></span>
                <span class="line"></span>
            </button>
        </div>
	</header>

    <main>

        @yield('content')

    </main>

     <footer>
        &copy; crochet
    </footer>

    <script>
		window.addEventListener('DOMContentLoaded', () => {
            document.querySelector(".menu-btn").addEventListener("click", function() {
                this.classList.toggle("active");
                document.querySelector(".header_navi").classList.toggle("active", this.classList.contains("active"));
            });
        });
    </script>
</body>
</html>