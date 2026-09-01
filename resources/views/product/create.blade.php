@extends('layouts.app', ['title'=>'Create Page'])

@section('main-section')
<h1>Create Page</h1>

<form action="{{ route('product.store') }}" method="POST">
@csrf
<div class="form-floating mb-3">
    <input
        type="text"
        class="form-control"
        id="productnameinput"
        placeholder="Product name"
        name="product_name"
        value="{{old("product_name")}}"
    >
    <label for="productnameinput">Product name</label>
    @error('product_name')
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror

</div>
<div class="form-floating mb-3">
    <input
        type="text"
        class="form-control"
        id="floatingDescription"
        placeholder="Description"
        name="product_description"
        value="{{old("product_description")}}"
    >
    <label for="floatingDescription">Description</label>
    @error('product_description')
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror

</div>
<div class="form-floating mb-3">
    <input
        type="text"
        class="form-control"
        id="floatingSlug"
        placeholder="Slug"
        name="slug"
        value="{{old("slug")}}"
    >
    <label for="floatingSlug">Slug</label>
    @error('slug')
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror

</div>
<select class="form-select mb-3" name="is_active" aria-label="Default select example">
  <option selected disabled>Select Status</option>
  <option value="1" {{old("is_active") == "1" ? 'selected' : ''}}>Active</option>
  <option value="0" {{old("is_active") == "0" ? 'selected' : ''}}>Inactive</option>
</select>
    @error('is_active')
        <div class="text-danger">
            {{ $message }}
        </div>
    @enderror

  <br>

  <button type="submit" class="btn btn-primary">Create</button>
</form>

@endsection
