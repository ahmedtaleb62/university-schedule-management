
<!DOCTYPE html>
<html lang="en">
  <head>
    <title>OneSchool &mdash; Website by Colorlib</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">


    <link href="https://fonts.googleapis.com/css?family=Muli:300,400,700,900" rel="stylesheet">
    <link rel="stylesheet" href="fonts/icomoon/style.css">

    <link rel="stylesheet" href="{{asset('frontend/css/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/jquery-ui.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/owl.carousel.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/owl.theme.default.min.css')}}">
    <link rel="stylesheet" href="{{asset('frontend/css/owl.theme.default.min.css')}}">

    <link rel="stylesheet" href="{{asset('frontend/css/jquery.fancybox.min.css')}}">

    <link rel="stylesheet" href="{{asset('frontend/css/bootstrap-datepicker.css')}}">

    <link rel="stylesheet" href="{{asset('frontend/fonts/flaticon/font/flaticon.css')}}">

    <link rel="stylesheet" href="{{asset('frontend/css/aos.css')}}">

    <link rel="stylesheet" href="{{asset('frontend/css/style.css')}}">



<style>
    /* تنسيقات Carousel */
.courses-carousel .item {
    padding: 10px;
}

.courses-carousel .course {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.courses-carousel .course:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* تنسيقات الأزرار */
.customPrevBtn, .customNextBtn {
    padding: 8px 20px;
    border-radius: 30px;
    font-weight: 600;
    transition: all 0.3s ease;
}

.customPrevBtn:hover, .customNextBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 10px rgba(0,0,0,0.2);
}
</style>



  </head>
  <body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">

  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>


    <header class="site-navbar py-4 js-sticky-header site-navbar-target" role="banner">

      <div class="container-fluid">
        <div class="d-flex align-items-center">
          <div class="site-logo mr-auto w-25"><a href="#home-section">PolyTéchnologies</a></div>

          <div class="mx-auto text-center">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu js-clone-nav mx-auto d-none d-lg-block  m-0 p-0">
                <li><a href="#home-section" class="nav-link">Home</a></li>
                <li><a href="#courses-section" class="nav-link">Matiéres</a></li>
                <li><a href="{{route('emplois')}}" class="nav-link">Emplois</a></li>
                <li><a href="#teachers-section" class="nav-link">Professeurs</a></li>
              </ul>
            </nav>
          </div>

          <div class="ml-auto w-25">
            <nav class="site-navigation position-relative text-right" role="navigation">
              <ul class="site-menu main-menu site-menu-dark js-clone-nav mr-auto d-none d-lg-block m-0 p-0">
                <li class="cta"><a href="#contact-section" class="nav-link"><span>Contact Us</span></a></li>
              </ul>
            </nav>
            <a href="#" class="d-inline-block d-lg-none site-menu-toggle js-menu-toggle text-black float-right"><span class="icon-menu h3"></span></a>
          </div>
        </div>
      </div>

    </header>

    <div class="intro-section" id="home-section">

      <div class="slide-1" style="background-image: url('{{asset('frontend/images/hero_1.jpg')}}');" data-stellar-background-ratio="0.5">
        <div class="container">
          <div class="row align-items-center">
            <div class="col-12">
              <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                  {{-- <h1  data-aos="fade-up" data-aos-delay="100">Learn From The Expert</h1>
                  <p class="mb-4"  data-aos="fade-up" data-aos-delay="200">Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime ipsa nulla sed quis rerum amet natus quas necessitatibus.</p>
                  <p data-aos="fade-up" data-aos-delay="300"><a href="#" class="btn btn-primary py-3 px-5 btn-pill">Admission Now</a></p> --}}

                  <h1 data-aos="fade-up" data-aos-delay="100">Apprenez des Experts en Technologie</h1>
                   <p class="mb-4" data-aos="fade-up" data-aos-delay="200">
                      Nos professeurs sont des experts reconnus dans leur domaine, combinant une expertise académique approfondie avec une expérience concrète dans l'industrie technologique.
                  </p>
                  <p data-aos="fade-up" data-aos-delay="300">
                  <a href="#" class="btn btn-primary py-3 px-5 btn-pill">Postuler Maintenant</a>
                  </p>

                </div>


                <div class="col-lg-5 ml-auto" data-aos="fade-up" data-aos-delay="500">
                    <form action="{{ route('enseignant.login') }}" method="POST" class="form-box">
                        @csrf
                        <h3 class="h4 text-black mb-4">Connexion Enseignant</h3>

                        {{-- Affichage des erreurs --}}
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        {{-- Numéro de téléphone --}}
                        <div class="form-group">
                            <input type="email" name="email" class="form-control"
                                   placeholder="Votre email"
                                   value="{{ old('email') }}" required>
                        </div>

                        {{-- Mot de passe --}}
                        <div class="form-group">
                            <input type="password" name="password" class="form-control"
                                   placeholder="Mot de passe" required>
                        </div>

                        {{-- Bouton de soumission --}}
                        <div class="form-group">
                            <input type="submit" class="btn btn-primary btn-pill" value="Se connecter">
                        </div>

                        {{-- Lien vers la création de compte --}}
                        <div class="text-center mt-4">
                            <p class="mb-0">Vous n'avez pas de compte?
                                <a href="{{ route('enseignant.register') }}" class="text-primary">Créer un compte</a>
                            </p>
                        </div>
                    </form>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>





    {{-- <div class="site-section courses-title" id="courses-section">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-lg-7 text-center" data-aos="fade-up" data-aos-delay="">
            <h2 class="section-title">Emplois de cours</h2>
          </div>
        </div>
      </div>
    </div>


    <div class="site-section courses-entry-wrap"  data-aos="fade-up" data-aos-delay="100">
      <div class="container">
        <div class="row">

          <div class="owl-carousel col-12 nonloop-block-14">

            <div class="container mt-5">
                <h2 class="text-center mb-5 text-primary">Liste des Matières et leurs Enseignants</h2>

                <div class="row">
                    @foreach ($matieres as $matiere)
                        <div class="col-lg-4 col-md-6 mb-4">
                            <div class="course bg-white h-100 align-self-stretch">
                                <figure class="m-0">
                                    <a href="course-single.html">
                                        <img src="{{ asset('images/img_4.jpg') }}" alt="Image" class="img-fluid">
                                    </a>
                                </figure>
                                <div class="course-inner-text py-4 px-4">
                                    <h3><a href="#">{{ $matiere->nom }}</a></h3>
                                    <p><strong>Enseignant:</strong> {{ $matiere->enseignant->nom ?? 'Inconnu' }}</p>
                                    <p><strong>Spécialité:</strong> {{ $matiere->specialite->nom ?? 'Non définie' }}</p>
                                </div>
                                <div class="d-flex border-top stats">
                                    <div class="py-3 px-4">
                                        <span class="icon-users"></span> 2,193 students
                                    </div>
                                    <div class="py-3 px-4 w-25 ml-auto border-left">
                                        <span class="icon-chat"></span> 2
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>









          </div>



        </div>
        <div class="row justify-content-center">
          <div class="col-7 text-center">
            <button class="customPrevBtn btn btn-primary m-1">Prev</button>
            <button class="customNextBtn btn btn-primary m-1">Next</button>
          </div>
        </div>
      </div>
    </div> --}}

    <div class="site-section courses-title" id="courses-section">
        <div class="container">
            <div class="row mb-5 justify-content-center">
                <div class="col-lg-7 text-center" data-aos="fade-up" data-aos-delay="">
                    <h2 class="section-title">Nos Matiéres</h2>
                </div>
            </div>
        </div>
    </div>

    <div class="site-section courses-entry-wrap" data-aos="fade-up" data-aos-delay="100">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="owl-carousel owl-theme courses-carousel">
                        @foreach ($matieres as $matiere)
                        <div class="item">
                            <div class="course bg-white h-100 align-self-stretch">
                                <figure class="m-0">

                                </figure>
                                <div class="course-inner-text py-4 px-4">
                                    <h3><a href="#">{{ $matiere->nom }}</a></h3>
                                    <p><strong>Enseignant:</strong> {{ $matiere->enseignant->nom ?? 'Inconnu' }}</p>
                                    <p><strong>Spécialité:</strong> {{ $matiere->specialite->nom ?? 'Non définie' }}</p>
                                </div>
                                <div class="d-flex border-top stats">
                                    <div class="py-3 px-4"><span class="icon-users"></span> 2,193 students</div>
                                    <div class="py-3 px-4 w-25 ml-auto border-left"><span class="icon-chat"></span> 2</div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="row justify-content-center mt-4">
                <div class="col-7 text-center">
                    <button class="customPrevBtn btn btn-primary m-1">Précédent</button>
                    <button class="customNextBtn btn btn-primary m-1">Suivant</button>
                </div>
            </div>
        </div>
    </div>







    <div class="site-section" id="programs-section">
        <div class="container">
          <div class="row mb-5 justify-content-center">
            <div class="col-lg-7 text-center"  data-aos="fade-up" data-aos-delay="">
              <h2 class="section-title">Nos Programmes Académiques</h2>
              <p>Notre université privée offre une vision éducative avancée axée sur la technologie et l'innovation, formant une nouvelle génération de leaders et d'innovateurs dans les domaines technologiques modernes.</p>
            </div>
          </div>
          <div class="row mb-5 align-items-center">
            <div class="col-lg-7 mb-5" data-aos="fade-up" data-aos-delay="100">
              <img src="{{asset('frontend/images/undraw_youtube_tutorial.svg')}}" alt="Image" class="img-fluid">
            </div>
            <div class="col-lg-4 ml-auto" data-aos="fade-up" data-aos-delay="200">
              <h2 class="text-black mb-4">L'Excellence en Éducation Technologique</h2>
              <p class="mb-4">Notre université se distingue par son approche pratique et ses programmes conçus pour répondre aux besoins du marché technologique en constante évolution.</p>

              <div class="d-flex align-items-center custom-icon-wrap mb-3">
                <span class="custom-icon-inner mr-3"><span class="icon icon-graduation-cap"></span></span>
                <div><h3 class="m-0">+5,000 Diplômés Annuels</h3></div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap">
                <span class="custom-icon-inner mr-3"><span class="icon icon-university"></span></span>
                <div><h3 class="m-0">Partenariats avec 50 Entreprises Tech</h3></div>
              </div>
            </div>
          </div>

          <div class="row mb-5 align-items-center">
            <div class="col-lg-7 mb-5 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
              <img src="{{asset('frontend/images/undraw_teaching.svg')}}" alt="Image" class="img-fluid">
            </div>
            <div class="col-lg-4 mr-auto order-2 order-lg-1" data-aos="fade-up" data-aos-delay="200">
              <h2 class="text-black mb-4">Innovation Pédagogique</h2>
              <p class="mb-4">Nous combinons théorie et pratique grâce à des laboratoires high-tech, des projets concrets et une collaboration étroite avec l'industrie.</p>

              <div class="d-flex align-items-center custom-icon-wrap mb-3">
                <span class="custom-icon-inner mr-3"><span class="icon icon-flask"></span></span>
                <div><h3 class="m-0">15 Laboratoires Spécialisés</h3></div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap">
                <span class="custom-icon-inner mr-3"><span class="icon icon-code"></span></span>
                <div><h3 class="m-0">100% des Programmes en Technologie</h3></div>
              </div>
            </div>
          </div>

          <div class="row mb-5 align-items-center">
            <div class="col-lg-7 mb-5" data-aos="fade-up" data-aos-delay="100">
              <img src="{{asset('frontend/images/undraw_teacher.svg')}}" alt="Image" class="img-fluid">
            </div>
            <div class="col-lg-4 ml-auto" data-aos="fade-up" data-aos-delay="200">
              <h2 class="text-black mb-4">Orientation Professionnelle</h2>
              <p class="mb-4">Nos programmes sont conçus en collaboration avec des experts de l'industrie pour garantir l'employabilité de nos diplômés.</p>

              <div class="d-flex align-items-center custom-icon-wrap mb-3">
                <span class="custom-icon-inner mr-3"><span class="icon icon-briefcase"></span></span>
                <div><h3 class="m-0">92% d'Insertion Professionnelle</h3></div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap">
                <span class="custom-icon-inner mr-3"><span class="icon icon-rocket"></span></span>
                <div><h3 class="m-0">Incubateur de Startups Technologiques</h3></div>
              </div>
            </div>
          </div>
        </div>
      </div>

    {{-- <div class="site-section" id="programs-section">
      <div class="container">
        <div class="row mb-5 justify-content-center">
          <div class="col-lg-7 text-center"  data-aos="fade-up" data-aos-delay="">
            <h2 class="section-title">Our Programs</h2>
            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Magnam repellat aut neque! Doloribus sunt non aut reiciendis, vel recusandae obcaecati hic dicta repudiandae in quas quibusdam ullam, illum sed veniam!</p>
          </div>
        </div>
        <div class="row mb-5 align-items-center">
          <div class="col-lg-7 mb-5" data-aos="fade-up" data-aos-delay="100">
            <img src="images/undraw_youtube_tutorial.svg" alt="Image" class="img-fluid">
          </div>
          <div class="col-lg-4 ml-auto" data-aos="fade-up" data-aos-delay="200">
            <h2 class="text-black mb-4">We Are Excellent In Education</h2>
            <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Rem maxime nam porro possimus fugiat quo molestiae illo.</p>

            <div class="d-flex align-items-center custom-icon-wrap mb-3">
              <span class="custom-icon-inner mr-3"><span class="icon icon-graduation-cap"></span></span>
              <div><h3 class="m-0">22,931 Yearly Graduates</h3></div>
            </div>

            <div class="d-flex align-items-center custom-icon-wrap">
              <span class="custom-icon-inner mr-3"><span class="icon icon-university"></span></span>
              <div><h3 class="m-0">150 Universities Worldwide</h3></div>
            </div>

          </div>
        </div>

        <div class="row mb-5 align-items-center">
          <div class="col-lg-7 mb-5 order-1 order-lg-2" data-aos="fade-up" data-aos-delay="100">
            <img src="images/undraw_teaching.svg" alt="Image" class="img-fluid">
          </div>
          <div class="col-lg-4 mr-auto order-2 order-lg-1" data-aos="fade-up" data-aos-delay="200">
            <h2 class="text-black mb-4">Strive for Excellent</h2>
            <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Rem maxime nam porro possimus fugiat quo molestiae illo.</p>

            <div class="d-flex align-items-center custom-icon-wrap mb-3">
              <span class="custom-icon-inner mr-3"><span class="icon icon-graduation-cap"></span></span>
              <div><h3 class="m-0">22,931 Yearly Graduates</h3></div>
            </div>

            <div class="d-flex align-items-center custom-icon-wrap">
              <span class="custom-icon-inner mr-3"><span class="icon icon-university"></span></span>
              <div><h3 class="m-0">150 Universities Worldwide</h3></div>
            </div>

          </div>
        </div>

        <div class="row mb-5 align-items-center">
          <div class="col-lg-7 mb-5" data-aos="fade-up" data-aos-delay="100">
            <img src="images/undraw_teacher.svg" alt="Image" class="img-fluid">
          </div>
          <div class="col-lg-4 ml-auto" data-aos="fade-up" data-aos-delay="200">
            <h2 class="text-black mb-4">Education is life</h2>
            <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Rem maxime nam porro possimus fugiat quo molestiae illo.</p>

            <div class="d-flex align-items-center custom-icon-wrap mb-3">
              <span class="custom-icon-inner mr-3"><span class="icon icon-graduation-cap"></span></span>
              <div><h3 class="m-0">22,931 Yearly Graduates</h3></div>
            </div>

            <div class="d-flex align-items-center custom-icon-wrap">
              <span class="custom-icon-inner mr-3"><span class="icon icon-university"></span></span>
              <div><h3 class="m-0">150 Universities Worldwide</h3></div>
            </div>

          </div>
        </div>

      </div>
    </div> --}}

    <div class="site-section" id="teachers-section">
        <div class="container">
          <div class="row mb-5 justify-content-center">
            <div class="col-lg-7 mb-5 text-center" data-aos="fade-up" data-aos-delay="">
              <h2 class="section-title">Nos Experts Académiques</h2>
              <p class="mb-5">Rencontrez notre équipe pédagogique composée d'experts reconnus dans leurs domaines, alliant excellence académique et expérience terrain dans les technologies de pointe.</p>
            </div>
          </div>

          <div class="row">
            <!-- Enseignant 1 -->
            {{-- <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
              <div class="teacher text-center">
                <img src="{{asset('frontend/images/person_1.jpg')}}" alt="Expert en IA" class="img-fluid w-50 rounded-circle mx-auto mb-4">
                <div class="py-2">
                  <h3 class="text-black">Dr. Ahmed Khan</h3>
                  <p class="position">Expert en Intelligence Artificielle</p>
                  <p>Ancien chercheur chez Google AI, spécialiste en machine learning avec 15 ans d'expérience dans le développement d'algorithmes intelligents.</p>
                  <div class="social-icons mt-3">
                    <a href="#" class="p-2"><span class="icon-linkedin"></span></a>
                    <a href="#" class="p-2"><span class="icon-github"></span></a>
                  </div>
                </div>
              </div>
            </div> --}}

            <!-- Enseignant 2 -->
            {{-- <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
              <div class="teacher text-center">
                <img src="{{asset('frontend/images/person_2.jpg')}}" alt="Expert Cybersécurité" class="img-fluid w-50 rounded-circle mx-auto mb-4">
                <div class="py-2">
                  <h3 class="text-black">Prof. Sophie Martin</h3>
                  <p class="position">Spécialiste en Cybersécurité</p>
                  <p>Consultante pour l'ANSSI, architecte de solutions de sécurité pour les systèmes critiques et auteure de plusieurs brevets en cryptographie.</p>
                  <div class="social-icons mt-3">
                    <a href="#" class="p-2"><span class="icon-twitter"></span></a>
                    <a href="#" class="p-2"><span class="icon-globe"></span></a>
                  </div>
                </div>
              </div>
            </div> --}}


        <!-- Section des enseignants -->

    @foreach($enseignants as $enseignant)
    <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="teacher text-center">
            @if($enseignant->photo)
                <img src="{{ asset('storage/'.$enseignant->photo) }}" alt="Enseignant {{ $enseignant->nom }}" class="img-fluid w-50 rounded-circle mx-auto mb-4">
            @else
                <img src="{{asset('frontend/images/OIP (16).jpeg')}}" alt="Enseignant {{ $enseignant->nom }}" class="img-fluid w-50 rounded-circle mx-auto mb-4">
            @endif

            <div class="py-2">
                <h3 class="text-black">{{ $enseignant->titre }} {{ $enseignant->nom }}</h3>
                <p class="position">{{ $enseignant->specialite }}</p>

                <div class="matieres-enseignees">
                    @if($enseignant->matieres->count() > 0)
                        <p>Matières enseignées :</p>
                        <ul class="list-unstyled">
                            @foreach($enseignant->matieres as $matiere)
                                <li>{{ $matiere->nom }}</li>
                            @endforeach
                        </ul>

                        @else
                        <p>Aucun matiére</p>
                    @endif
                </div>

                <div class="social-icons mt-3">
                    @if($enseignant->twitter)
                        <a href="{{ $enseignant->twitter }}" class="p-2"><span class="icon-twitter"></span></a>
                    @endif
                    @if($enseignant->website)
                        <a href="{{ $enseignant->website }}" class="p-2"><span class="icon-globe"></span></a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    @endforeach



            <!-- Enseignant 3 -->
            {{-- <div class="col-md-6 col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
              <div class="teacher text-center">
                <img src="{{asset('frontend/images/person_3.jpg')}}" alt="Expert IoT" class="img-fluid w-50 rounded-circle mx-auto mb-4">
                <div class="py-2">
                  <h3 class="text-black">Dr. Youssef Alami</h3>
                  <p class="position">Expert en IoT et Cloud Computing</p>
                  <p>Pionnier des villes intelligentes au Maroc, fondateur d'une startup en IoT acquise par Oracle et mentor pour jeunes entrepreneurs tech.</p>
                  <div class="social-icons mt-3">
                    <a href="#" class="p-2"><span class="icon-medium"></span></a>
                    <a href="#" class="p-2"><span class="icon-youtube"></span></a>
                  </div>
                </div>
              </div>
            </div> --}}


          </div>

          <!-- Bouton Voir Plus -->
          <div class="row mt-5" data-aos="fade-up" data-aos-delay="400">
            <div class="col-12 text-center">
              <a href="#" class="btn btn-primary btn-lg px-5 py-3">Découvrir Tous Nos Experts</a>
            </div>
          </div>
        </div>
      </div>

    <div class="site-section bg-image overlay" style="background-image: url('{{asset('frontend/images/hero_1.jpg')}}');">
      <div class="container">
        <div class="row justify-content-center align-items-center">
          <div class="col-md-8 text-center testimony">
            <img src="{{asset('frontend/images/person_4.jpg')}}" alt="Image" class="img-fluid w-25 mb-4 rounded-circle">
            <h3 class="mb-4">
                "Nous ne prétendons pas être les meilleurs, mais nous faisons incontestablement partie de l'élite éducative."
            </h3>
            <blockquote>
              <p>&ldquo; "Avec plus de 2 000 diplômés (filles et garçons) venant des quatre coins du monde, tout porte à croire que nous sommes parmi les meilleurs." &rdquo;</p>
            </blockquote>
          </div>
        </div>
      </div>
    </div>

    <div class="site-section pb-0">

      <div class="future-blobs">
        <div class="blob_2">
          <img src="{{asset('frontend/images/blob_2.svg')}}" alt="Image">
        </div>
        <div class="blob_1">
          <img src="{{asset('frontend/images/blob_1.svg')}}" alt="Image">
        </div>
      </div>
      {{-- <div class="container">
        <div class="row mb-5 justify-content-center" data-aos="fade-up" data-aos-delay="">
          <div class="col-lg-7 text-center">
            <h2 class="section-title">Why Choose Us</h2>
          </div>
        </div>
        <div class="row">
          <div class="col-lg-4 ml-auto align-self-start"  data-aos="fade-up" data-aos-delay="100">

            <div class="p-4 rounded bg-white why-choose-us-box">

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                <div class="mr-3"><span class="custom-icon-inner"><span class="icon icon-graduation-cap"></span></span></div>
                <div><h3 class="m-0">22,931 Yearly Graduates</h3></div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                <div class="mr-3"><span class="custom-icon-inner"><span class="icon icon-university"></span></span></div>
                <div><h3 class="m-0">150 Universities Worldwide</h3></div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                <div class="mr-3"><span class="custom-icon-inner"><span class="icon icon-graduation-cap"></span></span></div>
                <div><h3 class="m-0">Top Professionals in The World</h3></div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                <div class="mr-3"><span class="custom-icon-inner"><span class="icon icon-university"></span></span></div>
                <div><h3 class="m-0">Expand Your Knowledge</h3></div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-3">
                <div class="mr-3"><span class="custom-icon-inner"><span class="icon icon-graduation-cap"></span></span></div>
                <div><h3 class="m-0">Best Online Teaching Assistant Courses</h3></div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light">
                <div class="mr-3"><span class="custom-icon-inner"><span class="icon icon-university"></span></span></div>
                <div><h3 class="m-0">Best Teachers</h3></div>
              </div>

            </div>


          </div>
          <div class="col-lg-7 align-self-end"  data-aos="fade-left" data-aos-delay="200">
            <img src="{{asset('frontend/images/person_transparent.png')}}" alt="Image" class="img-fluid">
          </div>
        </div>
      </div> --}}

      <div class="container">
        <div class="row mb-5 justify-content-center" data-aos="fade-up" data-aos-delay="">
          <div class="col-lg-7 text-center">
            <h2 class="section-title">Pourquoi Nous Choisir</h2>
            <p class="lead">L'excellence technologique au service de votre avenir professionnel</p>
          </div>
        </div>

        <div class="row align-items-center">
          <!-- Points forts -->
          <div class="col-lg-5 ml-auto align-self-start" data-aos="fade-up" data-aos-delay="100">
            <div class="p-4 rounded bg-white why-choose-us-box shadow-sm">

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-4">
                <div class="mr-3"><span class="custom-icon-inner text-primary"><span class="icon icon-code"></span></span></div>
                <div>
                  <h3 class="m-0">Programmes à la Pointe</h3>
                  <p class="text-muted mb-0">Cursus constamment actualisés pour suivre les dernières innovations technologiques</p>
                </div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-4">
                <div class="mr-3"><span class="custom-icon-inner text-primary"><span class="icon icon-briefcase"></span></span></div>
                <div>
                  <h3 class="m-0">92% d'Insertion Professionnelle</h3>
                  <p class="text-muted mb-0">Nos diplômés trouvent un emploi dans les 6 mois après l'obtention de leur diplôme</p>
                </div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-4">
                <div class="mr-3"><span class="custom-icon-inner text-primary"><span class="icon icon-flask"></span></span></div>
                <div>
                  <h3 class="m-0">Infrastructures High-Tech</h3>
                  <p class="text-muted mb-0">15 laboratoires spécialisés (IA, IoT, Cybersécurité...) à votre disposition</p>
                </div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-4">
                <div class="mr-3"><span class="custom-icon-inner text-primary"><span class="icon icon-people"></span></span></div>
                <div>
                  <h3 class="m-0">Experts du Secteur</h3>
                  <p class="text-muted mb-0">Enseignants issus des plus grandes entreprises technologiques</p>
                </div>
              </div>

              <div class="d-flex align-items-center custom-icon-wrap custom-icon-light mb-4">
                <div class="mr-3"><span class="custom-icon-inner text-primary"><span class="icon icon-rocket"></span></span></div>
                <div>
                  <h3 class="m-0">Incubateur de Startups</h3>
                  <p class="text-muted mb-0">Accompagnement pour transformer vos projets en entreprises viables</p>
                </div>
              </div>

              <div class="text-center mt-4">
                <a href="#" class="btn btn-primary btn-lg px-4">Demander une Brochure</a>
              </div>
            </div>
          </div>

          <!-- Image -->
          <div class="col-lg-7 align-self-end" data-aos="fade-left" data-aos-delay="200">
            <img src="{{asset('frontend/images/person_transparent.png')}}" alt="Étudiant en technologie" class="img-fluid">
          </div>
        </div>
      </div>

    </div>




    <div class="site-section bg-light" id="contact-section">
        <div class="container">
          <div class="row justify-content-center">
            <div class="col-lg-8">
              <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="section-title">Contactez Notre Équipe</h2>
                <p class="lead">Vous avez des questions sur nos formations technologiques ? Notre équipe vous répond sous 24h.</p>
              </div>

              {{-- <form method="post" data-aos="fade-up" data-aos-delay="100" class="bg-white p-5 rounded shadow-sm">
                <!-- Ligne Nom/Prénom -->
                <div class="form-row">
                  <div class="form-group col-md-6 mb-4">
                    <label for="prenom" class="font-weight-bold">Prénom <span class="text-danger">*</span></label>
                    <input type="text" class="form-control py-3" id="prenom" placeholder="Votre prénom" required>
                  </div>
                  <div class="form-group col-md-6 mb-4">
                    <label for="nom" class="font-weight-bold">Nom <span class="text-danger">*</span></label>
                    <input type="text" class="form-control py-3" id="nom" placeholder="Votre nom" required>
                  </div>
                </div>

                <!-- Email et Téléphone -->
                <div class="form-row">
                  <div class="form-group col-md-6 mb-4">
                    <label for="email" class="font-weight-bold">Email <span class="text-danger">*</span></label>
                    <input type="email" class="form-control py-3" id="email" placeholder="exemple@email.com" required>
                  </div>
                  <div class="form-group col-md-6 mb-4">
                    <label for="telephone" class="font-weight-bold">Téléphone</label>
                    <input type="tel" class="form-control py-3" id="telephone" placeholder="06 12 34 56 78">
                  </div>
                </div>

                <!-- Sujet -->
                <div class="form-group mb-4">
                  <label for="sujet" class="font-weight-bold">Sujet <span class="text-danger">*</span></label>
                  <select class="form-control py-3" id="sujet" required>
                    <option value="" disabled selected>Choisissez un sujet</option>
                    <option>Admission et inscription</option>
                    <option>Programmes de formation</option>
                    <option>Partenariats entreprises</option>
                    <option>Autre question</option>
                  </select>
                </div>

                <!-- Message -->
                <div class="form-group mb-5">
                  <label for="message" class="font-weight-bold">Votre message <span class="text-danger">*</span></label>
                  <textarea class="form-control py-3" id="message" rows="6" placeholder="Décrivez votre demande en détail..." required></textarea>
                </div>

                <!-- Bouton + RGPD -->
                <div class="form-row align-items-center">
                  <div class="form-group col-md-6 mb-md-0">
                    <button type="submit" class="btn btn-primary btn-lg btn-block py-3 px-4">
                      <span class="icon-paper-plane mr-2"></span>Envoyer le message
                    </button>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" id="rgpd" required>
                      <label class="custom-control-label small" for="rgpd">
                        J'accepte la politique de confidentialité et le traitement de mes données
                      </label>
                    </div>
                  </div>
                </div>
              </form> --}}


              <form method="POST" action="{{ route('contact.submit') }}" data-aos="fade-up" data-aos-delay="100" class="bg-white p-5 rounded shadow-sm">
                @csrf

                <!-- Ligne Nom/Prénom -->
                <div class="form-row">
                    <div class="form-group col-md-6 mb-4">
                        <label for="prenom" class="font-weight-bold">Prénom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-3" id="prenom" name="prenom"
                               placeholder="Votre prénom" value="{{ old('prenom') }}" required>
                        @error('prenom')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group col-md-6 mb-4">
                        <label for="nom" class="font-weight-bold">Nom <span class="text-danger">*</span></label>
                        <input type="text" class="form-control py-3" id="nom" name="nom"
                               placeholder="Votre nom" value="{{ old('nom') }}" required>
                        @error('nom')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Email et Téléphone -->
                <div class="form-row">
                    <div class="form-group col-md-6 mb-4">
                        <label for="email" class="font-weight-bold">Email <span class="text-danger">*</span></label>
                        <input type="email" class="form-control py-3" id="email" name="email"
                               placeholder="exemple@email.com" value="{{ old('email') }}" required>
                        @error('email')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group col-md-6 mb-4">
                        <label for="telephone" class="font-weight-bold">Téléphone</label>
                        <input type="tel" class="form-control py-3" id="telephone" name="telephone"
                               placeholder="06 12 34 56 78" value="{{ old('telephone') }}">
                        @error('telephone')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>

                <!-- Sujet -->
                <div class="form-group mb-4">
                    <label for="sujet" class="font-weight-bold">Sujet <span class="text-danger">*</span></label>
                    <select class="form-control py-3" id="sujet" name="sujet" required>
                        <option value="" disabled selected>Choisissez un sujet</option>
                        <option value="Admission et inscription" {{ old('sujet') == 'Admission et inscription' ? 'selected' : '' }}>Admission et inscription</option>
                        <option value="Programmes de formation" {{ old('sujet') == 'Programmes de formation' ? 'selected' : '' }}>Programmes de formation</option>
                        <option value="Partenariats entreprises" {{ old('sujet') == 'Partenariats entreprises' ? 'selected' : '' }}>Partenariats entreprises</option>
                        <option value="Autre question" {{ old('sujet') == 'Autre question' ? 'selected' : '' }}>Autre question</option>
                    </select>
                    @error('sujet')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <!-- Message -->
                <div class="form-group mb-5">
                    <label for="message" class="font-weight-bold">Votre message <span class="text-danger">*</span></label>
                    <textarea class="form-control py-3" id="message" name="message" rows="6"
                              placeholder="Décrivez votre demande en détail..." required>{{ old('message') }}</textarea>
                    @error('message')<div class="text-danger small">{{ $message }}</div>@enderror
                </div>

                <!-- Bouton + RGPD -->
                <div class="form-row align-items-center">
                    <div class="form-group col-md-6 mb-md-0">
                        <button type="submit" class="btn btn-primary btn-lg btn-block py-3 px-4">
                            <span class="icon-paper-plane mr-2"></span>Envoyer le message
                        </button>
                    </div>
                    <div class="form-group col-md-6">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" id="rgpd" name="rgpd"
                                   {{ old('rgpd') ? 'checked' : '' }} required>
                            <label class="custom-control-label small" for="rgpd">
                                J'accepte la politique de confidentialité et le traitement de mes données
                            </label>
                        </div>
                        @error('rgpd')<div class="text-danger small">{{ $message }}</div>@enderror
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success mt-4">
                        {{ session('success') }}
                    </div>
                @endif
            </form>

              <!-- Coordonnées alternatives -->
              <div class="row mt-5 text-center" data-aos="fade-up" data-aos-delay="200">
                <div class="col-md-4 mb-4 mb-md-0">
                  <div class="bg-white p-4 rounded">
                    <span class="icon-phone3 text-primary h1 d-block mb-3"></span>
                    <h3>Téléphone</h3>
                    <p><a href="tel:+33123456789">+222 43596774</a></p>
                  </div>
                </div>
                <div class="col-md-4 mb-4 mb-md-0">
                  <div class="bg-white p-4 rounded">
                    <span class="icon-envelope text-primary h1 d-block mb-3"></span>
                    <h3>Email</h3>
                    <p><a href="mailto:contact@untech.fr">elhassane@gmail.com</a></p>
                  </div>
                </div>
                <div class="col-md-4">
                  <div class="bg-white p-4 rounded">
                    <span class="icon-map-marker text-primary h1 d-block mb-3"></span>
                    <h3>Adresse</h3>
                    <p>BMD Rue 2</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>





    {{-- <div class="site-section bg-light" id="contact-section">
      <div class="container">

        <div class="row justify-content-center">
          <div class="col-md-7">



            <h2 class="section-title mb-3">Message Us</h2>
            <p class="mb-5">Natus totam voluptatibus animi aspernatur ducimus quas obcaecati mollitia quibusdam temporibus culpa dolore molestias blanditiis consequuntur sunt nisi.</p>

            <form method="post" data-aos="fade">
              <div class="form-group row">
                <div class="col-md-6 mb-3 mb-lg-0">
                  <input type="text" class="form-control" placeholder="First name">
                </div>
                <div class="col-md-6">
                  <input type="text" class="form-control" placeholder="Last name">
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-12">
                  <input type="text" class="form-control" placeholder="Subject">
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-12">
                  <input type="email" class="form-control" placeholder="Email">
                </div>
              </div>
              <div class="form-group row">
                <div class="col-md-12">
                  <textarea class="form-control" id="" cols="30" rows="10" placeholder="Write your message here."></textarea>
                </div>
              </div>

              <div class="form-group row">
                <div class="col-md-6">

                  <input type="submit" class="btn btn-primary py-3 px-5 btn-block btn-pill" value="Send Message">
                </div>
              </div>

            </form>
          </div>
        </div>
      </div>
    </div> --}}


    <footer class="footer-section bg-white">
      <div class="container">
        <div class="row">
          <div class="col-md-4">
            <h3>PolyTéchnologies</h3>
            <p class="small">
                Établissement d'enseignement supérieur
                 innovant, engagé dans l'excellence académique et
                 le développement personnel des étudiants.
                </p>
          </div>

          <div class="col-md-3 ml-auto">
            <h3>Links</h3>
            <ul class="list-unstyled footer-links">
              <li><a href="#home-section">Home</a></li>
              <li><a href="#courses-section">Matieres</a></li>
              <li><a href="{{route('emplois')}}">Emplois</a></li>
              <li><a href="#teachers-section">Professeurs</a></li>
            </ul>
          </div>
{{--
          <div class="col-md-4">
            <h3>Subscribe</h3>
            <p></p>
            <form action="#" class="footer-subscribe">
              <div class="d-flex mb-5">
                <input type="text" class="form-control rounded-0" placeholder="Email">
                <input type="submit" class="btn btn-primary rounded-0" value="Subscribe">
              </div>
            </form>
          </div> --}}

        </div>

        <div class="row pt-5 mt-5 text-center">
          <div class="col-md-12">
            <div class="border-top pt-5">
            <p>
        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
        Copyright &copy;<script>document.write(new Date().getFullYear());</script> All rights reserved | université PolyTéchnologies <i class="icon-heart" aria-hidden="true"></i> by <a href="https://colorlib.com" target="_blank" >la directeur elhacene</a>
        <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
      </p>
            </div>
          </div>

        </div>
      </div>
    </footer>



  </div> <!-- .site-wrap -->

  <script src="{{asset('frontend/js/jquery-3.3.1.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery-migrate-3.0.1.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery-ui.js')}}"></script>
  <script src="{{asset('frontend/js/popper.min.js')}}"></script>
  <script src="{{asset('frontend/js/bootstrap.min.js')}}"></script>
  <script src="{{asset('frontend/js/owl.carousel.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.stellar.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.countdown.min.js')}}"></script>
  <script src="{{asset('frontend/js/bootstrap-datepicker.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.easing.1.3.js')}}"></script>
  <script src="{{asset('frontend/js/aos.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.fancybox.min.js')}}"></script>
  <script src="{{asset('frontend/js/jquery.sticky.js')}}"></script>


  <script src="{{asset('frontend/js/main.js')}}"></script>


  <script>
    $(document).ready(function(){
    $('.courses-carousel').owlCarousel({
        loop: true,
        margin: 20,
        nav: false,
        dots: false,
        responsive: {
            0: {
                items: 1
            },
            600: {
                items: 2
            },
            1000: {
                items: 3
            }
        }
    });

    // الأزرار المخصصة للتنقل
    $('.customNextBtn').click(function() {
        $('.courses-carousel').trigger('next.owl.carousel');
    });

    $('.customPrevBtn').click(function() {
        $('.courses-carousel').trigger('prev.owl.carousel');
    });
});
  </script>

  </body>
</html>
