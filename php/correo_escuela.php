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
$school = $_POST['school'];
$email_escuela = $_POST['email'];

// Instantiation and passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->SMTPDebug = SMTP::DEBUG_CONNECTION;                      // Enable verbose debug output
    $mail->isSMTP();                                            // Send using SMTP
    $mail->Host       = 'smtp.mail.us-west-2.awsapps.com';                    // Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   // Enable SMTP authentication
    $mail->Username   = 'web@aplicacionescolar.com';                     // SMTP username
    $mail->Password   = 'n?/,ET6C&62$';                               // SMTP password
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;         // Enable TLS encryption; `PHPMailer::ENCRYPTION_SMTPS` encouraged
    $mail->Port       = 465;                                     // TCP port to connect to, use 465 for `PHPMailer::ENCRYPTION_SMTPS` above

    //Recipients
    $mail->setFrom('web@aplicacionescolar.com', 'App Escolar');
    //$mail->addAddress('web@aplicacionescolar.com.mx');// Add a recipient
    $mail->addAddress($email_escuela);// Add a recipient
    $mail->addAddress('web@aplicacionescolar.com');// Add a recipient

    // Content
    $mail->isHTML(true);                                  // Set email format to HTML
    $mail->Subject = 'NUEVO CORREO - APLICACION ESCOLAR WEB';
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
                        <img src="https://ik.imagekit.io/softwareincorp/logo.png?updatedAt=1744653623126" alt="" width="60%" height="">
                      </div>

                      <div style="padding: 0px 40px 10px 40px;">
                        <h2 style="font-size: 30px; border-left: 4px solid black; padding-left: 5px; color:black; margin-top: 20px;">¡Bienvenidos a la comunidad <span style="color: #0399fd !important;">Aplicación Escolar</span>!</h2>

                        <p style="margin-bottom: 20px; font-size: 18px; line-height: 24px;"> Los datos de la institución se han cargado correctamente y están en proceso de revisión. En cuanto sean aprobados les estaremos enviando un correo con los accesos para disfrutar de la plataforma. ¡Gracias!</p>

                      </div>
                      <div style="background-color: transparent; padding: 30px;" align="center">
                      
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