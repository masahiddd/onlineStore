@extends('layouts.app')
@section('title', $viewData["title"])
@section('content')
<div class="row"> 
<div class="col-md-6 col-lg-4 mb-2">
<img src="{{ asset('/img/celana1.jpg') }}" class="img-fluid rounded">
</div>
<div class="col-md-6 col-lg-4 mb-2">
<img src="{{ asset('/img/celana2.jpg') }}" class="img-fluid rounded">
</div>
<div class="col-md-6 col-lg-4 mb-2">
<img src="{{ asset('/img/celana4.jpg') }}" class="img-fluid rounded">
</div>
</div>
@endsection