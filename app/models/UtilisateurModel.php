<?php
class UtilisateurModel extends Model {
    public function findByEmail(string $e):array|false{return $this->fetchOne('SELECT u.*,r.libelle AS role_libelle FROM utilisateurs u JOIN roles r ON r.id=u.role_id WHERE u.email=? AND u.actif=1',[$e]);}
    public function findById(int $id):array|false{return $this->fetchOne('SELECT u.*,r.libelle AS role_libelle FROM utilisateurs u JOIN roles r ON r.id=u.role_id WHERE u.id=?',[$id]);}
    public function emailExists(string $e):bool{$r=$this->fetchOne('SELECT COUNT(*) AS nb FROM utilisateurs WHERE email=?',[$e]);return(int)($r['nb']??0)>0;}
    public function create(string $n,string $p,string $e,string $pw):int{$h=password_hash($pw,PASSWORD_BCRYPT);$this->query('INSERT INTO utilisateurs(role_id,nom,prenom,email,mot_de_passe)VALUES(1,?,?,?,?)',[$n,$p,$e,$h]);return(int)$this->lastInsertId();}
    public function verifyPassword(string $pw,string $h):bool{return password_verify($pw,$h);}
    public function getAll():array{return $this->fetchAll('SELECT u.*,r.libelle AS role_libelle FROM utilisateurs u JOIN roles r ON r.id=u.role_id ORDER BY u.created_at DESC');}
    public function updateRole(int $uid,int $rid):void{$this->query('UPDATE utilisateurs SET role_id=? WHERE id=?',[$rid,$uid]);}
    public function toggleActif(int $uid):void{$this->query('UPDATE utilisateurs SET actif=NOT actif WHERE id=?',[$uid]);}
    public function countByRole():array{return $this->fetchAll('SELECT r.libelle,COUNT(*) AS total FROM utilisateurs u JOIN roles r ON r.id=u.role_id GROUP BY r.libelle');}
}
