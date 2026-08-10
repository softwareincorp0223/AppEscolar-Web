<?php 
  require 'templates/header.php';
?>    
    
    <div class="espacio" id="testimonios">
    </div>

    <style>
      #videoPopup {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.7);
        z-index: 999;
      }

    .popupContent {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
    }

    .close {
        position: absolute;
        top: -40px;
        right: -30px;
        font-size: 30px;
        cursor: pointer;
        color: #fff;
    }
    @media (max-width: 800px) {
      .popupContent iframe{
        width: 561px;
        height: 402px;
      }
    }
    @media (max-width: 500px) {
       .popupContent iframe{
        width: 310px;
        height: 250px;
      }
    }

    </style>

    <div class="testimonios">
      <div class="row column testimonios-hero-row">
        <div class="large-6 column">
          <h2>Nuestros clientes comparten su experiencia</h2>
          <a href="#!" id="openPopup">
            <img src="img/boton_web_video.png" alt="" style="width: 200px!important;">
          </a>
        </div>
        <div class="large-6 column">
          <img src="img/celulares.png" alt="">
        </div>
      </div>      
    </div>

    <div id="videoPopup">
        <div class="popupContent">
            <span class="close" id="closePopup">&times;</span>
            <iframe width="1000" height="500" src="https://www.youtube.com/embed/R-vwWFUJVpw" title="Venga La Alegría, reportaje sobre Aplicación Escolar." frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
        </div>
    </div>

    <div class="row clientes-layout">
      <div class="large-12 column text-center titulo_clientes">
        <h2>Nuestros Clientes</h2>
      </div>
      <div class="large-12 column">
        <div class="testimonios-slider">
          <div class="testimonios-slides">
            <div class="testimonios-slide"><img src="img/escuelas1.png" alt="Slide 1"></div>
            <div class="testimonios-slide"><img src="img/escuelas2.png" alt="Slide 2"></div>
            <div class="testimonios-slide"><img src="img/escuelas3.png" alt="Slide 3"></div>
          </div>
          <!-- Agrega los puntos de navegación (dots) -->
          <ul class="testimonios-slider-dots">
            <li class="testimonios-dot"></li>
            <li class="testimonios-dot"></li>
            <li class="testimonios-dot"></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row colaboraciones">
      <div class="large-12 column text-center titulo_colaboraciones ">
        <h2>Colaboraciones</h2>
      </div>
      <div class="large-6 column">
        <div>
          <img src="img/conapp.jpg"/>
          <p>Desde 2018, colaboramos con el CONALEP, transformando la experiencia educativa en sus 39 planteles con un avanzado control de seguridad en accesos y salidas.</p>
        </div> 
      </div>
      <div class="large-6 column">
        <div>
          <img src="img/difem2024.png"/>
          <p>En 2021, fortalecimos la comunicación entre padres y las 13 estancias infantiles de DIFEM, generando un impacto positivo en el desarrollo de los niños.</p>
        </div> 
      </div>
    </div>

    <div class="callout large" id="footer4">
      <?php 
        require 'templates/footer.php';
      ?>
    </div>
<?php 
  require 'templates/scripts.php';
?>
