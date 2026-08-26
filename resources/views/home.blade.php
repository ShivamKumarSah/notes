@extends('layouts.app', ['title'=>'Testing'])

@section('main-section')

<section class="header">
    <div class="bg-primary p-5 text-white" style="border-radius: 20px 20px 0 0; display:flex; justify-content:space-between">
        <h1>Notes</h1>
        <div class="" style="display:flex">
            <form action="" method="post">
                <div class="input-group">
                <input type="text" id="search-note" placeholder="Search note" class="form-control">
                <input type="submit" value="Serach" class="btn btn-secondary">
                </div>
            </form>

            <a href="" class="btn btn-warning ms-2">+ New Note</a>
        </div>
    </div>
</section>





<h2>Categories</h2>
<hr>
<ul>
    <li>All Notes (25)</li>
    <li>Favorites (5)</li>
    <li>Pinned (3)</li>
    <li>Archived (4)</li>
</ul>

<ul>
    <li>Work</li>
    <li>Personal</li>
    <li>Learning</li>
    <li>Projects</li>
</ul>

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
