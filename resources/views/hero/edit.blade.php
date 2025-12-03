@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Hero Section</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Hero Section</a></li>
                            <li class="breadcrumb-item active">Create</li>
                        </ol>

                        <form action="{{ route('hero.update',$hero->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-4 ">
                                    <div>
                                         <h3>Image</h3>
                                    <img style="height: 30vh" src="{{ url($hero->image) }}" class="img-thumbnail" id="prevImage" >
                                    <input  class="mt-3" type="file" name="image" oninput="prevImage.src=window.URL.createObjectURL(this.files[0])">
                                    </div>
                                </div>
                                <div class="col-md-3 mt-3">
                                    <div class="mt-2 ">
                                        <label for="title">Title</label>
                                        <input type="text" name="title" class="form-control" id="title" value="{{ $hero->title }}">
                                    </div>
                                    <div class="mt-2 ">
                                        <label for="sub_title"> Sub Title</label>
                                        <input type="text" name="sub_title" class="form-control" id="sub_title" value="{{ $hero->sub_title }}">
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