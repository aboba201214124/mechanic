@extends('theme')
@section('title')
    <title>Админ-панель</title>
@endsection
@section('content')
<div class="container">
    <h2>Админ-панель</h2>
    <nav class="nav">
        <a class="nav-link" href="/adminpanel">Заказы</a>
        <a class="nav-link" href="/applications">Заявки на подбор</a>
    </nav>
</div>
    <div class="container">
        <div class="row">
            @foreach($orders as $order)
                <div class="col">
                    <h5>Номер заказа: #{{$order->id}}</h5>
                    <p>Имя заказчика: {{$order->name}}</p>
                    <p>Телефон заказчика: {{$order->phone}}</p>
                    <p>Адресс доставки: {{$order->address}}</p>
                    <p>Комментарий: {{$order->comment}}</p>
                    @if($order->status == 0)
                        <p>Статус заказа: Рассматривается</p>
                    @endif
                    @if($order->status == 1)
                        <p>Статус заказа: Принята</p>
                    @endif
                    @if($order->status == 2)
                        <p>Статус заказа: Отклонена</p>
                    @endif
                    @if($order->status == 0)
                    <form action="/order/changestatus" method="post">
                        @csrf
                        <input type="hidden" name="orderId" value="{{$order->id}}">
                        <select name="status" id="">
                            <option value="1">Принята</option>
                            <option value="2">Отклонена</option>
                        </select>
                        <button type="submit" class="btn btn-primary">Изменить</button>
                    </form>
                    @endif
                    <ul>
                        @foreach($order->products as $product)
                            <li>{{$product->name}} {{$product->price}}р. {{$product->pivot->quantity}}шт.</li>
                        @endforeach
                    </ul>
                    <p>Стоимость: {{$order->price}}р.</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
