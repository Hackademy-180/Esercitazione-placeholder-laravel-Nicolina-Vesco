<div class="card">
  <div class="card-body">
    <h5 class="card-title">Post</h5>
    <h6 class="card-subtitle mb-2 text-body-secondary">{{$post["title"]}}</h6>
    <p class="card-text">{{$post["body"]}}</p>
    <a href="{{route("detail_card", ["id"=>$post["id"]])}}" class="card-link">Dettaglio</a>
  </div>
</div>