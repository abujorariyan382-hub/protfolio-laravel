@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Every Moment</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active">Everymoment</li>
                        </ol>

                        <form action="{{ route('moment.update') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-4">
                                    <div>
                                        <h3>Image</h3>
                                        <img src="{{ url($moment->wedding_img) }}" alt="" id="prevImage" style="height: 30vh">
                                        <input class="image-thambail mt-2" type="file" name="wedding_img" id="wedding_img"   oninput="prevImage.src=window.URL.createObjectURL(this.files[0])">
                                    </div>
                                    
                                </div>
                                <div class="col-md-4">
                                    <div class="mt-2">
                                        <label for="title">Title</label>
                                        <input type="text" name="title" id="tittle" class="form-control" value="{{ $moment->title }}">

                                    </div>

                                     <div class="mt-2">
                                        <label for="title">Sub Title</label>
                                        <input type="text" name="sub_title" id="sub_tittle" class="form-control" value="{{ $moment->sub_title }}">

                                    </div>


                                </div>
                            </div>
                            <div class="text-center">
                                <input type="submit" class="btn btn-primary mt-5">
                            </div>
                        </form>
                       
                    </div>
                </main>

@endsection