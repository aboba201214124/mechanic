<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    @yield('title', '')
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container-fluid">
        <ul class="navbar-nav">
            <li class="nav-item"><a class="nav-link" href="/">Главная</a></li>
            <li class="nav-item"><a class="nav-link" href="/catalog">Каталог</a></li>
{{--            <li class="nav-item"><a class="nav-link" href="{{request()->headers->get('referer')}}">Назад</a></li>--}}
        </ul>
        <form class="d-flex" action="/search" method="get">
            <input class="form-control me-2" type="search" placeholder="Введите артикул запчасти" name="article">
            <button class="btn btn-outline-success" type="submit">Искать</button>
        </form>
        <div>
            @guest
            <a href="/login"><button class="btn btn-dark">Войти</button></a>
            @endguest
            @auth
                    <a href="/logout"><button class="btn btn-dark">Выйти</button></a>
                    <a href="/cart"><button class="btn btn-dark">Корзина ({{\App\Services\CartServices::count()['count']}})</button></a>
                    <a href="/profile"><button class="btn btn-dark">Профиль</button></a>
                @endauth
        </div>
    </div>
</nav>
<div class="container">
    @yield('content', '')
</div>

@yield('footer', '')
@yield('js', '')
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>
