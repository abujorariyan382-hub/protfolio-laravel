@extends('layout.layout_section')

@section('content')
<main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Edit Acroding List</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="index.html">Dashboard</a></li>
                            <li class="breadcrumb-item active">Edit</li>
                        </ol>

                            <form action="{{ route('Acroding.update',$Acroding->id) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            <div class="row">
                                <div class="col-md-6">
                                    <div>
                                        <label for="title">Title</label>
                                        <input type="text" name="title" id="title" class="form-control" value="{{ $Acroding->title }}">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                     <div>
                                        <label for="sub_title">sub_Title</label>
                                        <input type="text" name="sub_title" id="title" class="form-control" value="{{ $Acroding->sub_title }}">
                                    </div>
                                </div>
                                
                            </div>
                            <input type="submit" class="btn btn-primary  mt-2 " style="display: block; margin:0 auto;">
                        </form>

                       
                    </div>
                </main>

@endsection