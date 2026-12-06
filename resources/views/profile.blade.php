@extends('layouts.app')
@section('content')
<div class="container py-5">
 <div class="row justify-content-center">
 <div class="col-md-7 col-lg-6">
 <div class="p-4 p-md-5 bg-white rounded-3 border shadow-sm">
 <h4 class="fw-bold mb-3">{{ $pageTitle }}</h4>
 <hr>
 <div class="mb-3">
 <small class="text-muted d-block">Nama Lengkap</small>
     <strong>{{ $userAktif->name }}</strong>
 </div>
 <div>
    <small class="text-muted d-block">Alamat Email</small>
 <span class="text-primary fw-semibold">{{ $userAktif->email
}}</span>
 </div>
 </div> 
 </div>
 </div>
</div>
@endsection






