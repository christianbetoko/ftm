<div class="blog-page">
    {{-- Care about people's approval and you will be their prisoner. --}}

<!-- Page Title -->
<div class="page-title light-background">
    <div class="container">
      <h1>Actualités</h1>
      <nav class="breadcrumbs">
        <ol>
            <li><a href="{{route('accueil')}}">Accueil</a></li>
            
          <li class="current">Actualités</li>
        </ol>
      </nav>
    </div>
  </div><!-- End Page Title -->


   <!-- Blog Posts 2 Section -->
   <section id="blog-posts-2" class="blog-posts-2 section">

    <div class="container">

      <div class="row gy-5">
@if($actualites->isNotEmpty())
@foreach ($actualites as $actualite)
        <div class="col-lg-4 col-md-6">
          <article>

            <div class="post-img">
              <img src="{{asset('storage/'.$actualite->image)}}" alt="{{$actualite->title}}" class="img-fluid">
            </div>

            <div class="meta-top">
              <ul>
                <li class="d-flex align-items-center"><a href="#">{{$actualite->category->name}}</a></li>
                <li class="d-flex align-items-center"><i class="bi bi-dot"></i> <a href="#"><time datetime="{{$actualite->created_at}}">{{$actualite->created_at->diffForHumans()}}</time></a></li>
              </ul>
            </div>

            <h2 class="title">
              <a href="{{route('actualite',$actualite->slug)}}">{{$actualite->title}}</a>
            </h2>

          </article>
        </div><!-- End post list item -->
@endforeach
@endif
       

      </div><!-- End blog posts list -->
      <div class="col-12">
        {{$actualites->links()}}
      </div>
    </div>

  </section><!-- /Blog Posts 2 Section -->
</div>
