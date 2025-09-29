<?php

class Conexionbd{
    const servidor = "localhost";
    const usuariobd = "root";
    const contraseñausuario = "";
    const nombrebd = "basicomvc";
    
    public static function Conexion(){
        try{
            //Se define la informacion necesaria para ingresar a la base de datos
            //Ademas con try se revisa si toda la informacion es correcta
            $infoConexion = new PDO(
                "mysql:host=".self::servidor.
                "dbname=".self::nombrebd.
                ";charset=utf8"
                ,self::usuariobd,self::contraseñausuario
            );
            $infoConexion->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
            return $infoConexion;
            
        }catch(PDOException $error){
            //Validacion de la conexion con la base de datos
            return "Error al conectarse a la base de datos".$error->getMessage();
        }
    }
}