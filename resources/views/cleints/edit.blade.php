@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Happy clients</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active">Clients Page</li>
                        </ol>


                        <form action="{{ route('client.update',$client->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-4">
                                    <div>
                                        <h3>Profile Image</h3>
                                        <img style="height: 30vh" src="{{ url($client->Profile_image) }}" class="img-thumbnail" id="prevImage" >
                                        <input  class="mt-3" type="file" name="profile_image" oninput="prevImage.src=window.URL.createObjectURL(this.files[0])">

                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div>
                                        <label for="description">Description</label>
                                        <input type="text" name="description" id="description" class="form-control" value="{{$client->description  }}">
                                    </div>
                                    <div>
                                        <label for="title">Title</label>
                                        <input type="text" name="title" id="title" class="form-control" value="{{ $client->title }}">
                                    </div>
                                    <div>
                                        <label for="sub_title">Sub_Title</label>
                                        <input type="text" name="sub_title" id="sub_title" class="form-control"  value="{{ $client->sub_title }}">
                                    </div>
                                </div>

                                 <div class="text-center">
                                 <input type="submit" name="submit" class="btn btn-primary my-5 ">
                                 </div>
                            </div>

                        
                        </form>

                        
                       
                    </div>
                </main>

@endsection