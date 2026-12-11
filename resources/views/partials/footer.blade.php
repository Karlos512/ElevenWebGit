{{-- <footer id="footer" class="footer dark-background">

    <div class="container footer-top mt-5">
      <div class="row gy-4">

        <div class="col-lg-3 col-md-3 col-sm-3 footer-newsletter">
            <a href="{{ route('home') }}">
            <img src="{{ asset('images/home/logo3.png')}}" width="55%" alt="">
            </a>
            <p><h6>Creamos ideas que se sienten, <br>
                se comparten y se viven</h6></p>
        </div>

        <div class="col-lg-2 col-md-2 col-sm-2 footer-about">
            <P><strong>INFORMACIÓN</strong></P>
          <div class="footer-contact pt-3">
            @if (Route::currentRouteName() == "home")
                <a href="#about" class="mylink"><P>ABOUT US</P></a>
                <a href="{{ route('team-eleven') }}" class="mylink"><p>TEAM</p></a>
                <a href="{{ route('services-eleven') }}" class="mylink"><p>SERVICIOS</p></a>
                <a href="{{route('blog-eleven')}}" class="mylink"><P>BLOG/NEWS</P></a>
            @endif

            @if ((Route::currentRouteName() != "home" && Route::currentRouteName() != "login" && Route::currentRouteName() != "/") && Auth::guest())
                <a href="{{route('home')}}#about" class="mylink"><P>ABOUT US</P></a>
                <a href="{{ route('team-eleven') }}" class="mylink"><p>TEAM</p></a>
                <a href="{{ route('services-eleven') }}" class="mylink"><p>SERVICIOS</p></a>
                <a href="{{route('blog-eleven')}}" class="mylink"><P>BLOG/NEWS</P></a>
            @endif
          </div>

        </div>

        <div class="col-lg-7 col-md-7 col-sm-7">
            <div class="row" id="containersocial">
                <div class="col-lg-12 col-md-12" id="social">
                    <a href="https://www.linkedin.com/company/3738609/admin/page-posts/published/" target="_blank" class=""><img src="{{ asset('images/icons/in.png') }}" alt=""></a>
                    <a href="https://www.facebook.com/profile.php?id=100064003543933#" target="_blank" class=""><img src="{{ asset('images/icons/facebook.png') }}" alt=""></a>
                    <a href="https://www.instagram.com/itseleven.agency?igsh=c3B0djFlM3JsanNr&utm_source=qr" target="_blank"><img src="{{ asset('images/icons/instagram.png') }}" alt=""></a>
                    <a href="https://www.tiktok.com/@itseleven.agency?is_from_webapp=1&sender_device=pc" target="_blank" class=""><img src="{{ asset('images/icons/tiktok.png') }}" alt=""></a>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-4 col-md-4 col-sm-4">
                    <a data-bs-toggle="modal" data-bs-target="#ModalAvisoPrivacidad">AVISO DE PRIVACIDAD</a>
                </div>
                <div class="col-lg-5 col-md-5 col-sm-5">
                    <a data-bs-toggle="modal" data-bs-target="#ModalTerminosyCondiciones">TÉRMINOS Y CONDICIONES</a>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3" style="display: ruby;">
                   <img src="{{ asset('images/icons/telephone.svg') }}" alt=""> 5575906383
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <p>
                        Fernando Alencastre 130. Lomas Virreyes,
                        Lomas de Chapultepec IV Secc, Miguel
                        Hidalgo, CP. 11000, Ciudad de México, CDMX
                    </p>
                </div>
            </div>
            <div class="row mt-3 mb-5">

            </div>
        </div>


      </div>



    </div>
      <div>
        <div class="col-lg-12 col-md-12 col-sm-12" style="background-color:#FF4A00;height: 50px;">
        </div>
      </div>

  </footer>


  <footer id="footer-movil" class="bg-black text-white py-5">
    <div class="container px-4">

        <div class="text-center mb-4">
            <img src="{{ asset('images/home/logo3.png') }}" class="footer-logo d-block mx-auto mb-3" alt="Eleven Logo">
            <p class="footer-slogan">Creamos ideas que se sienten, comparten y se viven.</p>
        </div>

        <hr class="footer-divider mb-4">

        <div class="row g-3 mb-4">
            <div class="col-12 text-center">
                <span class="footer-section-title d-block mb-3">INFORMACIÓN</span>
                <nav class="footer-nav-links d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('home') }}#about">ABOUT US</a>
                    <a href="{{ route('team-eleven') }}">TEAM</a>
                    <a href="{{ route('services-eleven') }}">SERVICIOS</a>
                    <a href="{{ route('blog-eleven') }}">BLOG/NEWS</a>
                </nav>
            </div>
        </div>

        <hr class="footer-divider mb-4">

        <div class="text-center mb-4">
            <div class="footer-legal-links mb-3">
                <a href="#" data-bs-toggle="modal" data-bs-target="#ModalAvisoPrivacidad">AVISO DE PRIVACIDAD</a>
                <span class="mx-2 text-muted">•</span>
                <a href="#" data-bs-toggle="modal" data-bs-target="#ModalTerminosyCondiciones">TÉRMINOS Y CONDICIONES</a>
            </div>

            <a href="tel:5575906383" class="footer-phone d-inline-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('images/icons/telephone.svg') }}" width="18" alt="Teléfono">
                <span>5575906383</span>
            </a>
        </div>

        <div class="d-flex justify-content-center gap-4 mb-4 footer-socials">
            <a href="https://www.linkedin.com/company/3738609/admin/page-posts/published/" target="_blank">
                <img src="{{ asset('images/icons/in.png') }}" alt="LinkedIn">
            </a>
            <a href="https://www.facebook.com/profile.php?id=100064003543933#" target="_blank">
                <img src="{{ asset('images/icons/facebook.png') }}" alt="Facebook">
            </a>
            <a href="https://www.instagram.com/itseleven.agency?igsh=c3B0djFlM3JsanNr&utm_source=qr" target="_blank">
                <img src="{{ asset('images/icons/instagram.png') }}" alt="Instagram">
            </a>
            <a href="https://www.tiktok.com/@itseleven.agency?is_from_webapp=1&sender_device=pc" target="_blank">
                <img src="{{ asset('images/icons/tiktok.png') }}" alt="TikTok">
            </a>
        </div>

        <div class="text-center">
            <p class="footer-address">
                Fernando Alencastre 130. Lomas Virreyes, Lomas de Chapultepec IV Secc, Miguel Hidalgo, CP. 11000, CDMX.
            </p>
        </div>

    </div>

    <div class="footer-accent-strip mt-4"></div>
</footer> --}}


