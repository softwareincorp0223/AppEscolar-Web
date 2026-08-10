<?php

header("Content-Type: application/json"); // Establece el tipo de contenido como JSON

// Obtén las variables del formulario
$name = $_POST['name'];
$phone = $_POST['phone'];
$relacion = $_POST['relacion'];
$email = $_POST['email'];
$school = $_POST['school'];
$state = $_POST['state'];
$message = $_POST['message'];

// Destinatario del correo
$to = 'web@aplicacionescolar.com.mx';

// Asunto del correo
$subject = 'NUEVO CORREO - WEB APP ESCOLAR';

// Cabeceras del correo
$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: web@aplicacionescolar.com.mx" . "\r\n";

// Cuerpo del correo con HTML y las variables
$body = "
<html>
<head>
    <title>$subject</title>
</head>
<body>
    <h2>Nuevo correo - Web App Escolar</h2>
    <p>Has recibido un nuevo correo con la siguiente información:</p>
    <ul>
        <li><strong>NOMBRE:</strong> $name</li>
        <li><strong>TELÉFONO:</strong> $phone</li>
        <li><strong>RELACIÓN CON LA ESCUELA:</strong> $relacion</li>
        <li><strong>CORREO:</strong> $email</li>
        <li><strong>NOMBRE DEL COLEGIO:</strong> $school</li>
        <li><strong>PAÍS Y ESTADO:</strong> $state</li>
        <li><strong>MENSAJE:</strong> $message</li>
    </ul>
</body>
</html>
";

// Envía el correo
$mailSent = mail($to, $subject, $body, $headers);

// Prepara la respuesta JSON
$response = array();

if ($mailSent) {
    $response['status'] = 'success';
    $response['message'] = 'Correo enviado correctamente';
} else {
    $response['status'] = 'error';
    $response['message'] = 'Error al enviar el correo';
}

// Devuelve la respuesta como JSON
echo json_encode($response);
?>
