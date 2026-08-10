<?php 
  require 'templates/header.php';
?>  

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
      .popup {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: white;
        padding: 20px;
        border-radius: 10px;
        color: white;
        text-align: center;
        z-index: 1000;
        width: 50%;
        border: 2px solid #0399fd !important;
      }
      .popup-content {
        background: white;
        padding: 15px;
        border-radius: 8px;
        color: black;
      }
      #cerrarPopup {
        margin-top: 10px;
        padding: 5px 10px;
        background: #0399fd;
        color: white;
        border: none;
        cursor: pointer;
        border-radius: 5px;
      }
      .registro-mensaje {
        display: none;
        margin-bottom: 14px;
        padding: 10px 12px;
        border-radius: 6px;
        font-size: 14px;
        text-align: left;
      }
      .registro-mensaje.error,
      .registro-mensaje.exito {
        display: block;
      }
      .registro-mensaje.error {
        background: #fff1f1;
        border: 1px solid #d93025;
        color: #9b1c13;
      }
      .registro-mensaje.exito {
        background: #eef8f0;
        border: 1px solid #2f8f46;
        color: #226735;
      }
      .registrate .campo-invalido {
        border-color: #d93025 !important;
        box-shadow: 0 0 0 1px #d93025;
      }
      .campo-error {
        display: block;
        min-height: 16px;
        margin: -10px 0 10px;
        color: #d93025;
        font-size: 12px;
        text-align: left;
      }
      @media (max-width: 500px) {
        .popup {
          width: 90%;
        }
      }
    </style>

    <div class="row column text-center registro registro-layout">
      <div class="large-12 column">
        <h2>Registrate</h2>

        <div class="registrate">
          <form id="contact-form-registro" class="enviar_formulario_registro">
            <input type="text" id="name" name="name" required placeholder="NOMBRE DE CONTACTO">
            <input type="tel" id="phone" name="phone" class="numero" maxlength="12" required placeholder="TELÉFONO DE CONTACTO">
            <select id="relacion" name="relacion" required class="RELACIÓN CON LA ESCUELA:">
              <option value="0">RELACIÓN CON LA ESCUELA:</option>
              <option value="Maestro/a">Maestro/a</option>
              <option value="Directivo">Directivo</option>
              <option value="Propietario">Propietario</option>
              <option value="Coordinador">Coordinador</option>
            </select>
            <input type="email" name="email" id="email" required placeholder="CORREO">
            <input type="text" name="school" id="school" required placeholder="NOMBRE DEL COLEGIO O CLAVE DE ESCUELA">
            <div class="row">
              <div class="large-4 column">
                <select name="entidad" id="entidad">
                  <option label="" selected="selected" value="0" >ENTIDAD</option>
                  <option label="AGUASCALIENTES" value="AGUASCALIENTES">AGUASCALIENTES</option>
                  <option label="BAJA CALIFORNIA" value="BAJA CALIFORNIA">BAJA CALIFORNIA</option>
                  <option label="BAJA CALIFORNIA SUR" value="BAJA CALIFORNIA SUR">BAJA CALIFORNIA SUR</option>
                  <option label="CAMPECHE" value="CAMPECHE">CAMPECHE</option>
                  <option label="CHIAPAS" value="CHIAPAS">CHIAPAS</option>
                  <option label="CHIHUAHUA" value="CHIHUAHUA">CHIHUAHUA</option>
                  <option label="CIUDAD DE MÉXICO" value="CIUDAD DE MÉXICO">CIUDAD DE MÉXICO</option>
                  <option label="COAHUILA DE ZARAGOZA" value="COAHUILA DE ZARAGOZA">COAHUILA DE ZARAGOZA</option>
                  <option label="COLIMA" value="COLIMA">COLIMA</option>
                  <option label="DURANGO" value="DURANGO">DURANGO</option>
                  <option label="GUANAJUATO" value="GUANAJUATO">GUANAJUATO</option>
                  <option label="GUERRERO" value="GUERRERO">GUERRERO</option>
                  <option label="HIDALGO" value="HIDALGO">HIDALGO</option>
                  <option label="JALISCO" value="JALISCO">JALISCO</option>
                  <option label="MICHOACÁN DE OCAMPO" value="MICHOACÁN DE OCAMPO">MICHOACÁN DE OCAMPO</option>
                  <option label="MORELOS" value="MORELOS">MORELOS</option>
                  <option label="MÉXICO" value="MÉXICO">MÉXICO</option>
                  <option label="NAYARIT" value="NAYARIT">NAYARIT</option>
                  <option label="NUEVO LEÓN" value="NUEVO LEÓN">NUEVO LEÓN</option>
                  <option label="OAXACA" value="OAXACA">OAXACA</option>
                  <option label="PUEBLA" value="PUEBLA">PUEBLA</option>
                  <option label="QUERÉTARO" value="QUERÉTARO">QUERÉTARO</option>
                  <option label="QUINTANA ROO" value="QUINTANA ROO">QUINTANA ROO</option>
                  <option label="SAN LUIS POTOSÍ" value="SAN LUIS POTOSÍ">SAN LUIS POTOSÍ</option>
                  <option label="SINALOA" value="SINALOA">SINALOA</option>
                  <option label="SONORA" value="SONORA">SONORA</option>
                  <option label="TABASCO" value="TABASCO">TABASCO</option>
                  <option label="TAMAULIPAS" value="TAMAULIPAS">TAMAULIPAS</option>
                  <option label="TLAXCALA" value="TLAXCALA">TLAXCALA</option>
                  <option label="VERACRUZ DE IGNACIO DE LA LLAVE" value="VERACRUZ DE IGNACIO DE LA LLAVE">VERACRUZ DE IGNACIO DE LA LLAVE</option>
                  <option label="YUCATÁN" value="YUCATÁN">YUCATÁN</option>
                  <option label="ZACATECAS" value="ZACATECAS">ZACATECAS</option>
                </select>
              </div>
              <div class="large-4 column">
                <input type="text" name="municipio" id="municipio" required placeholder="MUNICIPIO">
              </div>
              <div class="large-4 column">
                <input type="text" name="localidad" id="localidad" required placeholder="LOCALIDAD">
              </div>
            </div>
            <div class="row">
              <div class="large-4 column">
                <select id="nivel" name="nivel" required class="NIVEL EDUCATIVO:">
                  <option value="0" >NIVEL EDUCATIVO</option>
                  <option value="INICIAL" >INICIAL</option>
                  <option value="PREESCOLAR">PREESCOLAR</option>
                  <option value="PRIMARIA">PRIMARIA</option>
                  <option value="SECUNDARIA">SECUNDARIA</option>
                  <option value="INICIAL GENERAL">INICIAL GENERAL</option>
                  <option value="PROFESIONAL">PROFESIONAL</option>
                  <option value="BACHILLERATO">BACHILLERATO</option>
                  <option value="LICENCIATURA">LICENCIATURA</option>
                  <option value="POSGRADO">POSGRADO</option>
                  <option value="FORMACIÓN PARA EL TRABAJO">FORMACIÓN PARA EL TRABAJO</option>
                  <option value="CAM">CAM</option>
                  <option value="OTRO NIVEL EDUCATIVO">OTRO NIVEL EDUCATIVO</option>
                </select>
              </div>
              <div class="large-4 column">
                <select id="turno" name="turno" required class="TURNO:">
                  <option value="0">TURNO:</option>
                  <option value="MATUTINO">MATUTINO</option>
                  <option value="VESPERTINO">VESPERTINO</option>
                </select>
              </div>
              <div class="large-4 column">
                <select id="sostenimiento" name="sostenimiento" required class="SECTOR:">
                  <option value="0">SECTOR:</option>
                  <option value="PUBLICO">PUBLICO</option>
                  <option value="PRIVADO">PRIVADO</option>
                </select>
              </div>
            </div>
            <button class="button primary expanded" type="submit" id="boton_enviar_registro">ENVIAR</button>
            <div id="loader_contacto" align="center">
              <span class="loader"></span>
            </div>
          </form>
        </div>
      </div>
    </div>

    <div class="callout large" id="footer1">
      <?php 
        require 'templates/footer.php';
      ?>
    </div>
<?php 
  require 'templates/scripts.php';
?>

