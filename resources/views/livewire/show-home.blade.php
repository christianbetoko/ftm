<div  class="index-page">
    <section id="about" class="about section">

        <div class="container">
          <div class="row align-items-center justify-content-between">
            <div class="col-lg-7 mb-5 mb-lg-0 order-lg-2" >
              <div class="swiper init-swiper">
                <script type="application/json" class="swiper-config">
                  {
                    "loop": true,
                    "speed": 600,
                    "autoplay": {
                      "delay": 5000
                    },
                    "slidesPerView": "auto",
                    "pagination": {
                      "el": ".swiper-pagination",
                      "type": "bullets",
                      "clickable": true
                    },
                    "breakpoints": {
                      "320": {
                        "slidesPerView": 1,
                        "spaceBetween": 40
                      },
                      "1200": {
                        "slidesPerView": 1,
                        "spaceBetween": 1
                      }
                    }
                  }
                </script>
                @if ($slides->isNotEmpty())
                <div class="swiper-wrapper">
                    @foreach ($slides as $slide)
                  <div class="swiper-slide">
                    <img src="{{asset('storage/'.$slide->image)}}" alt="{{$slide->name}}" class="img img-fluid">
                  </div>
                    @endforeach
                </div>
                @endif
                <div class="swiper-pagination"></div>
              </div>
            </div>
            <div class="col-lg-4 order-lg-1">
             {{--   <span class="section-subtitle" data-aos="fade-up" style="text-align: center">Bienvenue sur notre site web</span> --}}
             <p style="text-align:center"><img src="{{asset('storage/'.$fondation->logo)}}" alt="{{$fondation->name}}" class="img img-fluid"></p>
             <h1 class="mb-4" data-aos="fade-up" style="text-align:center">
              {{$fondation->name}}

              </h1>
              <p class="mb-4" data-aos="fade-up" style="text-align:center">
                {{$fondation->slogan}}
              </p>
              <p data-aos="fade-up">

              </p>
              <p class="mt-5" data-aos="fade-up" style="text-align: center">
                <a wire:navigate href="{{route('apropos')}}" class="btn btn-get-started">En savoir plus</a>
              </p>
            </div>
          </div>
        </div>
      </section><!-- /About Section -->
      <section id="about-2" class="about-2 section light-background">

        <div class="container">
          <div class="content">
            <div class="row justify-content-center">
              <div class="col-sm-12 col-md-5 col-lg-4 col-xl-4 order-lg-2 offset-xl-1 mb-4">
                <div class="img-wrap text-center text-md-left" >
                  <div class="img">
                    <img src="{{asset('storage/'.$fondation->logo)}}" alt="circle image" class="img-fluid">
                  </div>
                </div>
              </div>

              <div class="offset-md-0 offset-lg-1 col-sm-12 col-md-5 col-lg-5 col-xl-4" >
                <div class="px-3">
                {{--   <span class="content-subtitle">A propos</span> --}}
                  <h2 class="content-title" style="text-align: center">
                    {!!$fondation->enbref!!}
                  </h2>
                 {{--  <p class="lead">
                    {!!$fondation->description!!}
                  </p>
                  <p class="mb-5">
                    The Big Oxmox advised her not to do so, because there were
                    thousands of bad Commas, wild Question Marks and devious Semikoli.
                  </p> --}}
                  <p style="text-align: center">
                    <a wire:navigate href="{{route('soutenir')}}" class="btn-get-started">Soutenir</a>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section><!-- /About 2 Section -->
           <!-- Testimonials Section -->
           <section id="testimonials" class="testimonials section">
            <!-- Section Title -->
            <div class="container section-title" >

               <h2>Témoignages</h2>
             </div><!-- End Section Title -->
                   <div class="container" data-aos="fade-up">
                     <div class="row justify-content-center">
                       <div class="col-lg-7">
                         <div class="swiper init-swiper">
                           <script type="application/json" class="swiper-config">
                             {
                               "loop": true,
                               "speed": 600,
                               "autoplay": {
                                 "delay": 5000
                               },
                               "slidesPerView": "auto",
                               "pagination": {
                                 "el": ".swiper-pagination",
                                 "type": "bullets",
                                 "clickable": true
                               },
                               "breakpoints": {
                                 "320": {
                                   "slidesPerView": 1,
                                   "spaceBetween": 40
                                 },
                                 "1200": {
                                   "slidesPerView": 1,
                                   "spaceBetween": 1
                                 }
                               }
                             }
                           </script>
                           <div class="swiper-wrapper">
                               @if ($temoignages->isNotEmpty())
                               @foreach ($temoignages as $temoignage)
                               <div class="swiper-slide">
                                   <div class="testimonial mx-auto">
                                     <figure class="img-wrap">
                                       <img src="{{asset('storage/'.$temoignage->photo)}}" alt="{{$temoignage->name}}" class="img-fluid">
                                     </figure>
                                     <h3 class="name">{{$temoignage->name}}</h3>
                                     <blockquote>
                                       <p>
                                         {!! $temoignage->speech !!}
                                       </p>
                                     </blockquote>
                                   </div>
                                 </div>
                               @endforeach

           @endif

                           </div>
                           <div class="swiper-pagination"></div>
                         </div>
                       </div>
                     </div>
                   </div>
                 </section><!-- /Testimonials Section -->
       <!-- Blog Posts Section -->
    <section id="blog-posts" class="blog-posts section">
        <!-- Section Title -->
        <div class="container section-title" >

          <h2>Actualités récentes</h2>
        </div><!-- End Section Title -->
        <div class="container">

          <div class="row gy-4">
            @if($actualites->isNotEmpty())
            @foreach ($actualites as $actualite)
            <div class="col-md-6 col-lg-4">
                <div class="post-entry" data-aos="fade-up" data-aos-delay="100">
                  <a href="{{route('actualite',$actualite->slug)}}" class="thumb d-block"><img src="{{asset('storage/'.$actualite->image)}}" alt="{{$actualite->title}}" class="img-fluid rounded"></a>

                  <div class="post-content">
                    <div class="meta">
                      <a href="{{route('actualite',$actualite->slug)}}" class="cat">{{$actualite->category->name}}</a> •
                      <span class="date">{{$actualite->created_at->diffForHumans()}}</span>
                    </div>
                    <h3><a href="{{route('actualite',$actualite->slug)}}">{{$actualite->title}}</a></h3>

                   {!! Str::limit($actualite->content, 100, '...') !!}
                    <div class="d-flex author align-items-center">
                      <div class="pic">
                        <img src="{{asset('storage/'.$actualite->author_photo)}}" alt="{{$actualite->author}}" class="img-fluid rounded-circle">
                      </div>
                      <div class="author-name">
                        <strong class="d-block">{{$actualite->author}}</strong>
                        <span class="">{{$actualite->author_role}}</span>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach

@endif

          </div>
        </div>
      </section><!-- /Blog Posts Section -->

</div>
