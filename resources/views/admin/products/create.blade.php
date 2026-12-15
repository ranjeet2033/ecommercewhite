@extends('layouts.admin')

@section('title', 'Add Streetwear Drop')

@section('content')
<div class="w-100">
  <form id="main-product-form" action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @include('admin.products._form')
  </form>
</div>
@include('admin.products._scripts')
@endsection
