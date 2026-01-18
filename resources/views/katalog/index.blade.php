@extends('layouts.app')

@section('content')
<h1 class="text-center">Katalog</h1>

<ul class="nav nav-pills justify-content-center mb-4">
@foreach($categories as $i=>$cat)
<li class="nav-item">
<button class="nav-link {{ $i==0?'active':'' }}"
data-bs-toggle="pill"
data-bs-target="#{{ $cat->slug }}">
{{ $cat->name }}
</button>
</li>
@endforeach
</ul>

<div class="tab-content">
@foreach($categories as $i=>$cat)
<div class="tab-pane fade {{ $i==0?'show active':'' }}" id="{{ $cat->slug }}">
<div class="row g-4">
@foreach($cat->products as $p)
<div class="col-md-4 col-sm-6">
<div class="card product-card h-100">
<img src="{{ asset('images/'.$p->image) }}">
<div class="card-body text-center">
<h5>{{ $p->name }}</h5>
<p>{{ $p->description }}</p>
</div>
</div>
</div>
@endforeach
</div>
</div>
@endforeach
</div>
@endsection