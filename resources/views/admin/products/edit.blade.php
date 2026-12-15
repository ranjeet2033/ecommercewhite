@extends('layouts.admin')

@section('title', 'Edit Drop — ' . $product->name)

@section('content')
<div class="w-100">
  <form id="main-product-form" action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.products._form')
  </form>

  <!-- Separate non-nested helper form for Q&A Approve / Reply / Delete -->
  <form id="qa-helper-form" method="POST" style="display: none;">
    @csrf
    <input type="hidden" name="_method" id="qa-helper-method" value="POST">
    <input type="hidden" name="answer_text" id="qa-helper-answer">
  </form>
</div>
@include('admin.products._scripts')
@endsection
