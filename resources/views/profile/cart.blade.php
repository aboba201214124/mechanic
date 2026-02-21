@extends('theme')
@section('content')
    <div class="container">
        <div class="row">
            <h2>Корзина</h2>
        </div>
        <table class="table">
            <thead>
            <tr>
                <th scope="col">Название</th>
                <th scope="col">Количество</th>
                <th scope="col">Цена</th>
                <th scope="col">Изображение</th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <th scope="row">Выключатель фонаря сигнала торможения</th>
                <td>15</td>
                <td>100</td>
                <td>/img/dsf</td>
            </tr>
            </tbody>
        </table>
        <a href="/application/create"><button class="btn btn-primary">Оформить заказ</button></a>
    </div>
@endsection
