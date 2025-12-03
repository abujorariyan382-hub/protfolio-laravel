@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Image Gellary</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active">Image Gellary</li>
                        </ol>

                        <form action="{{ route('image.update.list',$photo->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-5">

                                     <h3>Image Gellary</h3>
                                    <img style="height: 30vh" src="{{ url($photo->image_gellary) }}" class="img-thumbnail" id="prevImage" >
                                    <input  class="mt-3" type="file" name="image" oninput="prevImage.src=window.URL.createObjectURL(this.files[0])" id="image">
                                    </div>

                                </div>
                            </div>

                            <input type="submit" class="btn btn-primary m-5">
                        
                        
                        
                        </form>

                        
                       
                    </div>
                </main>

@endsection