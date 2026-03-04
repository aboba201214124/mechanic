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
            @foreach($applications as $application)
                <div class="col">
                    <h5>Номер заказа: #{{$application->id}}</h5>
                    <p>Имя заказчика: {{$application->name}}</p>
                    <p>Телефон заказчика: {{$application->phone}}</p>
                    <p>Комментарий: {{$application->comment}}</p>
                    <p>Vin-номер: {{$application->vin}}</p>
                    <p>Марка: {{$application->brand->name}}</p>
                    <p>Год авто: {{$application->year}}</p>
                </div>
            @endforeach
        </div>
    </div>
@endsection
