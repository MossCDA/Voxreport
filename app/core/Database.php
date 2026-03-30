<?php
class Database {
    private static ?PDO $instance=null;
    private function __construct(){}private function __clone(){}
    public static function getInstance():PDO {
        if(self::$instance===null){
            $dsn=sprintf('mysql:host=%s;dbname=%s;charset=%s',DB_HOST,DB_NAME,DB_CHARSET);
            $opt=[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false];
            try{self::$instance=new PDO($dsn,DB_USER,DB_PASS,$opt);}
            catch(PDOException $e){error_log('[VR][DB]'.$e->getMessage());die(json_encode(['error'=>'BDD impossible.']));}
        }
        return self::$instance;
    }
}
