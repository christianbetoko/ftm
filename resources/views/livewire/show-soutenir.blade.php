<div class='contact-page'>
    <div class="page-title light-background">
        <div class="container">
          <h1>Soutenir</h1>
          <nav class="breadcrumbs">
            <ol>
              <li><a  href="{{route('accueil')}}">Accueil</a></li>
              <li class="current">Soutenir</li>
            </ol>
          </nav>
        </div>
      </div><!-- End Page Title -->


      <!-- Contact Section -->
    <section id="contact" class="contact section">

        <div class="container" >

          <div class="row gy-5 gx-lg-5">

            <div class="col-lg-12">
  <div class="info">
    <h3>Soutenir la fondation via mobile money</h3>
    <p>Vous pouvez soutenir la fondation en envoyant votre don via l'un des services Mobile Money suivants :</p>

    <div class="info-item d-flex align-items-center mb-3">
      <img src="{{asset('assets/img/airtelmoney.png')}}" height="50" width="50" alt="Airtel Money Logo"/>
      <div class="ms-3">
        <strong>Airtel Money:</strong> <a href="tel:+243998218005">+243 998 218 005</a>
      </div>
    </div><div class="info-item d-flex align-items-center mb-3">
      <img src="{{asset('assets/img/orangemoney.png')}}" height="50" width="50" alt="Orange Money Logo"/>
      <div class="ms-3">
        <strong>Orange Money:</strong> <a href="tel:+243855713711">+243 855 713 711</a>
      </div>
    </div><div class="info-item d-flex align-items-center mb-3">
      <img src="{{asset('assets/img/mpesa.png')}}" height="50" width="50" alt="M-Pesa Logo"/>
      <div class="ms-3">
        <strong>M-Pesa:</strong> <a href="tel:+243819982180">+243 819 982 180</a>
      </div>
    </div></div>
</div>

          {{--   <div class="col-lg-8">
              <form wire:submit.prevent='sendMessage()' role="form" class="php-email-form">
                <div class="row">
                  <div class="col-md-6 form-group">
                    <input wire:model='newMessage.name' type="text" name="name" class="form-control @error('newMessage.name') is-invalid @enderror" id="name" placeholder="Votre Nom" >
                    @error('newMessage.name') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-6 form-group">
                    <input wire:model='newMessage.prename' type="text" name="prename" class="form-control @error('newMessage.prename') is-invalid @enderror" id="prename" placeholder="Votre Prénom" >
                    @error('newMessage.prename') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>

                  <div class="col-md-12 form-group mt-3 mt-md-0">
                    <input wire:model='newMessage.email' type="email" class="form-control @error('newMessage.email') is-invalid @enderror" name="email" id="email"  placeholder="Votre Email" >
                    @error('newMessage.email') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-12 form-group mt-3 mt-md-0">
                    <select wire:model='newMessage.reseau' name="reseau" id="reseau"  class="form-control @error('newMessage.reseau') is-invalid @enderror">
<option value="">Sélectionner le réseau</option>
                        <option value="airtelmoney">Airtel Money</option>
                        <option value="mpesa">M-Pesa</option>
                        <option value="orangemoney">Orange Money</option>

                    </select>

                    @error('newMessage.reseau') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-12 form-group mt-3 mt-md-0">
                    <select wire:model='newMessage.devise' name="devise" id="devise"  class="form-control @error('newMessage.devise') is-invalid @enderror">
<option value="">Sélectionner la devise</option>
                        <option value="usd">USD</option>
                        <option value="cdf">CDF</option>


                    </select>

                    @error('newMessage.devise') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>
                <div class="col-md-12 form-group">
                  <input wire:model='newMessage.montant' type="text" name="montant" class="form-control @error('newMessage.montant') is-invalid @enderror" id="montant" placeholder="Montant" >
                  @error('newMessage.montant') <span class="error invalid-feedback">{{ $message }}</span> @enderror
              </div>
                <div class="col-md-12 form-group">
                    <input wire:model='newMessage.phone' type="text" name="phone" class="form-control @error('newMessage.phone') is-invalid @enderror" id="phone" placeholder="Votre Téléphone" >
                    @error('newMessage.phone') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div>


               {{--  <div class="form-group mt-3">
                  <input wire:model='newMessage.subject'  type="text" class="form-control @error('newMessage.email') is-invalid @enderror" name="subject" id="subject" placeholder="Objet" >
                  @error('newMessage.subject') <span class="error invalid-feedback">{{ $message }}</span> @enderror
                </div> --}}


               {{--  <div class="text-center"><button type="submit">Soutenir</button></div>
              </form>
            </div> --}}<!-- End Contact Form --> 

          </div>

        </div>

      </section><!-- /Contact Section -->
</div>
