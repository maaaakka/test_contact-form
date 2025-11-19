<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/login.css') }}" />
    </head>

    <body>
    <header class="header">
        <div class="header__inner">
            <a class="header__logo" href="/">
            FashionablyLate
            </a>
        </div>
        <div class="header__form--button">
                <a href="/register" button class="form__button-submit" type="submit">register</a>
        </div>
    </header>

    <main>
        <div class="login__content">
        <div class="login__heading">
            <h2>Login</h2>
        </div>

        <div class="login-box">

        <!-- <form class="form"> -->
        <form class="form" action="/login" method="post">
            @csrf
            <div class="input-group">
                <label for="email">メールアドレス</label>
                <input type="email" id="email" name="email" required>
                <div class="form__input--text">
                <input type="email" name="email" placeholder="例：test@example.com" />
                </div>
                <div class="form__error">
                @error('email')
                {{ $message }}
                @enderror
                </div>
            </div>
            <div class="input-group">
                <label for="password">パスワード</label>
                <input type="password" id="password" name="password" required>
                <div class="form__input--text">
                <input type="password" name="password" placeholder="例：coachtech1106" />
                </div>
                <div class="form__error">
                @error('password')
                {{ $message }}
                @enderror
                </div>
            </div>

            <div class="form__button">
                <button class="form__button-submit" type="submit">ログイン</button>
            </div>

            </form>
        </div>
    </main>
</body>

</html>
