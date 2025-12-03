<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cafeteria web</title>
    <link rel="stylesheet" href="CSS/pagina.css">
    <link
    href="https://cdn.jsdelivr.net/npm/remixicon@4.3.0/fonts/remixicon.css"
    rel="stylesheet"
/>
</head>
<body>
    <header id="home">
        <nav class="navbar">
            <div class="logo">
                <img src="IMG/logi.png" alt="">
                <span>El Rincón del Aroma</span>
            </div>
            <ul class="nav_items" id="nav_links">
                <div class="item">
                    <li><a href="#home">Inicio</a></li>
                    <li><a href="#services">Servicios</a></li>
                    <li><a href="#about">Conocenos</a></li>
                    <li><a href="#contact">Contactanos</a></li>
                </div>
                
                <div>
                    <a href="PAGE/dashboard.php" class="btn">Pedidos</a>
                </div>

            </ul>

            <div class="nav_menu" id="menu_btn">
                <i class="ri-menu-line"></i>
            </div>
        </nav>
        <section class="main">

            <h2 class="heading_1">Tu pausa perfecta</h2>
            <h1 class="heading">Disfruta de<br>nuestros deliciosos sabores</h1>
            <div class="main_btn">
                <button class="btn btn1">explorar mas</button>
                <button class="btn btn2"><i class="ri-play-circle-line"></i>Mirar video</button>
            </div>
        </section>

    </header>
    <!-- ___________services -->
     <section class="sec services" id="services">

        <div class="head">
            <h3 class="heading_1">Nuestros servicios</h3>
            <h1 class="heading">El mejor sabor<span> en la taza</span> <br>Ordena ahora!</h1>
        </div>

        <div class="boxes">

            <div class="box">
                <img src="IMG/pic1.png" alt="">
                <h4>Fácil de pedir</h4>
                <p>Solo necesitas unos pocos pasos para disfrutar tu café favorito</p>
            </div>
            <div class="box">
                <img src="IMG/pic2.png" alt="">
                <h4>Entrega rápida</h4>
                <p>Tu café llega siempre a tiempo, recién preparado y con el mejor aroma</p>
            </div>
            <div class="box">
                <img src="IMG/delivery.png" alt="">
                <h4>Calidad garantizada</h4>
                <p>No solo servimos rápido, también te ofrecemos el mejor sabor y aroma en cada taza</p>
            </div>
        </div>
     </section>
     <!-- _________about -->
      <section class="sec about" id="about">

        <div class="head about_heading">
            <h3 class="heading_1">Sobre nosotros</h3>
            <h1 class="heading">Lo que <span>nuestros clientes</span> <br>dicen de nosotros</h1>
            <p class="para">
                En <strong>El Rincón del Aroma</strong> creemos que una buena taza de café puede transformar tu día. 
                Seleccionamos granos de la mejor calidad y los preparamos con pasión para ofrecerte sabores únicos. 
                Nuestros clientes disfrutan no solo del café, sino también del ambiente cálido, acogedor y lleno de aroma que nos caracteriza.
            </p>
        </div>

        <div class="about_box">

            <div class="box1">
                <img src="IMG/pic4.jpg" alt="">
                <div class="box1_text">
                    <p class="para1">“El mejor café que he probado, siempre recién hecho y con un aroma espectacular.”</p>
                    <button class="btn btn1">Explorar mas</button>
                </div>
            </div>
            <div class="box1">
                <img src="IMG/pic5.jpg" alt="">
                <div class="box1_text">
                    <p class="para1">“El ambiente es perfecto para relajarse o trabajar. Además, los postres son una delicia.”</p>
                    <button class="btn btn1">Explorar mas</button>
                </div>
            </div>
            <div class="box1">
                <img src="IMG/pic6.jpg" alt="">
                <div class="box1_text">
                    <p class="para1">“Excelente atención, el personal siempre amable y dispuesto a recomendarte el café ideal.”</p>
                    <button class="btn btn1">Explorar mas</button>
                </div>
            </div>
            <div class="box1">
                <img src="img/pic7.jpg" alt="">
                <div class="box1_text">
                    <p class="para1">“Sin duda, <strong>El Rincón del Aroma</strong> es mi lugar favorito. Cada visita es una experiencia deliciosa.”</p>
                    <button class="btn btn1">Explorar mas</button>
                </div>
            </div>
            
        </div>
      </section>
      <!-- _________contact -->
       <section class="sec contact" id="contact">
        <div class="contact_box">
            <div class="left_box">
                <h2 class="heading_1">Descarga nuestra app</h2>
                <h1 class="heading">¡El café perfecto te espera hoy!</h1>
                <p class="para1">Con nuestra aplicación, podrás pedir tu café favorito desde donde estés, descubrir nuevas combinaciones
                    y disfrutar de promociones exclusivas. Rápido, fácil y con el aroma de siempre, <strong>El Rincón del Aroma</strong> te acompaña en cada momento del día.</p>
                <button class="btn btn1">Descargalo ya!</button>
            </div>
            <div class="right_box">
                <img src="IMG/app1.png" alt="">
            </div>
        </div>
       </section>
       <!-- _________footer -->
        <footer>
            <div class="sec footer_container">

                <div class="footer_col">
                    <div class="footer_logo logo">
                        <img src="img/cafe.png" alt="">
                        <span>El Rincón del Aroma</span>
                    </div>
                    <p class="footer_text">
                        Nuestra misión es llenar tus días con el aroma y sabor del mejor café, acompañado de momentos únicos y un servicio cálido y rápido.
                    </p>
                    <ul class="footer_socials">
                        <li><a href="https://www.instagram.com/mo__.cafe/?hl=es"><i class="ri-instagram-fill"></i></a></li>
                        <li><a href="https://www.facebook.com/cafeteriasalvadorcafe/?locale=es_LA"><i class="ri-facebook-fill"></i></a></li>
                        <li><a href="http://x.com/cafelabpe?lang=es"><i class="ri-twitter-fill"></i></a></li>
                    </ul>
                </div>
                
                <div class="footer_col">
                <h4>sobre</h4>
                    <ul class="footer_links">
                        <li><a href="#">sobre nosotros</a></li>
                        <li><a href="#">nuestra historia</a></li>
                        <li><a href="#">novedades</a></li>
                        <li><a href="#">menú</a></li>
                    </ul>
                </div>

                <div class="footer_col">
                    <h4>cafetería</h4>
                        <ul class="footer_links">
                        <li><a href="#">mi cuenta</a></li>
                        <li><a href="#">colaboradores</a></li>
                        <li><a href="#">preguntas frecuentes</a></li>
                        <li><a href="#">blog</a></li>
                    </ul>
                </div>

                <div class="footer_col">
                    <h4>soporte</h4>
                        <ul class="footer_links">
                        <li><a href="#">mi pedido</a></li>
                        <li><a href="#">centro de ayuda</a></li>
                        <li><a href="#">sugerencias</a></li>
                        <li><a href="#">contáctanos</a></li>
                        <li><a href="#">accesibilidad</a></li>
                    </ul>
                </div>

            </div>
            <div class="footer_bar">
                 © 2024 El Rincón del Aroma. Todos los derechos reservados.  .
            </div>
        </footer>
        <span class="top" id="to-top"><i class="ri-arrow-up-circle-line"></i></span>
    <script src="JS/pagina.js"></script>
</body>
</html>