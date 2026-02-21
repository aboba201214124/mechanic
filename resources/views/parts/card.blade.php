<div class="card" style="width: 15rem;"  >
    <div class="card-body">
        <h5 class="card-title">{{$prod->name}} {{$prod->productbrand->name}}</h5>
        <h6 class="card-subtitle mb-2 text-muted">{{$prod->article}}</h6>
        <p class="card-text price">{{$prod->price}}р.</p>
        <a href="/show/{{$prod->id}}" class="card-link">Подробнее</a>
    </div>
</div>
