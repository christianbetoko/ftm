<div>
    {{-- If your happiness depends on money, you will never be happy with yourself. --}}
    <div class="page-title light-background">
        <div class="container">
            <h1>Actualités</h1>
            <nav class="breadcrumbs">
                <ol>
                    <li><a href="{{route('accueil')}}">Accueil</a></li>
                    <li class="current">A propos</li>
                </ol>
            </nav>
        </div>
    </div><div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="about-content">
                    <div class="text-center mb-4">
                        {{-- Assuming $fondation->logo contains the URL to your logo --}}
                        <img src="{{ asset('storage/' . $fondation->logo_long) }}" alt="Logo de la fondation" class="img-fluid" style="max-height: 150px;">
                    </div>
                    <h2 class="mb-4">À propos de la fondation</h2>
                    
                   
                    <p>{!! $fondation->description !!}</p>

                    <h3>Notre Mission</h3>
                    <p>{!! $fondation->mission !!}</p>
                    
                    {{-- The original 'enbref' content, if still needed --}}
                    {{-- <h3></h3>
                    <p>{!! $fondation->enbref !!}</p> --}}
                </div>
            </div>
        </div>
    </div>
</div>