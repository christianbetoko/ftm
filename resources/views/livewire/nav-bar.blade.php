<nav id="navmenu" class="navmenu">
    <ul>
        @if (request()->routeIs('accueil'))

        <li><a  href="{{route('accueil')}}" class="active">Accueil</a></li>

@else
<li><a  href="{{route('accueil')}}" >Accueil</a></li>

@endif
@if (request()->routeIs('apropos'))

<li><a wire:navigate href="{{route('apropos')}}" class="active">A propos</a></li>

@else
<li><a wire:navigate href="{{route('apropos')}}" >A propos</a></li>

@endif

{{-- @if (request()->routeIs('missions'))

<li><a wire:navigate href="{{route('missions')}}" class="active">Missions</a></li>

@else
<li><a wire:navigate href="{{route('missions')}}" >Missions</a></li>

@endif --}}
@if (request()->routeIs('membres'))

<li><a  href="{{route('membres')}}" class="active">Membres</a></li>

@else
<li><a  href="{{route('membres')}}" >Membres</a></li>

@endif
@if (request()->routeIs('actions'))

<li><a wire:navigate  href="{{route('actions')}}" class="active">Actions</a></li>

@else
<li><a wire:navigate href="{{route('actions')}}" >Actions</a></li>

@endif

 @if (request()->routeIs('actualites'))

<li><a wire:navigate href="{{route('actualites')}}" class="active">Actualités</a></li>

@else
<li><a wire:navigate href="{{route('actualites')}}" >Actualités</a></li>

@endif
 
     {{--  <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
        <ul>
          <li><a href="#">Dropdown 1</a></li>
          <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Deep Dropdown 1</a></li>
              <li><a href="#">Deep Dropdown 2</a></li>
              <li><a href="#">Deep Dropdown 3</a></li>
              <li><a href="#">Deep Dropdown 4</a></li>
              <li><a href="#">Deep Dropdown 5</a></li>
            </ul>
          </li>
          <li><a href="#">Dropdown 2</a></li>
          <li><a href="#">Dropdown 3</a></li>
          <li><a href="#">Dropdown 4</a></li>
        </ul>
      </li> --}}
      @if (request()->routeIs('contact'))

      <li><a wire:navigate href="{{route('contact')}}" class="active">Contact</a></li>

@else
<li><a wire:navigate href="{{route('contact')}}" >Contact</a></li>

@endif

    </ul>
    <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
  </nav>
