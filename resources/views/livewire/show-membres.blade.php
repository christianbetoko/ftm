<div>
    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="container">
          <h1>Membres</h1>
          <nav class="breadcrumbs">
            <ol>
              <li><a  href="{{route('accueil')}}">Accueil</a></li>
              <li class="current">Membres</li>
            </ol>
          </nav>
        </div>
      </div><!-- End Page Title -->

         <!-- Team Section -->
    <section id="team" class="team section">

        <div class="site-section slider-team-wrap">
          <div class="container">

            <div class="slider-nav d-flex justify-content-end mb-3">
              <a href="#" class="js-prev js-custom-prev"><i class="bi bi-arrow-left-short"></i></a>
              <a href="#" class="js-next js-custom-next"><i class="bi bi-arrow-right-short"></i></a>
            </div>

            <div class="swiper init-swiper" >
              <script type="application/json" class="swiper-config">
                {
                  "loop": true,
                  "speed": 600,
                  "autoplay": {
                    "delay": 5000
                  },
                  "slidesPerView": "1",
                  "pagination": {
                    "el": ".swiper-pagination",
                    "type": "bullets",
                    "clickable": true
                  },
                  "navigation": {
                    "nextEl": ".js-custom-next",
                    "prevEl": ".js-custom-prev"
                  },
                  "breakpoints": {
                    "640": {
                      "slidesPerView": 2,
                      "spaceBetween": 30
                    },
                    "768": {
                      "slidesPerView": 3,
                      "spaceBetween": 30
                    },
                    "1200": {
                      "slidesPerView": 3,
                      "spaceBetween": 30
                    }
                  }
                }
              </script>
              <div class="swiper-wrapper">
                @if ($membres->isNotEmpty())
                @foreach ($membres as $membre)
                <div class="swiper-slide">
                    <div class="team">
                      <div class="pic">
                        <img src="{{asset('storage/'.$membre->image)}}" alt="{{$membre->name}}" class="img-fluid">
                      </div>
                      <h3  style="text-align: center" class="">
                        <a href="#"><span class="">{{$membre->name}}</a>
                      </h3>
                      <span style="text-align: center" class="d-block position">{{$membre->designation}}</span>
                      <p>

                      </p>
                      <p class="mb-0">
                       {{--  <a href="#" class="more dark">Learn More <span class="bi bi-arrow-right-short"></span></a> --}}
                      </p>
                    </div>
                  </div>
                @endforeach
                @endif

                <!-- <div class="swiper-slide"></div> -->
              </div>
            </div>
          </div>
          <!-- /.container -->
        </div>
      </section><!-- /Team Section -->
</div>
