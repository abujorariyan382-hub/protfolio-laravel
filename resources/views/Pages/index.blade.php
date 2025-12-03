<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
   <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <title>International Convention city</title>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body>
    <!-- Navication ber start -->
     <nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">International Convention city</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarTogglerDemo02">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link " aria-current="page" href="#">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">MoMents</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="#">Photfo Gallary</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="#">Packeg</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="#">Clients</a>
        </li>
         <li class="nav-item">
          <a class="nav-link" href="#">FAQ</a>
        </li>
        
      </ul>
      
    </div>
  </div>
</nav>

<!-- Navication ber end -->


<!-- Hero Section start -->

<div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    @if (count($hero)>0)
    @foreach ($hero as $hero)
    
       <div class="carousel-item active">
      <img src="{{ url($hero->image) }}" class="d-block w-100 " alt="..." style="height: 70vh">
      <div class="carousel-caption d-none d-md-block">
        <h1>{{ $hero->title }}</h1>
        <p>{{ $hero->sub_title }}</p>
        <a href="#"><button type="button" class="btn btn-light fw-bold" style="width: 150px;height: 40px;color: blue;">Book Now</button></a>
      </div>
    </div>
    @endforeach
    @endif
   
 
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>
 <!-- Hero Section end -->

 <!-- Weding start -->
  <div class="container mt-5">
    <div class="row align-items-center ">
        <div class="col-md-6">
            <div class="image-weding">
                <img class="img-fluid" src="{{ url($moment->wedding_img) }}" alt="" style="height: 40vh">
            </div>
        </div>
        <div class="col-md-6">
          <div>
          
   <h1 class="card-header">{{ $moment->title }}</h1>
  <div class="card-body">
    
    <p class="card-text">{{ $moment->sub_title }}</p>
    
    <a href="#" class="btn btn-primary fw-bold">Ecplor Our Album </a>
    </div>
  </div>
</div>
 </div>
    </div>
  






  <!-- Weding end -->




  <!-- image Gallery start -->


  <div class="container mt-3">
    <div class="image-titel text-center">
    <h1>Our Photo Gallery</h1>
    <p>There are many variations of passages of Lorem Ipsum available but the at majority have suffered alteration in some dummy.

</p>
</div>
    <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-5  pt-md-5 mb-3" style="text-align: center;">
      @if (count($photo)>0)
      @foreach ($photo as $photo)
        <div class="col"> 
        <img class="image-size img-fluid" src="{{ url($photo->image_gellary) }}" alt="">
      </div>
      @endforeach
        
      @endif
      
     
    </div>
  </div>
   <!-- image gallery end -->

   <!-- our packeg start -->
    <div class="container mt-3">
      <h1 class="text-center mt-3">Our Package</h1>
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-5  row-gap-sm-2" style="margin: 0px auto;">
  <div class="col">
    <div class="card-packeg" style="width: 250px;height: 469px;">
     <h2>$300</h2>
     <h2>Business Fair</h2>
      <div class="card-body">    
        <p class="card-text">Business fairFor most businesses event like book fair, craft fair.</p>
        <ul class="packeg-ul">
          <li> Limited space access</li>
          <li>Secuirty facility</li>
          <li>Secuirty facility</li>
          <li>Secuirty facility</li>
          <li>Per day bill</li>
        </ul>
        <div class="btn-packeg">
          <button>Choose Plan</button>
        </div>
      </div>
    </div>
  </div>
  <div class="col">
    <div class="card-packeg" style="width: 250px;height: 469px;">
     <h2>$500</h2>
     <h2>Wedding basic</h2>
      <div class="card-body">
    
        <p class="card-text">Business fairFor most businesses event like book fair, craft fair.</p>
        <ul class="packeg-ul">
          <li> Limited space access</li>
          <li>Secuirty facility</li>
          <li>Secuirty facility</li>
          <li>Secuirty facility</li>
          <li>Per day bill</li>
        </ul>
        <div class="btn-packeg">
          <button>Choose Plan</button>
        </div>
      </div>
    </div>
  </div>
   <div class="col">
    <div class="card-packeg" style="width: 250px;height: 469px;background-color: #3F87F5;color: white;">
      
     <h2>$800</h2>
     <h2>Wedding plus</h2>
      <div class="card-body">
    
        <p class="card-text">Business fairFor most businesses event like book fair, craft fair.</p>
        <ul class="packeg-ul">
          <li> Limited space access</li>
          <li>Secuirty facility</li>
          <li>Secuirty facility</li>
          <li>Secuirty facility</li>
          <li>Per day bill</li>
        </ul>
        <div class="btn-packeg">
          <button class="btn btn-light rounded-pill">Choose Plan</button>
        </div>
      </div>
    </div>
  </div>
   <div class="col">
    <div class="card-packeg" style="width: 250px;height: 469px;">
     <h2>$1200</h2>
     <h2>Corporate event</h2>
      <div class="card-body">
    
        <p class="card-text">Business fairFor most businesses event like book fair, craft fair.</p>
        <ul class="packeg-ul">
          <li> Limited space access</li>
          <li>Secuirty facility</li>
          <li>Secuirty facility</li>
          <li>Secuirty facility</li>
          <li>Per day bill</li>
        </ul>
        <div class="btn-packeg">
          <button>Choose Plan</button>
        </div>
      </div>
    </div>
  </div>
