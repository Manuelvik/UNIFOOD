<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


require 'vendor/autoload.php';
class Clientes extends Controller
{
    public function __construct() {
        parent::__construct();
        session_start();
    }

    public function index()
    {
        if (empty($_SESSION['correoCliente'])) {
            header('Location: ' . BASE_URL);
        }
        $data['title'] = 'Tu Perfil';
        $data['verificar'] = $this->model->getVerificar($_SESSION['correoCliente']);
        $this->views->getView('principal', "perfil", $data);
    }

    public function registroDirecto()
    {
        //print_r($_POST);
        //exit;
        if (isset($_POST['nombre']) && isset($_POST['clave'])) { 
             if (empty($_POST['nombre']) || empty($_POST['correo']) || empty($_POST['clave'])) {
               $mensaje = array('msg' => 'TODOS LOS CAMPOS SON REQUERIDOS', 'icono' => 'warning');
             }else{
                $nombre = $_POST['nombre'];
            $correo = $_POST['correo'];
            $clave = $_POST['clave'];
            $verificar = $this->model->getVerificar($correo);
            if (empty($verificar)) {
                 $token = md5($correo);
            $hash = password_hash($clave, PASSWORD_DEFAULT);
            $data = $this->model->registroDirecto($nombre, $correo, $hash, $token);
            if($data > 0){
                $_SESSION['nombreCliente'] = $correo;
                $_SESSION['nombreCliente'] = $nombre;
                $mensaje = array('msg' => 'Registrado con exito', 'icono' => 'success', 'token' => $token);
            }else{
                $mensaje = array('msg' => 'Error al registrarse', 'icono' => 'error');
            }
            } else {
               $mensaje = array('msg' => 'YA TIENES UNA CUENTA CON ESTE CORREO', 'icono' => 'warning');
            }
             }
            echo json_encode($mensaje, JSON_UNESCAPED_UNICODE);
            die();
    }

    
     }
     public function enviarCorreo()
     {
        if (isset($_POST['correo']) && isset($_POST['token'])) {
             $mail = new PHPMailer(true);
            try {
    //Server settings
    $mail->SMTPDebug = 0;                     
    $mail->isSMTP();                                           
    $mail->Host       = HOST_SMTP;                   
    $mail->SMTPAuth   = true;                                  
    $mail->Username   = USER_SMTP;                     
    $mail->Password   = PASS_SMTP;                               
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            
    $mail->Port       = PUERTO_SMTP;                                   
    $mail->setFrom('victorfm059@gmail.com', TITLE);
    $mail->addAddress($_POST['correo']); 

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Mensaje desde la: ' . TITLE;
    $mail->Body    = 'Para verificar tu correo en nuestra tienda <a href="'.BASE_URL.'clientes/verificarCorreo/'.$_POST['token'].'">CLICK AQUI</a>';
    $mail->AltBody = 'Gracias por la preferencia';

    $mail->send();
     $mensaje = array('msg' => 'Correo Enviado', 'icono' => 'success');
} catch (Exception $e) {
     $mensaje = array('msg' => 'ERROR AL ENVIAR CORREO: ' . $mail->ErrorInfo, 'icono' => 'error');
}
        } else {
            $mensaje = array('msg' => 'ERROR FATAL ', 'icono' => 'error');
        }
        echo json_encode($mensaje, JSON_UNESCAPED_UNICODE);
            die();
        
       


     }

     //LOGIN DIRECTO
     public function verificarCorreo($token)
     {
        $verificar = $this->model->getToken($token);
        if (!empty($verificar)) {
            $data = $this->model->actualizarVerify($verificar['id']);
            print_r($data);
            header('Location: ' . BASE_URL .'clientes');
        }
     }

     public function loginDirecto()
    {
        //print_r($_POST);
        //exit;
        if (isset($_POST['correoLogin']) && isset($_POST['claveLogin'])) { 
             if (empty($_POST['correoLogin']) || empty($_POST['claveLogin'])) {
               $mensaje = array('msg' => 'TODOS LOS CAMPOS SON REQUERIDOS', 'icono' => 'warning');
             }else{
            $correo = $_POST['correoLogin'];
            $clave = $_POST['claveLogin'];
            $verificar = $this->model->getVerificar($correo);
            if (!empty($verificar)) {
                if(password_verify($clave, $verificar['clave'])){
                $_SESSION['correoCliente'] = $verificar['correo'];
                $_SESSION['nombreCliente'] = $verificar['nombre'];
                $mensaje = array('msg' => 'OK', 'icono' => 'success');
            }else{
                $mensaje = array('msg' => 'Contraseña Incorrecta', 'icono' => 'error');
            }
            } else {
               $mensaje = array('msg' => 'El correo no existe', 'icono' => 'warning');
            }
             }
            echo json_encode($mensaje, JSON_UNESCAPED_UNICODE);
            die();
    }

    
     }

     public function salir()
     {
        session_destroy();
        header('Location: ' . BASE_URL);
     }




}
