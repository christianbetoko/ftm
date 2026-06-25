<div class="portfolio-page">
    <!-- Page Title -->
    <div class="page-title light-background">
        <div class="container">
          <h1>Actions</h1>
          <nav class="breadcrumbs">
            <ol>
              <li><a  href="{{route('accueil')}}">Acceuil</a></li>
              <li class="current">Actions</li>
            </ol>
          </nav>
        </div>
      </div><!-- End Page Title -->


      <section id="portfolio" class="portfolio section">

        <div class="container">

          <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

           {{--  <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
              <li data-filter="*" class="filter-active">All</li>
              <li data-filter=".filter-app">App</li>
              <li data-filter=".filter-product">Card</li>
              <li data-filter=".filter-branding">Web</li>
            </ul><!-- End Portfolio Filters -->
 --}}
            <div class="row gy-4 isotope-container" >





                @if ($actions->isNotEmpty())
                @foreach ($actions as $action)

                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="{{asset('storage/'.$action->images[0])}}" class="img-fluid" alt="{{$action->name}}">
                    <div class="portfolio-info">
                      <h4>{{$action->name}}</h4>
                     {{$action->description}}
                      <a href="{{asset('storage/'.$action->images[0])}}" title="{{$action->name}}" data-gallery="portfolio-gallery-branding" class="glightbox preview-link"><i class="bi bi-zoom-in"></i></a>
                      <a href="{{route('action',$action->slug)}}" title="More Details" class="details-link"><i class="bi bi-link-45deg"></i></a>
                    </div>
                  </div><!-- End Portfolio Item -->
                @endforeach
                @endif


            </div><!-- End Portfolio Container -->
            <div class="col-12">
                {{$actions->links()}}
              </div>
          </div>

        </div>

      </section><!-- /Portfolio Section -->


</div>