</div>
</div>





    <!-- our packeg end -->

  <!-- haapy clintes start -->


  <div class="container mt-5 text-center">
    <div class="headr">
      <h1>Happy Clients says</h1>
    </div>


   <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-5 py-3" style="text-align: center;">
    @if (count($client)>0)
    @foreach ($client as $client)
       <div class="col">
    <div class="" style="width: 388px;height: 356px;">
      
      <div class="card-body">
          <div class="img-clint">
          <img src="{{ url($client->Profile_image) }}" alt="">
        </div>
        <h5>{{ $client->title }}</h5>
    <p class="p-4">{{ $client->description }}</p>
        <p>{{ $client->sub_title }}</p>
      </div>
     
    </div>
  </div>
    @endforeach
      
    @endif
 
  

</div>
  </div>

   <!-- happy clints end -->

   <!-- Free quincy start -->

   <div class="container">
    <div class="heder py-2">
      <h1 class="text-center">Frequently Asked Questions</h1>
    </div>

    <div class="row row-cols-1 row-cols-md-2 py-2">
      <div class="col">
       <div class="accordion accordion-flush" id="accordionFlushExample">
        @if (count($Acroding)>0)
        @foreach ($Acroding as $Acroding)
           <div class="accordion-item">
    <h2 class="accordion-header">
      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#flush-collapseOne" aria-expanded="false" aria-controls="flush-collapseOne">
        {{--  What a different between even design and even planing  --}}
        <h6>{{ $Acroding->title }}</h6>
      </button>
    </h2>
    <div id="flush-collapseOne" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
      <div class="accordion-body">{{ $Acroding->sub_title }}</div>
    </div>
  </div>
        @endforeach
          
        @endif
 
  
 
 
</div>
      </div>
      <div class="col">
        <img class="img-fluid" src="{{ asset('assets/img/people.png') }}" alt="">
      </div>


    </div>
  
   </div>

   <!-- free quincy end -->


   <!-- footer start -->


   <div class="footer">
    <div class="container-fluid" style="background-color: black;width: 100%;height: 50%; padding-top: 100x;padding-bottom: 100px;">
      <div class="row row-cols-1 row-cols-md-5 d-flex align-items-center justify-content-between">
        <div class="col">
          <p class="text-white mt-5">©2025 bike. All rights reserved by Abujor</p>
        </div>
        <div class="col">
          <div class="image-play d-block">
            <h2 class="text-white">Get The App</h2>
            <img src="app-store.png" alt="">
            <img class="d-block mt-3" src="{{ asset('assets/img/google-play.png') }}" alt="">
          </div>
        </div>
      </div>
    </div>
   </div>
    <!-- footer end -->



</body>
</html>