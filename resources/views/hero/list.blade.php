@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">List of hero</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard.page') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">List</li>
                        </ol>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">title</th>
      <th scope="col">title-2</th>
      <th scope="col">image</th>
      <th scope="col">Action</th>
      
    </tr>
  </thead>
  <tbody>
    @if (count($hero)>0)
    @foreach ($hero as $hero)
         <tr>
      <th scope="row">{{$hero->id}}</th>
      <td>{{$hero->title}}</td>
      <td>{{$hero->sub_title}}</td>
      <td>
        <img style="height: 10vh"  src="{{ url($hero->image) }}" alt="">
      </td>
      <th>
        <div class="row d-flex">
          <div class="col-sm-2">
            <a class="btn btn-primary" href="{{ route('hero.edit',$hero->id) }}">Edit</a>
          </div>
          <div class="col-sm-2">
            <form action="{{ route('hero.delete',$hero->id) }}" method="POST">
              @csrf
              @method('delete')
              <input type="submit" name="submit" value="Delete" class="btn btn-danger">
            </form>
          </div>
        </div>
      </th>
    </tr>
    @endforeach
        
    @endif
   
    
      
  </tbody>
</table>
             
                       
                    </div>
                </main>

@endsection