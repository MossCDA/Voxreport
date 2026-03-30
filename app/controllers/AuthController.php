<?php
class AuthController {
    private UtilisateurModel $model;
    public function __construct(){$this->model=new UtilisateurModel();}
    public function loginForm():void{if(Auth::check())$this->byRole();$error=$_SESSION['auth_error']??null;$old=$_SESSION['auth_old']??[];unset($_SESSION['auth_error'],$_SESSION['auth_old']);require ROOT_PATH.'/app/views/shared/login.php';}
    public function loginPost():void{
        Auth::start();
        if(!Auth::checkCsrf($_POST['csrf_token']??'')){$this->err('Token CSRF invalide.',$_POST);return;}
        $email=trim($_POST['email']??'');$pw=trim($_POST['password']??'');
        if(!$email||!$pw){$this->err('Champs obligatoires.',$_POST);return;}
        if(!filter_var($email,FILTER_VALIDATE_EMAIL)){$this->err('Email invalide.',$_POST);return;}
        $user=$this->model->findByEmail($email);
        if(!$user||!$this->model->verifyPassword($pw,$user['mot_de_passe'])){$this->err('Email ou mot de passe incorrect.',['email'=>$email]);return;}
        Auth::login($user);$this->byRole();
    }
    public function registerForm():void{if(Auth::check())$this->byRole();$error=$_SESSION['auth_error']??null;$old=$_SESSION['auth_old']??[];unset($_SESSION['auth_error'],$_SESSION['auth_old']);require ROOT_PATH.'/app/views/shared/register.php';}
    public function registerPost():void{
        Auth::start();
        if(!Auth::checkCsrf($_POST['csrf_token']??'')){$this->err('Token CSRF invalide.',$_POST,'/register');return;}
        $nom=trim($_POST['nom']??'');$prenom=trim($_POST['prenom']??'');$email=trim($_POST['email']??'');$pw=trim($_POST['password']??'');$conf=trim($_POST['confirm']??'');
        $e=[];
        if(!$nom)$e[]='Nom requis.';if(!$prenom)$e[]='Prénom requis.';
        if(!filter_var($email,FILTER_VALIDATE_EMAIL))$e[]='Email invalide.';
        if(strlen($pw)<8)$e[]='8 caractères minimum.';
        if(!preg_match('/[A-Z]/',$pw))$e[]='1 majuscule requise.';
        if(!preg_match('/[0-9]/',$pw))$e[]='1 chiffre requis.';
        if($pw!==$conf)$e[]='Mots de passe différents.';
        if($e){$this->err(implode(' ',$e),$_POST,'/register');return;}
        if($this->model->emailExists($email)){$this->err('Email déjà utilisé.',$_POST,'/register');return;}
        $uid=$this->model->create($nom,$prenom,$email,$pw);Auth::login($this->model->findById($uid));$this->byRole();
    }
    public function logout():void{Auth::logout();header('Location:'.BASE_URL.'/login');exit;}
    private function byRole():void{
        $r=$_SESSION['role']??'';
        if($r==='administrateur')header('Location:'.BASE_URL.'/admin/dashboard');
        elseif($r==='agent')header('Location:'.BASE_URL.'/agent/dashboard');
        else header('Location:'.BASE_URL.'/citoyen/dashboard');
        exit;
    }
    private function err(string $m,array $o=[],string $p='/login'):void{
        Auth::start();$_SESSION['auth_error']=$m;$_SESSION['auth_old']=$o;
        header('Location:'.BASE_URL.$p);exit;
    }
}
