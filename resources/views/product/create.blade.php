@extends('layouts.app', ['title'=>'Create Page'])

@section('main-section')
<h1>Create Page</h1>
<div class="form-floating mb-3">
  <input type="text" class="form-control" id="productnameinput" placeholder="Product name">
  <label for="productnameinput">Product name</label>
</div>
<div class="form-floating">
  <input type="password" class="form-control" id="floatingPassword" placeholder="Password">
  <label for="floatingPassword">Password</label>
</div>

@endsection
