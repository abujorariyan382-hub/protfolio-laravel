@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">List of acroding</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active">Acroding List</li>
                        </ol>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">sub_title</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($Acroding)>0)
                                @foreach ($Acroding as $Acroding)
                                     <tr>
                                    <td>{{ $Acroding->id }}</td>
                                    <td>{{ $Acroding->title }}</td>
                                    <td>{{ $Acroding->sub_title }}</td>
                                    <td>
                                        <div class="row d-flex">
                       <div class="col-sm-2">
                     <a class="btn btn-primary" href="{{ route('edit.acroding',$Acroding->id) }}">Edit</a>
                   </div>
                <div class="col-sm-2">
             <form action="{{ route('Acroding.delete',$Acroding->id) }}" method="POST">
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