<?php 
// Import PHPMailer classes into the global namespace
// These must be at the top of your script, not inside a function
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

$response = array(); // Inicializa el arreglo de respuesta

// These must be at the top of your script, not inside a function
$name = $_POST['name'];
$phone = $_POST['phone'];
$relacion = $_POST['relacion'];
$email = $_POST['email'];
$school = $_POST['school'];
$state = $_POST['state'];
$message = $_POST['message'];

// Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      // Enable verbose debug output
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host       = 'svgt270.serverneubox.com.mx';                    // Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username   = 'web@aplicacionescolar.com.mx';                     // SMTP username
    $mail->Password   = '+tU_5_ePHg@2';                               // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port       = 587;                                     // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

    //Recipients
    $mail->setFrom('web@aplicacionescolar.com.mx', 'App Escolar');
    $mail->addAddress('web@aplicacionescolar.com.mx');// Add a recipient
    $mail->addAddress('contacto@aplicacionescolar.com');// Add a recipient

    // Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = 'NUEVO CORREO - WEB APP ESCOLAR';
    $mail->Body    = '<html xmlns="http://www.w3.org/1999/xhtml">
    <head>
      <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
      <title>[APLICACION ESCOLAR]</title>
      <style type="text/css">
        body {
         padding-top: 0 !important;
         padding-bottom: 0 !important;
         padding-top: 0 !important;
         padding-bottom: 0 !important;
         margin:0 !important;
         width: 100% !important;
         -webkit-text-size-adjust: 100% !important;
         -ms-text-size-adjust: 100% !important;
         -webkit-font-smoothing: antialiased !important;
         font-family: arial;
         background-color: white;
       }
      table[class="body"], td[class="cell"] 
      {
        width: 100% !important;
        height:auto !important; 
      }
      
      </style>
     
    </head>
    <body paddingwidth="0" paddingheight="0" style="padding-top: 0; padding-bottom: 0; padding-top: 0; padding-bottom: 0; background-repeat: repeat; width: 100% !important; -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; -webkit-font-smoothing: antialiased; background-color: ;" offset="0" toppadding="0" leftpadding="0">

    <table width="100%" border="0" cellspacing="0" cellpadding="0" align="center">
      <tbody>
        <tr>
          <td><br><br>
            <table width="600" border="0" cellspacing="0" cellpadding="0" bgcolor="white" align="center" class="MainContainer" style="border: 5px solid white;">
              <tbody style="">
                <tr>
                  <td>
                    <div style="color: black; padding: 40px 40px 20px 40px;">
                      <div style="background-color: white; padding: 20px 20px 0 20px;" align="center">
                        <img src="https://i.postimg.cc/3wYY7CP5/logo.png" alt="" width="60%" height="">
                      </div>

                      <div style="padding: 0px 40px 10px 40px;">
                        <h2 style="font-size: 40px; border-left: 4px solid black; padding-left: 5px; color:black; margin-top: 20px;">Nuevo correo</h2>

                        <p style="margin-bottom: 20px;"> Has recibido <span style="color: green;">un nuevo correo.</span> <br> con la siguiente información.</p>
                        <p><b>NOMBRE: </b> <span style="padding-left: 20px;">'. $name .'</span></p>
                        <p><b>TELÉFONO: </b> <span style="padding-left: 20px;">'. $phone .'</span></p>
                        <p><b>RLEACIÓN CON LA ESCUELA: </b> <span style="padding-left: 20px;">'. $relacion .'</span></p>
                        <p><b>CORREO: </b> <span style="padding-left: 20px;">'. $email .'</span></p>
                        <p><b>NOMBRE DEL COLEGIO: </b> <span style="padding-left: 20px;">'. $school .'</span></p>
                        <p><b>PAÍS Y ESTADO: </b> <span style="padding-left: 20px;">'. $state .'</span></p>
                        <p><b>MENSAJE: </b> <span style="padding-left: 20px;">'. $message .'</span></p>

                      </div>
                      <div style="background-color: #009EDF; padding: 30px;" align="center">
                      
                      </div>
                    </div>
                    
                  </td>
                </tr>
              </tbody>
            </table>
          </td>
        </tr>
      </tbody>
    </table>

    </body>
    </html>';

    // Activo condificacción utf-8
    $mail->CharSet = 'UTF-8';
    $mail->send();

    // Agrega una respuesta exitosa al arreglo
    $response['status'] = 'success';
    $response['message'] = 'Correo enviado correctamente';
} catch (Exception $e) {
    // Agrega una respuesta de error al arreglo
    $response['status'] = 'error';
    $response['message'] = "Error al enviar el correo. Detalles: {$mail->ErrorInfo}";
}

// Devuelve la respuesta como JSON
echo json_encode($response);

?>