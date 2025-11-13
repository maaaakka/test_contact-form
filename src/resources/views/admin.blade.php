<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Admin</title>
    <link rel="stylesheet" href="{{ asset('css/sanitize.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}" />
    </head>

    <body>
    <header class="header">
        <div class="header__inner">
        <a class="header__logo" href="/">
            FashionablyLate
        </a>
        </div>
        <div class="form__button">
                <button class="form__button-submit" type="submit">Logout</button>
        </div>
    </header>

    <main>
        <div class="confirm__content">
        <div class="confirm__heading">
            <h2>Admin</h2>
        </div>
        <form action="/search" method="get">
            <label for="name">名前やメールアドレスを入力してください</label>
            <input type="text" name="name" id="name" />
            <label for="gender">性別</label>
            <select id="gender" name="gender">
                <option value="male">男性</option>
                <option value="female">女性</option>
                <option value="other">その他</option>
            </select>
            <select name="select" placeholder="お問い合わせの種類">
                    <option value="1.商品のお届けについて">1.商品のお届けについて</option>
                    <option value="2.商品の交換について">2.商品の交換について</option>
                    <option value="3.商品トラブルについて">3.商品トラブルについて</option>
                    <option value="4.ショップへのお問い合わせ">4.ショップへのお問い合わせ</option>
                    <option value="5.その他">5.その他</option>
            </select>
            <input type="date" />
            <div class="form__button">
            <button class="form__button-submit" type="submit">検索</button>
            <input type="reset" value="リセット" />
        </form>

        <form class="form">
            <div class="confirm-table">
            <table class="confirm-table__inner">
                <tr class="confirm-table__row">
                <th class="confirm-table__header">お名前</th>
                <td class="confirm-table__text">
                    <input type="text" name="name" value="{{ $contact ['name'] }}" readonly />
                </td>
                </tr>

                <tr class="confirm-table__row">
                <th class="confirm-table__header">性別</th>
                <td class="confirm-table__text">
                    <input type="select" name="gender" value="{{ $contact ['gender'] }}" readonly />
                </td>
                </tr>

                <tr class="confirm-table__row">
                <th class="confirm-table__header">メールアドレス</th>
                <td class="confirm-table__text">
                    <input type="email" name="email" value="{{ $contact ['email'] }}" readonly />
                </td>
                </tr>

                <tr class="confirm-table__row">
                <th class="confirm-table__header">お問い合わせの種類</th>
                <td class="confirm-table__text">
                    <input type="select" name="content" value="{{ $contact ['content'] }}" readonly />
                </td>
                </tr>

                <tr class="confirm-table__row">
                <th class="confirm-table__header">詳細</th>
                <td class="confirm-table__text">
                    <input type="text" name="detail" value="{{ $contact ['detail'] }}" readonly />
                </td>
                </tr>
            </table>
            </div>

            <div class="form__button">
            <button class="form__button-submit" type="submit">送信</button>
            <button class="form__button-submit" type="button">修正</button>
            </div>

        </form>
        </div>
    </main>
</body>

</html>
