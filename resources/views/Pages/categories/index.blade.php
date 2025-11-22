@extends('layout.app')
@section('content')
  <h1>Categories List</h1>
  <a href="{{ route('categories.create') }}" class="btn btn-primary">Create</a>
  

 <table class="table table-striped">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">name</th>
      <th scope="col">color</th>
      <th scope="col">description</th>
    </tr>
  </thead>
  <tbody>
    @foreach($categories as $category)
    <tr>
      <th scope="row">{{ $category->id }}</th>
      <td><a href="{{ route('categories.show', $category->id) }}">{{$category->name}}</a></td>
      <td>{{$category->color}}</td>
      <td>{{$category->description}}</td>
    </tr>
    @endforeach
  </tbody>
</table>
@endsection