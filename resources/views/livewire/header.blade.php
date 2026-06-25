<header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a  href="{{route('accueil')}}" class="logo d-flex align-items-center">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="{{asset('storage/'.$fondation->logo)}}"  alt="ftm">
        {{-- <h1 class="sitename">Active.</h1> --}}
      </a>

     <livewire:nav-bar>

    </div>
  </header>
