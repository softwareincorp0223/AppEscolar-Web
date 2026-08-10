<?php 
  require 'templates/header.php';
?>
    <div class="espacio" id="contacto">
    </div>

    <style>
    .loader {
      width: 28px;
      height: 28px;
      border: 5px solid #147CC0;
      border-bottom-color: transparent;
      border-radius: 50%;
      display: inline-block;
      box-sizing: border-box;
      animation: rotation 1s linear infinite;
      display: none;
    }

    @keyframes rotation {
      0% {
        transform: rotate(0deg);
      }
      100% {
        transform: rotate(360deg);
      }
    } 
    </style>

    <div class="row contacto-layout">
      <div class="large-4 column">
        <div class="contacto">
          <div>
            <h3>Contacta a un asesor</h3>
            <p>¡Descubre cómo Aplicación Escolar puede apoyarte!</p>
          </div>
          <form id="contact-form" class="enviar_formulario">
            <input type="text" id="name" name="name" required placeholder="NOMBRE">
            <input type="tel" id="phone" name="phone" class="numero" maxlength="12" required placeholder="TELÉFONO">
            <select id="relacion" name="relacion" required class="RELACIÓN CON LA ESCUELA:">
              <option value="0">RELACIÓN CON LA ESCUELA:</option>
              <option value="Maestro/a">Maestro/a</option>
              <option value="Padre/Madre/Tutor/a">Padre/Madre/Tutor/a</option>
              <option value="Estudiante">Estudiante</option>
            </select>
            <input type="email" name="email" id="email" required placeholder="CORREO">
            <input type="text" name="school" id="school" required placeholder="NOMBRE DEL COLEGIO">
            <input type="text" name="state" id="state" required placeholder="PAÍS Y ESTADO">
            <textarea id="message" name="message" required placeholder="MENSAJE"></textarea>
            <button class="button primary expanded" type="submit" id="boton_enviar">ENVIAR</button>
            <div id="loader_contacto" align="center">
              <span class="loader"></span>
            </div>
          </form>
        </div>
      </div>
      <div class="large-8 column">
        <img src="img/contacto.jpg" alt="">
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
