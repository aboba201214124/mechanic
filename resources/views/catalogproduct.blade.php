@extends('theme')
@section('title')
    <title>{{$products[0]->part->name}}</title>

@endsection
@section('content')

    <h2>{{$products[0]->part->name}}</h2>
    <div class="container">
        <div class="row">
            <div>
                Сортировать по:
                <select name="sort" id="sort">
                    <option value="default">Без сортировки</option>
                    <option value="1">Убыванию цены</option>
                    <option value="2">Возрастанию цены</option>
                </select>
            </div>
        </div>
        <div class="row" >
            <div class="col-3">
                <h4>Производители</h4>
                <div class="checkboxes" id="checkboxes">
                    @foreach($products->unique('productbrand_id') as $p)
                        <div class="mb-3 form-check" >
                            <input type="checkbox" class="form-check-input" name="brand" value="{{$p->productbrand->id}}">
                            <label class="form-check-label">{{$p->productbrand->name}}</label>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-9 g-3">
                <div class="row " id="products-container">
                    @foreach($products as $prod)
                        <div class="col-3 " data-price="{{$prod->price}}" data-id="{{$prod->id}}" data-brand="{{$prod->productbrand_id}}">
                            @include('parts.card', ['prod' => $prod])
                        </div>
                    @endforeach
                </div>
            </div>

        </div>
    </div>
@endsection
@section('js')
    <script src="{{ asset('/js/sort.js') }}"></script>
    <script src="{{ asset('/js/filter.js') }}"></script>
@endsection
