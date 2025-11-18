<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Logout</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />

    <link rel="stylesheet" href="{{ asset('css/logout.css') }}" />

    @yield('css')
</head>

<body>
    <header class="header">
    <div class="header__inner">
        <div class="header-utilities">
        <a class="header__logo" href="/">
            FashionablyLate
        </a>
        <nav>
            <ul class="header-nav">
                @if (Auth::check())
            <li class="header-nav__item">
                <form class="form" action="/logout" method="post">
                    @csrf
                <button class="header-nav__button">ログアウト</button>
                </form>
            </li>
            @endif
            </ul>
        </nav>
        </div>
    </div>
    </header>

    <main>
    @yield('content')
    </main>
</body>

</html>
    <!-- @extends('layouts.app')

    @section('css')
    <link rel="stylesheet" href="{{ asset('css/logout.css') }}" />
    @endsection -->

    <!-- </head>
    <body>
    <header class="header">
        <div class="header__inner">
        <a class="header__logo" href="/">
            FashionablyLate
        </a>
        </div>

        <nav>
            <ul class="header-nav">
            <li class="header-nav__item">
                <a class="header-nav__link" href="/login">Login</a>
            </li>
            <li class="header-nav__item">
            <form>
                <button class="header-nav__button">ログアウト</button>
            </form>
            </li>
            </ul>
        </nav>

     <div class="form__button">
                <button class="form__button-submit" type="submit">Login</button>
        </div> -->
    <!-- </header> -->

    <!-- <main> -->
    <!-- @section('content') -->

    <!-- <form class="form" action="/logout" method="post">
        @csrf
    <div class="logout__content">
        <div class="logout__heading">
        <h2>ログアウトしました</h2>
        </div>
    </div>
</form> -->

    <!-- @endsection -->
    <!-- </main>
</body>

</html> -->
