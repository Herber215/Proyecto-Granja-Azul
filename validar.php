<?php 

session_start();

$usuario="idat";
$clave="12345";


$usu=$_POST['usuario'];
$cla=$_POST['clave'];

$errores = "";

if($usuario != $usu){
    $errores .= "usuario";
}

if($clave != $cla){

    if($errores != ""){
        $errores .= ",";
    }

    $errores .= "clave";
}

if($errores == ""){

    // Guardar sesión
    $_SESSION['usuario'] = $usu;

    header("location:home.php");
    exit();

}
else{

    header("location:login.php?error=$errores");
    exit();

}

 ?>