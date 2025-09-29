<?php
//Algoritmo basico para frontController


//Se valida el valor dentro de la url
//if: Si es cualquier otro valor no definido para el sistema, se redirije a inicio 
if(!isset($_GET['DIR_URL'])){
    require_once "controladores/inicio.controlador.php";
    $nombreControlador = new InicioControlador();
    call_user_func(array($controlador, "Inicio"));
}else{
    
    $nombreControlador = $_GET['DIR_URL'];
    require_once "controladores/$nombreControlador.controlador.php";
    $nombreControlador = ucwords($nombreControlador)."Controladore";
    $nombreControlador = new $nombreControlador;
    $accion = isset($_GET['a']) ? $_GET['a'] : "Inicio";
    call_user_func(array($controlador, $accion));
}
?>