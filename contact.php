<?php
ini_set('display_errors','0');
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('X-Content-Type-Options: nosniff');
session_set_cookie_params(['httponly'=>true,'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS']!=='off','samesite'=>'Strict']);
session_start();
function reply($status,$message,$ok=false){http_response_code($status);echo json_encode(['ok'=>$ok,'message'=>$message],JSON_UNESCAPED_UNICODE);exit;}
function field($key){return isset($_POST[$key]) && is_string($_POST[$key]) ? trim($_POST[$key]) : '';}
$method=$_SERVER['REQUEST_METHOD'] ?? '';
if($method==='GET'){if(empty($_SESSION['token']))$_SESSION['token']=bin2hex(random_bytes(32));echo json_encode(['token'=>$_SESSION['token']]);exit;}
if($method!=='POST')reply(405,'Método no permitido.');
if((int)($_SERVER['CONTENT_LENGTH'] ?? 0)>20000)reply(413,'El mensaje es demasiado largo.');
if(empty($_SESSION['token']) || !hash_equals($_SESSION['token'],field('token')))reply(403,'Recarga la página y vuelve a intentarlo.');
if(field('website')!=='')reply(400,'No se pudo enviar la consulta.');
if(time()-($_SESSION['attempt'] ?? 0)<60)reply(429,'Espera un minuto antes de volver a enviar.');
$name=field('name');$email=field('email');$interest=field('interest');$message=field('message');
$allowed=['Alianzas y financiamiento','Gestión comercial','Panamá y cooperación','Afiliación y voluntariado','Donaciones','Otra consulta'];
if($name==='' || strlen($name)>400 || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>254 || preg_match('/[\r\n]/',$email) || !in_array($interest,$allowed,true) || strlen($message)<10 || strlen($message)>8000 || field('consent')!=='yes')reply(422,'Revisa los campos y la autorización de contacto.');
$_SESSION['attempt']=time();
$headers=['From'=>'CODIC Web <web@corporacioncodic.com>','Reply-To'=>$email,'MIME-Version'=>'1.0','Content-Type'=>'text/plain; charset=UTF-8'];
$body="Consulta desde la web de CODIC\n\nNombre: $name\nCorreo: $email\nInterés: $interest\n\nMensaje:\n$message\n\nAutorización para responder: aceptada.\n";
if(!function_exists('mail') || !@mail('codicecuador1994@gmail.com','Consulta web CODIC',$body,$headers))reply(503,'No fue posible enviar la consulta. Inténtalo más tarde o utiliza WhatsApp desde Quiero aportar.');
reply(200,'El servidor aceptó tu consulta para enviarla al equipo de CODIC. Gracias por contactarnos.',true);
