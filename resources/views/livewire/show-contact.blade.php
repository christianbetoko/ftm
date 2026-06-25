<div class='contact-page'>
    <div class="page-title light-background">
        <div class="container">
          <h1>Contact</h1>
          <nav class="breadcrumbs">
            <ol>
              <li><a  href="{{route('accueil')}}">Accueil</a></li>
              <li class="current">Contact</li>
            </ol>
          </nav>
        </div>
      </div><!-- End Page Title -->


      <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container" >

          <div class="row gy-5 gx-lg-5">

            <div class="col-lg-4">

              <div class="info">
                <h3>Prendre contact</h3>
                <p>.</p>

                <div class="info-item d-flex">
                  <i class="bi bi-geo-alt flex-shrink-0"></i>
                  <div>
                    <h4>Adresse:</h4>
                   {!!$contact->address!!}
                  </div>
                </div><!-- End Info Item -->

                <div class="info-item d-flex">
                  <i class="bi bi-envelope flex-shrink-0"></i>
                  <div>
                    <h4>Email:</h4>
                    <p>{{$contact->email}}</p>
                  </div>
                </div><!-- End Info Item -->

                <div class="info-item d-flex">
                  <i class="bi bi-phone flex-shrink-0"></i>
                  <div>
                    <h4>Téléphone:</h4>
                    <p>{{$contact->phone}}</p>
                  </div>
                </div><!-- End Info Item -->

              </div>

            </div>

            <div class="col-lg-8">
              <form wire:submit.prevent='sendMessage()' role="form" class="php-email-form">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <input wire:model='newMessage.name' type="text" name="name" class="form-control @error('newMessage.name') is-invalid @enderror" id="name" placeholder="Votre Nom" >
                    @error('newMessage.name') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>
                  <div class="col-md-6 form-group mt-3 mt-md-0">
                    <input wire:model='newMessage.email' type="email" class="form-control @error('newMessage.email') is-invalid @enderror" name="email" id="email"  placeholder="Votre Email" >
                    @error('newMessage.email') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>
                </div>
                <div class="form-group mt-3">
                  <input wire:model='newMessage.subject'  type="text" class="form-control @error('newMessage.email') is-invalid @enderror" name="subject" id="subject" placeholder="Objet" >
                  @error('newMessage.subject') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="form-group mt-3">
                  <textarea wire:model='newMessage.message' class="form-control @error('newMessage.email') is-invalid @enderror" name="message" placeholder="Message" ></textarea>
                  @error('newMessage.message') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>

                <div class="text-center"><button type="submit">Envoyer</button></div>
              </form>
            </div><!-- End Contact Form -->

          </div>

        </div>

      </section><!-- /Contact Section -->
</div>
