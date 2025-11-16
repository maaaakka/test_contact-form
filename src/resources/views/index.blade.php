<!-- <!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/index.css') }}" />
    </head>

    <body>
    <header class="header">
        <div class="header__inner">
        <a class="header__logo" href="/">
            FashionablyLate
        </a>
        </div>
    </header>

    <main>
    <div class="contact__content">
        <div class="contact__heading">
    <h3>Contact</h3>
</div>
</div>

<form action="/" method="post>
    <div class="form-group">
        <label for="name">お名前<sapn class="required">※</span></label>
        <input type="text" id="name" name="name" cols="8" placeholder="例：山田" required>
        <input type="text" id="name" name="name" cols="8" placeholder="例：太郎" required>
    </div>
    
    <div class="form-group">
        <label>性別<span class="required">※</span></label>
        <div class="radio-group">
            <label><input type="radio" name="gender" value="male" required>男性</label>
            <div class="radio-group">
            <label><input type="radio" name="gender" value="female" required>女性</label>
            <div class="radio-group">
            <label><input type="radio" name="gender" value="other" required>その他</label>
        </div>
    </div>

    <div class="form-group">
        <label for="email">メールアドレス<span class="required">※</span></label>
        <input type="email" id="email" name="email" required>
    </div>

    <div class="form-group">
        <label for="tel">電話番号<span class="required">※</span></label>
        <input type="tel" id="tel" name="tel" required>
    </div>

    <div class="form-group">
        <label for="address">住所<span class="required">※</span></label>
        <input type="text" id="address" name="address" placeholder="例：東京都渋谷区千駄ヶ谷1-2-3" required>
    </div>

    <div class="form-group">
        <label for="building">建物名</label>
        <input type="text" id="building" name="building" placeholder="例：千駄ヶ谷マンション101">
    </div>

    <div class="form-group">
        <label for="inquiry-type">お問い合わせの種類 <span class="required">※</span></label>
            <select id="inquiry-type" name="inquiry-type" placeholder="選択してください">
                <option value="1.商品のお届けについて">1.商品のお届けについて</option>
                <option value="2.商品の交換について">2.商品の交換について</option>
                <option value="3.商品トラブルについて">3.商品トラブルについて</option>
                <option value="4.ショップへのお問い合わせ">4.ショップへのお問い合わせ</option>
                <option value="5.その他">5.その他</option>
            </select>
    </div>

    <div class="form__group">
        <ravel for="detail">お問い合わせ内容<span class="required">※</span></label>
            <textarea name="detail" cols="40" rows="3" placeholder="お問い合わせ内容をご記載ください"></textarea>
    </div>

    <div class="form__button">
        <button class="form__button-submit" type="submit">確認画面</button>
    </div>
</form>
</main>
</body>
</html> -->


<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Contact</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/index.css') }}" />
    </head>

    <body>
    <header class="header">
        <div class="header__inner">
        <a class="header__logo" href="/">
            FashionablyLate
        </a>
        </div>
    </header>

    <main>
        <div class="contact__content">
        <div class="contact__heading">
            <h2>Contact</h2>
        </div>

        <form class="form" action="/confirm" method="post">
            @csrf
            <div class="for-m-row">
            <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お名前</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
            <div class="form__input--text">
                <input type="text" name="last_name" cols="8" placeholder="例：山田" />
                <div class="form__error">
                @error('last_name')
                {{ $message }}
                @enderror
                </div>
                <input type="text" name="first_name" cols="8" placeholder="例：太郎" />
                </div>
                <div class="form__error">
                @error('first_name')
                {{ $message }}
                @enderror
                </div>
            </div>
            </div>
            </div>
            <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">性別</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <input type="radio" name="gender"  value="male" checked/>
                <ravel for="gender">男性</ravel>
                <input type="radio" name="gender" value="female" />
                <ravel for="gender">女性</ravel>
                <input type="radio" name="gender" value="other" />
                <ravel for="gender">その他</ravel>
            </div>
                <div class="form__error">
                @error('gender')
                {{ $message }}
                @enderror
                </div>

            <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">メールアドレス</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__input--text">
                <input type="email" name="email" placeholder="例：test@example.com" />
                </div>
                <div class="form__error">
                @error('email')
                {{ $message }}
                @enderror
                </div>
            </div>
            </div>
            <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">電話番号</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__input--text">
                <input type="tel" name="tel" cols="5" placeholder="080" />
                <div class="form__error">
                @error('tel')
                {{ $message }}
                @enderror
                </div>
                <ravel for="tel">-</ravel>
                <input type="tel" name="tel" cols="5" placeholder="1234" />
                <div class="form__error">
                @error('tel')
                {{ $message }}
                @enderror
                </div>
                <ravel for="tel">-</ravel>
                <input type="tel" name="tel" cols="5" placeholder="5678" />
                </div>
                <div class="form__error">
                @error('tel')
                {{ $message }}
                @enderror
                </div>
            </div>
            </div>

            <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">住所</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
            <div class="form__input--text">
                <input type="text" name="address" placeholder="例：東京都渋谷区千駄ヶ谷1-2-3" />
                </div>
                <div class="form__error">
                @error('address')
                {{ $message }}
                @enderror
                </div>
            </div>
            </div>

            <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">建物名</span>
            </div>
            <div class="form__group-content">
            <div class="form__input--text">
                <input type="text" name="building" placeholder="例：千駄ヶ谷マンション101" />
                </div>
            </div>
            </div>

            <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お問い合わせの種類</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__input--select">
                <select name="content" placeholder="選択してください">
                    <option value="1.商品のお届けについて">1.商品のお届けについて</option>
                    <option value="2.商品の交換について">2.商品の交換について</option>
                    <option value="3.商品トラブルについて">3.商品トラブルについて</option>
                    <option value="4.ショップへのお問い合わせ">4.ショップへのお問い合わせ</option>
                    <option value="5.その他">5.その他</option>
                </select>
                <div class="form__error">
                @error('content')
                {{ $message }}
                @enderror
                </div>
                </div>
            </div>
            </div>

            <div class="form__group">
            <div class="form__group-title">
                <span class="form__label--item">お問い合わせ内容</span>
                <span class="form__label--required">※</span>
            </div>
            <div class="form__group-content">
                <div class="form__input--textarea">
                <textarea name="detail" placeholder="お問い合わせ内容をご記載ください"></textarea>
                <div class="form__error">
                @error('detail')
                {{ $message }}
                @enderror
                </div>
                </div>
            </div>
            </div>

            <div class="form__button">
            <button class="form__button-submit" type="submit">確認画面</button>
            </div>

        </form>
        </div>
    </main>
</body>

</html>
