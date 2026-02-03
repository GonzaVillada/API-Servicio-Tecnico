<?php

class db
{
    protected static $host;
    protected static $user;
    protected static $pass;
    protected static $db_name;

    public static function connect() 
    {
        self::$host="localhost";
        self::$user="root";
        self::$pass="";
        self::$db_name="servicio_tecnico";

        $connect = new mysqli( self::$host="localhost",self::$user="root",self::$pass="",self::$db_name="servicio_tecnico") or die ('error al conectarse a la base de datos');
        return $connect;

    }
}


























// class db 
// {
//   protected $host;
//   protected $user;
//   protected $pass;
//   protected $db_name;

//   public function __construct()
//   {
//    $this->host="localhost";
//    $this->user="root";
//    $this->pass="";
//    $this->db_name="servicio_tecnico";
//   }

//    public function connect()
//    {
//      $connect= new mysqli ($this->host,$this->user,$this->pass,$this->db_name) or die ('error al conectarse a la base de datos');
//        return $connect;
//    }
   

//   }
