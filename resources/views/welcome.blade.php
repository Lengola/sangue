<!DOCTYPE html>
<html lang="pt">

<head>
    <!-- Meta Obrigatórios -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- CSS Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.11.2/css/all.css">

    <!-- Fonte Nunito -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <!-- Animate CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <!-- CSS Local -->
    <link rel="stylesheet" type="text/css" href="/v/css/style.css">
    <link rel="stylesheet" type="text/css" href="/v/css/fonts.css">

    <!-- Ícone do Site -->
    <link rel="shortcut icon" href="/v/imgs/favicon.ico">

    <title>Sangue Para Salvar</title>
</head>

<body>

    <!-- Barra de Navegação -->
    <nav id="mainNavbar" class="navbar navbar-expand-lg navbar-light fixed-top py-0">
        <div class="container">
            <a href="/v/index.html" class="img-fluid navbar-brand"><img src="/v/imgs/nav-logo.png" class="img-hover" alt="Logo"></a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Alternar navegação">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="justify-content-end collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item pr-2">
                        <a href="{{ url('/') }}" class="nav-link">Início</a>
                    </li>
                    <li class="nav-item pr-2">
                        <a class="nav-link" href="{{ route('login') }}" >
                            Login
                        </a>
                        
                    </li>
                    <li class="nav-item pr-2">
                        <a href="{{ route('register') }}"  class="nav-link">Registrar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Introdução -->
    <section id="intro-slide">
        <div class="container mt-2">
            <h1 class="display-4 section-heading slide-heading mb-2 text-center">SANGUE PARA SALVAR</h1>
            <p class="slide-description text-center">Sangue Para Salvar ajuda pessoas que precisam de sangue, conectando-as com doadores online.</p>
            <div class="d-flex justify-content-center">
                <a href="{{ route('register') }}" class="mr-1 btn btn-lg btn-primary slide-btn">Registrar</a>
                <a href="{{ route('login') }}" class="ml-1 btn btn-lg btn-primary slide-btn">Login</a>
            </div>
        </div>
    </section>

    <!-- Serviços -->
    <section id="services" class="container">
        <div class="row justify-content-around">
            <div class="col-lg-1-5"></div>
            <div class="col-lg-9">
                <div class="row">
                    <div class=" col-md-4 my-2 my-md-0">
                        <div class="card">
                            <div class="mt-1 card-hover center">
                                <img src="/v/imgs/card1.png" class="wow animate__animated animate__slideInLeft card-img" alt="Precisa de Sangue">
                            </div>
                            <div class="card-body">
                                <h4 class="card-title mt-1 content-heading">PRECISA DE SANGUE</h4>
                                <p class="card-text content">Se você precisa de um doador, está no lugar certo. Ajudamos você a encontrar doadores.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 my-2 my-md-0">
                        <div class="card">
                            <div class="mt-1 card-hover center">
                                <img src="/v/imgs/card2.png" class="wow animate__animated animate__slideInUp card-img" alt="Encontrar Doador">
                            </div>
                            <div class="card-body">
                                <h4 class="card-title mt-1 content-heading">ENCONTRAR DOADOR</h4>
                                <p class="card-text content">Encontre doadores na sua área e faça pedidos de sangue facilmente.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-4 mb-5 mb-md-0 mt-2 mt-md-0">
                        <div class="card">
                            <div class="mt-1 card-hover center">
                                <img src="/v/imgs/card3.png" class="wow animate__animated animate__slideInRight card-img" alt="Salvar Vidas">
                            </div>
                            <div class="card-body">
                                <h4 class="card-title mt-1 content-heading">SALVE VIDAS</h4>
                                <p class="card-text content">Você pode salvar vidas doando sangue. Registre-se e ajude agora mesmo!</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-1-5"></div>
        </div>
    </section>

    <!-- Rodapé -->
    <footer id="contact-us">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-sm-5 center vertical-center">
                    <img src="/v/imgs/logo.png" class="footer-logo img-fluid img-hover" alt="Logo">
                </div>
                <div class="col-4 col-sm-2 center">
                    <ul>
                        <li><p><a href="/v/index.html">Início</a></p></li>
                        <li><p><a href="/v/login.html">Login</a></p></li>
                        <li><p><a href="/v/register.html">Registrar</a></p></li>
                    </ul>
                </div>
                <div class="col-8 col-sm-5 center">
                    <ul>
                        <li><p><i class="fab fa-instagram mr-2"></i><a href="#">sangueparasave</a></p></li>
                        <li><p><i class="fab fa-facebook mr-2"></i><a href="#">sangueparasave</a></p></li>
                        <li><p><i class="fab fa-twitter mr-2"></i><a href="#">sangueparasave</a></p></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

    <script src="/v/js/jquery.counterup.min.js" type="text/javascript"></script>
    <script src="/v/js/jquery.waypoints.min.js" type="text/javascript"></script>
    <script src="/v/js/wow.min.js" type="text/javascript"></script>

    <script>
        $(function() {
            $(document).scroll(function() {
                var $nav = $("#mainNavbar");
                $nav.toggleClass("scrolled", $(this).scrollTop() > $nav.height());
            });
        });
        $('.counter').counterUp({ delay: 10, time: 1000 });
        new WOW().init();
    </script>
</body>
</html>
