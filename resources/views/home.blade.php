@extends('layouts.app', ['title'=>'Testing'])

@section('main-section')

<section class="header">
    <div class="bg-primary text-white p-4 rounded-top">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">

            {{-- Page title --}}
            <h1 class="h3 mb-0">Notes</h1>

            {{-- Actions --}}
            <div class="d-flex flex-column flex-sm-row gap-2">

                {{-- Search --}}
                <form action="" method="GET">
                    <div class="input-group">
                        <input
                            type="search"
                            name="search"
                            id="search-note"
                            class="form-control"
                            placeholder="Search notes"
                        >

                        <button type="submit" class="btn btn-secondary">
                            Search
                        </button>
                    </div>
                </form>

                {{-- New Note --}}
                <a href="" class="btn btn-warning">
                    + New Note
                </a>

            </div>

        </div>

    </div>
</section>

<div class="d-flex justify-content-between" style='align-items: baseline;'>
<p class="p-3"><b>Categories</b></p>

<select class="form-select mx-2" aria-label="Default select example">
  <option disabled selected>Select Category</option>
  <option value="1">Work</option>
  <option value="2">Personal</option>
  <option value="3">Learning</option>
  <option value="3">Projects</option>
</select>
</div>
<hr>

<table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">Description</th>
      <th scope="col">Action</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <th scope="row">1</th>
      <td>Mark</td>
      <td>Otto</td>
      <td>
        <a href=""  class="btn btn-outline-primary">Primary</a>
        <a href=""  class="btn btn-outline-warning">Primary</a>
        <a href=""  class="btn btn-outline-danger">Primary</a>
      </td>
    </tr>
    <tr>
      <th scope="row">2</th>
      <td>Jacob</td>
      <td>Thornton</td>
      <td>
        <a href=""  class="btn btn-outline-primary">Primary</a>
        <a href=""  class="btn btn-outline-warning">Primary</a>
        <a href=""  class="btn btn-outline-danger">Primary</a>
      </td>
    </tr>
  </tbody>
</table>
@endsection
