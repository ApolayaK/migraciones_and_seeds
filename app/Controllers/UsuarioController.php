<?php

namespace App\Controllers;  
use App\Controllers\BaseController;
use App\Models\Usuario;

class UsuarioController extends BaseController{
  public function login(){
    //"sesiones flash" -> 1 solicitud
    $session = session();


    //Recuperar el nombre de usuario y la  contraseña escrito en el formulario
    $nomusuario = $this->request->getPost('nomusuario');
    $claveacceso = $this->request->getPost('claveacceso');

    //echo $nomusuario.'-'.$claveacceso;

    $usuario = new Usuario();
    $data = $usuario->getUser($nomusuario);

    //Validar si existe el usuario
    if(!$data){
      $session->setFlashdata('error_nomuser','No existe el usuario'. $nomusuario);
      return redirect()->to(base_url());
    }


    $claveEncriptada = $data['claveacceso'];

    if (!password_verify($claveacceso, $claveEncriptada)){
      $session->setFlashdata('error_password','Clave incorrecta');
      return redirect()->to(base_url());
    }
  

    //El usuario inicio sesion CORRECTAMENTE
    return redirect()->to(base_url('/dashboard'));
  }


}