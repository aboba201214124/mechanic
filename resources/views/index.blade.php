@extends('theme')
@section('title')
<title>Главная</title>
@endsection
@section('content')
    <h2>Категории запчастей</h2>
    <div class="container">
        <div class="row">
            @foreach($parts as $part)
                <div class="col">
                    <a href="/catalog/{{$part->id}}"><button class="btn btn-primary">{{$part->name}}</button></a>
                </div>
            @endforeach
        </div>
    </div>
    <form action="/application/create" method="post">
        @csrf
        <h2>Подбор запчастей экспертом</h2>
        <p>Менеджер свяжется с Вами через 15 минут</p>
        <div class="mb-3">
            <label for="" class="form-label">
                Автомобиль
            </label>
            <select name="brand" id="" class="form-select">
                <option value="">Марка</option>
                @foreach($brands as $brand)
                <option value="{{$brand->id}}">{{$brand->name}}</option>
                    @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Год выпуска</label>
            <input type="number" placeholder="Год выпуска" class="form-control" name="year">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Ваше имя</label>
            <input type="text" placeholder="Иван" class="form-control" name="name">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Ваш телефон</label>
            <input type="tel" placeholder="+7 (___)___-__-__" class="form-control" name="phone">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">VIN-номер</label>
            <input type="text" placeholder="JT153JSG000151888" class="form-control" name="vin">
        </div>
        <div class="mb-3">
            <label for="" class="form-label">Какие запчасти ищете</label>
            <textarea name="comment" id="" rows="3" class="form-control"></textarea>
        </div>
        <button type="submit" class="btn btn-success">Отправить</button>
    </form>


@endsection

