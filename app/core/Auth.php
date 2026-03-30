<?php
class Auth {
    public static function start():void{if(session_status()===PHP_SESSION_NONE)session_start();}
    public static function login(array $u):void{
        self::start();session_regenerate_id(true);
        $_SESSION['user_id']=$u['id'];$_SESSION['user_nom']=$u['nom'];$_SESSION['user_prenom']=$u['prenom'];
        $_SESSION['user_email']=$u['email'];$_SESSION['role_id']=$u['role_id'];$_SESSION['role']=$u['role_libelle'];
        $_SESSION['logged_at']=time();$_SESSION['csrf_token']=bin2hex(random_bytes(32));
    }
    public static function logout():void{self::start();session_destroy();}
    public static function check():bool{
        self::start();if(empty($_SESSION['user_id']))return false;
        if((time()-($_SESSION['logged_at']??0))>SESSION_LIFETIME){self::logout();return false;}return true;
    }
    public static function require():void{if(!self::check()){header('Location:'.BASE_URL.'/login');exit;}}
    public static function requireRole(string ...$roles):void{
        self::require();if(!in_array($_SESSION['role'],$roles,true)){http_response_code(403);require ROOT_PATH.'/app/views/shared/403.php';exit;}
    }
    public static function user():array{
        self::start();
        return['id'=>$_SESSION['user_id']??null,'nom'=>$_SESSION['user_nom']??'','prenom'=>$_SESSION['user_prenom']??'',
               'email'=>$_SESSION['user_email']??'','role'=>$_SESSION['role']??'','role_id'=>$_SESSION['role_id']??null];
    }
    public static function isCitoyen():bool{return($_SESSION['role']??'')==='citoyen';}
    public static function isAgent():bool{return($_SESSION['role']??'')==='agent';}
    public static function isAdmin():bool{return($_SESSION['role']??'')==='administrateur';}
    public static function isAgentOrAdmin():bool{return self::isAgent()||self::isAdmin();}
    public static function csrfToken():string{self::start();if(empty($_SESSION['csrf_token']))$_SESSION['csrf_token']=bin2hex(random_bytes(32));return $_SESSION['csrf_token'];}
    public static function checkCsrf(string $t):bool{self::start();return!empty($_SESSION['csrf_token'])&&hash_equals($_SESSION['csrf_token'],$t);}
}