{{-- ----------------------------------------------------------------------------------------------------------------------------- --}}
<footer id="footer" class="footer dark-background">

    <div class="container footer-top mt-5">
      <div class="row gy-4">

        <div class="col-lg-3 col-md-3 col-sm-3 footer-newsletter">
            <a href="{{ route('home') }}">
            <img src="{{ asset('images/home/logo3.png')}}" width="55%" alt="">
            </a>
            <p><h6>Creamos ideas que se sienten, <br>
                se comparten y se viven</h6></p>
        </div>

        <div class="col-lg-2 col-md-2 col-sm-2 footer-about">
            <P><strong>INFORMACIÓN</strong></P>
          <div class="footer-contact pt-3">
            @if (Route::currentRouteName() == "home")
                <a href="#about" class="mylink"><P>ABOUT US</P></a>
                <a href="{{ route('team-eleven') }}" class="mylink"><p>TEAM</p></a>
                <a href="{{ route('services-eleven') }}" class="mylink"><p>SERVICIOS</p></a>
                <a href="{{route('blog-eleven')}}" class="mylink"><P>BLOG/NEWS</P></a>
            @endif

            @if ((Route::currentRouteName() != "home" && Route::currentRouteName() != "login" && Route::currentRouteName() != "/") && Auth::guest())
                <a href="{{route('home')}}#about" class="mylink"><P>ABOUT US</P></a>
                <a href="{{ route('team-eleven') }}" class="mylink"><p>TEAM</p></a>
                <a href="{{ route('services-eleven') }}" class="mylink"><p>SERVICIOS</p></a>
                <a href="{{route('blog-eleven')}}" class="mylink"><P>BLOG/NEWS</P></a>
            @endif
          </div>
        </div>

        <div class="col-lg-7 col-md-7 col-sm-7">
            <div class="row" id="containersocial">
                <div class="col-lg-12 col-md-12" id="social">
                    <a href="https://www.linkedin.com/company/3738609/admin/page-posts/published/" target="_blank"><img src="{{ asset('images/icons/in.png') }}" alt=""></a>
                    <a href="https://www.facebook.com/profile.php?id=100064003543933#" target="_blank"><img src="{{ asset('images/icons/facebook.png') }}" alt=""></a>
                    <a href="https://www.instagram.com/itseleven.agency?igsh=c3B0djFlM3JsanNr&utm_source=qr" target="_blank"><img src="{{ asset('images/icons/instagram.png') }}" alt=""></a>
                    <a href="https://www.tiktok.com/@itseleven.agency?is_from_webapp=1&sender_device=pc" target="_blank"><img src="{{ asset('images/icons/tiktok.png') }}" alt=""></a>
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-4 col-md-4 col-sm-4">
                    <a data-bs-toggle="modal" data-bs-target="#ModalAvisoPrivacidad">AVISO DE PRIVACIDAD</a>
                </div>
                <div class="col-lg-5 col-md-5 col-sm-5">
                    <a data-bs-toggle="modal" data-bs-target="#ModalTerminosyCondiciones">TÉRMINOS Y CONDICIONES</a>
                </div>
                <div class="col-lg-3 col-md-3 col-sm-3" style="display: ruby;">
                   <img src="{{ asset('images/icons/telephone.svg') }}" alt=""> 5575906383
                </div>
            </div>
            <div class="row mt-5">
                <div class="col-lg-12 col-md-12 col-sm-12">
                    <p>
                        Fernando Alencastre 130. Lomas Virreyes,
                        Lomas de Chapultepec IV Secc, Miguel
                        Hidalgo, CP. 11000, Ciudad de México, CDMX
                    </p>
                </div>
            </div>
        </div>

      </div>

      <!-- SECCIÓN DE CERTIFICACIONES / PARTNERS (TIRA CONTINUA) -->
    <div class="row border-top border-secondary border-opacity-25 pt-4 my-4 align-items-center">
        <div class="col-12 text-center mb-3">
            <span class="text-uppercase font-mono text-white-50" style="font-size: 0.75rem; letter-spacing: 1px;">
                Certificaciones & Partners
            </span>
        </div>

        <div class="col-12">
            <div class="marquee-wrapper">
                <div class="marquee-content">
                    @include('partials.partners')
                </div>
            </div>
        </div>
    </div>

    </div>

    <div>
      <div class="col-lg-12 col-md-12 col-sm-12" style="background-color:#FF4A00;height: 50px;">
      </div>
    </div>

  </footer>


  <footer id="footer-movil" class="bg-black text-white py-5">
    <div class="container px-4">

        <!-- Brand / Slogan -->
        <div class="text-center mb-4">
            <img src="{{ asset('images/home/logo3.png') }}" class="footer-logo d-block mx-auto mb-3" alt="Eleven Logo">
            <p class="footer-slogan">Creamos ideas que se sienten, comparten y se viven.</p>
        </div>

        <hr class="footer-divider mb-4">

        <!-- Enlaces de Navegación Principales -->
        <div class="row g-3 mb-4">
            <div class="col-12 text-center">
                <span class="footer-section-title d-block mb-3">INFORMACIÓN</span>
                <nav class="footer-nav-links d-flex flex-wrap justify-content-center gap-3">
                    <a href="{{ route('home') }}#about">ABOUT US</a>
                    <a href="{{ route('team-eleven') }}">TEAM</a>
                    <a href="{{ route('services-eleven') }}">SERVICIOS</a>
                    <a href="{{ route('blog-eleven') }}">BLOG/NEWS</a>
                </nav>
            </div>
        </div>

        <hr class="footer-divider mb-4">

        <!-- Legales y Contacto -->
        <div class="text-center mb-4">
            <div class="footer-legal-links mb-3">
                <a href="#" data-bs-toggle="modal" data-bs-target="#ModalAvisoPrivacidad">AVISO DE PRIVACIDAD</a>
                <span class="mx-2 text-muted">•</span>
                <a href="#" data-bs-toggle="modal" data-bs-target="#ModalTerminosyCondiciones">TÉRMINOS Y CONDICIONES</a>
            </div>

            <a href="tel:5575906383" class="footer-phone d-inline-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('images/icons/telephone.svg') }}" width="18" alt="Teléfono">
                <span>5575906383</span>
            </a>
        </div>

        <!-- Redes Sociales -->
        <div class="d-flex justify-content-center gap-4 mb-4 footer-socials">
            <a href="https://www.linkedin.com/company/3738609/admin/page-posts/published/" target="_blank">
                <img src="{{ asset('images/icons/in.png') }}" alt="LinkedIn">
            </a>
            <a href="https://www.facebook.com/profile.php?id=100064003543933#" target="_blank">
                <img src="{{ asset('images/icons/facebook.png') }}" alt="Facebook">
            </a>
            <a href="https://www.instagram.com/itseleven.agency?igsh=c3B0djFlM3JsanNr&utm_source=qr" target="_blank">
                <img src="{{ asset('images/icons/instagram.png') }}" alt="Instagram">
            </a>
            <a href="https://www.tiktok.com/@itseleven.agency?is_from_webapp=1&sender_device=pc" target="_blank">
                <img src="{{ asset('images/icons/tiktok.png') }}" alt="TikTok">
            </a>
        </div>

        <!-- SECCIÓN DE CERTIFICACIONES / PARTNERS (MÓVIL) -->
        <div class="row border-top border-secondary border-opacity-25 pt-4 my-4 align-items-center">
            <div class="col-12 text-center mb-3">
                <span class="text-uppercase font-mono text-white-50" style="font-size: 0.75rem; letter-spacing: 1px;">
                    Certificaciones & Partners
                </span>
            </div>

            <div class="col-12">
                <div class="marquee-wrapper">
                    <div class="marquee-content">
                        @include('partials.partners')
                    </div>
                </div>
            </div>
        </div>

        <!-- Dirección -->
        <div class="text-center">
            <p class="footer-address">
                Fernando Alencastre 130. Lomas Virreyes, Lomas de Chapultepec IV Secc, Miguel Hidalgo, CP. 11000, CDMX.
            </p>
        </div>

    </div>

    <!-- Franja Naranja / Accent Strip -->
    <div class="footer-accent-strip mt-4"></div>
</footer>
