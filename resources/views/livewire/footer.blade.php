<footer id="footer" class="footer light-background">
    <div class="container">
      <div class="row g-4">
        <div class="col-md-6 col-lg-4 mb-3 mb-md-0">
          <div class="widget">
            <h3 class="widget-heading">A propos</h3>
            <p class="mb-4">
              {!!$fondation->enbref!!}
            </p>
            <p class="mb-0">
              <a wire:navigate href="{{route('soutenir')}}" class="btn-learn-more">Soutenir</a>
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-4 ps-lg-5 mb-3 mb-md-0">
          <div class="widget">
            <h3 class="widget-heading">Contact</h3>
            <ul class="list-unstyled float-start me-5">

              <li><a href="tel:{{$contact->phone}}">Téléphone: {{$contact->phone}}</a></li>
              <li><a href="mailto:{{$contact->email}}">Email: {{$contact->email}} </a></li>
              <li><a href="#">Adresse: {!!$contact->address!!} </a></li>
            </ul>


          </div>
        </div>
        {{-- <div class="col-md-6 col-lg-3 pl-lg-5">
          <div class="widget">
            <h3 class="widget-heading">Recent Posts</h3>
            <ul class="list-unstyled footer-blog-entry">
              <li>
                <span class="d-block date">May 3, 2020</span>
                <a href="#">There live the Blind Texts</a>
              </li>
              <li>
                <span class="d-block date">May 3, 2020</span>
                <a href="#">Separated they live in Bookmarksgrove right</a>
              </li>
            </ul>
          </div>
        </div> --}}
        <div class="col-md-6 col-lg-4 pl-lg-5">
          <div class="widget">
            <h3 class="widget-heading">Réseaux sociaux</h3>
            <ul class="list-unstyled social-icons light mb-3">
              <li>
                <a href="{{$contact->facebook}} "><span class="bi bi-facebook"></span></a>
              </li>
              <li>
                <a href="{{$contact->twitter}} "><span class="bi bi-twitter-x"></span></a>
              </li>
              <li>
                <a href="{{$contact->linkedin}} "><span class="bi bi-linkedin"></span></a>
              </li>
              <li>
                <a href="{{$contact->tiktok}} "><span class="bi bi-tiktok"></span></a>
              </li>
              <li>
                <a href="{{$contact->instagram}} "><span class="bi bi-instagram"></span></a>
              </li>
              <li>
                <a href="{{$contact->youtube}} "><span class="bi bi-youtube"></span></a>
              </li>
              <li>
                <a href="#"><span class="bi bi-google-play"></span></a>
              </li>
            </ul>
          </div>

          <div class="widget">
            <div class="footer-subscribe">
              <h3 class="widget-heading">S'abonner à la newsletter</h3>
              <form action="forms/newsletter.php" method="post" class="php-email-form">
                <div class="mb-2">
                  <input type="text" class="form-control" name="email" placeholder="Enter your email">

                  <button type="submit" class="btn btn-link">
                    <span class="bi bi-arrow-right"></span>
                  </button>
                </div>
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">
                  Your subscription request has been sent. Thank you!
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <div class="copyright d-flex flex-column flex-md-row align-items-center justify-content-md-between">
        <p>© <span>Copyright</span> <strong class="px-1 sitename">FONDATION THERESE MENO</strong> <span>Tous droits réservés</span></p>
       
        <div class="credits">
            <!-- All the links in the footer should remain intact. -->
            <!-- You can delete the links only if you've purchased the pro version. -->
            <!-- Licensing information: https://bootstrapmade.com/license/ -->
            <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
            <a href="https://www.christianbetoko.dev"> Conçu par CB Dev</a>
          </div>
      </div>
    </div>
  </footer>
