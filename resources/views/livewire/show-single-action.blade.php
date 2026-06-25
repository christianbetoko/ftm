<div class="portfolio-details-page">
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
 <!-- Page Title -->
 <div class="page-title light-background">
    <div class="container">
      <h1>{{$action->name}}</h1>
      <nav class="breadcrumbs">
        <ol>
          <li><a href="{{route('accueil')}}">Accueil</a></li>
            <li><a href="{{route('actions')}}">Actions</a></li>
          <li class="current">{{$action->name}}</li>
        </ol>
      </nav>
    </div>
  </div><!-- End Page Title -->
 <!-- Portfolio Details Section -->
 <section id="portfolio-details" class="portfolio-details section">

    <div class="container" >

      <div class="portfolio-details-slider swiper init-swiper">
        <script type="application/json" class="swiper-config">
          {
            "loop": true,
            "speed": 600,
            "autoplay": {
              "delay": 5000
            },
            "slidesPerView": "auto",
            "navigation": {
              "nextEl": ".swiper-button-next",
              "prevEl": ".swiper-button-prev"
            },
            "pagination": {
              "el": ".swiper-pagination",
              "type": "bullets",
              "clickable": true
            }
          }
        </script>
        <div class="swiper-wrapper align-items-center">

         @foreach ($action->images as $image )
         <div class="swiper-slide">
            <img src="{{url('storage',$image)}}" alt="{{$action->name}}">
          </div>
         @endforeach



        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-pagination"></div>
      </div>

      <div class="row justify-content-between gy-4 mt-4">

        <div class="col-lg-12" data-aos="fade-up">
          <div class="portfolio-description">
            <h2>{{$action->name}}</h2>
           
{!!$action->description!!}
           

           

          </div>
        </div>

        

      </div>

    </div>

  </section><!-- /Portfolio Details Section -->
</div>
