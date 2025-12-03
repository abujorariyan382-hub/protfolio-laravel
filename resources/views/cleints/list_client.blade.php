@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">List of client</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active">List</li>
                        </ol>

                        <table class="table">
                            <thead>
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Profile Image</th>
                                    <th scope="col">Description</th>
                                    <th scope="col">Title</th>
                                    <th scope="col">sub_title</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @if (count($client)>0)
                                @foreach ($client as $client)
                                     <tr>
                                   <th scope="row">{{$client->id}}</th>
                                    <td>
                                    
                                    <img style="height: 10vh"  src="{{ url($client->Profile_image) }}" alt="">
                                    </td>
                                    <td>{{ $client->description }}</td>
                                    <td>{{ $client->title }}</td>
                                    <td>{{ $client->sub_title }}</td>
                                    <td>
                                        <div class="row d-flex g-5">
                                        <div class="col-sm-2">
                                        <a class="btn btn-primary" href="{{ route('client.edit',$client->id) }}">Edit</a>
                                       </div>
                                       <div class="col-sm-2">
                                      <form action="{{ route('client.delete',$client->id) }}" method="POST">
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


 