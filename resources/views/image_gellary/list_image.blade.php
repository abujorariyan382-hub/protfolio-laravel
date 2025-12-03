@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">List of image</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active">List of image</li>
                        </ol>
                        <table class="table">
                            <thead>
                               
                                    <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            
                            <tbody>
                               @if (count($photo)>0)
                             @foreach ($photo as $photo)
                                <tr>
                          <td scop="row">{{ $photo->id }}</td>
                         <td><img style="height: 10vh" src="{{ url($photo->image_gellary) }}" alt=""></td>
                         <td>
                        <div class="row d-flex">
                       <div class="col-sm-2">
                     <a class="btn btn-primary" href="{{ route('image.edit.list',$photo->id) }}">Edit</a>
                   </div>
                <div class="col-sm-2">
             <form action="{{ route('delete.image',$photo->id) }}" method="POST">
              @csrf
              @method('delete')
              <input type="submit" name="submit" value="Delete" class="btn btn-danger">
             </form>
           </div>
         </div>
       </td>
      </tr>
       @endforeach
                                    
     @endif
                                
     </tbody>
     </table>         
     </div>
    </main>

    @endsection