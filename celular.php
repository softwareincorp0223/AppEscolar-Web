<?php 
  require 'templates/header.php';
?>
    <div class="espacio">
    </div>

    <style>
      .carousel-app {
        position:relative;
        margin-top:40px;
      }
      .carousel-cell-app {
        width: 18vw;
        height: 37vw;
        margin-right: 60px;
        background: #fff;
        border-radius: 5px;
        counter-increment: carousel-cell;
      }

      .carousel-app:before {
        content:"";
        height:40vw;
        width:20.4vw;
        position:absolute;
        top:-1.5vw;
        left:50%;
        transform:translateX(-50%);
        background:url(https://i.ibb.co/5Mqbhzw/i-Phone-X-Template.png);
        background-size:contain;
        background-repeat:no-repeat;
        z-index:2;
      }
      img.screen-app {
        width:98%;
      }
      .carousel-cell-app.is-selected-app {
          opacity: 1;
          transform: none;
      }
      .carousel-cell-app {
          transform: scale(0.7);
          opacity: 0.7;
          transition: opacity 0.225s ease-in-out, transform 0.225s ease-in-out;
      }
      @media only screen and (max-width:959px) {
        .carousel-app:before {
          height: 80vw;
          width: 40.8vw;
              top: -3vw;
        }
        .carousel-cell-app {
          width: 36vw;
          height: 74vw;
          margin-right:30px;
        }
      }
    </style>  
    
    <div class="row">
      <div class="large-6 column">
      </div>
      <div class="large-6 column">
        <div class="carousel-app"
          data-flickity='{ "wrapAround": true }'  data-flickity='{ "autoPlay": true }'>
          <div class="carousel-cell-app"><img class="screen-app" src="img/captura1.jpg"></div>
          <div class="carousel-cell-app"><img class="screen-app" src="img/captura2.jpg"></div>
          <div class="carousel-cell-app"><img class="screen-app" src="img/captura1.jpg"></div>
          <div class="carousel-cell-app"><img class="screen-app" src="img/captura2.jpg"></div>
          <div class="carousel-cell-app"><img class="screen-app" src="img/captura1.jpg"></div>
        </div>
      </div>
    </div>

    <div class="callout large" id="footer3">
      <?php 
        require 'templates/footer.php';
      ?>
    </div>
<?php 
  require 'templates/scripts.php';
?>