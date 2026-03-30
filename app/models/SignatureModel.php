<?php
class SignatureModel extends Model {
    public function create(int $did,int $uid,string $b64,string $ip=''):int{$this->query('INSERT INTO signatures(document_id,utilisateur_id,donnees_base64,ip_signataire)VALUES(?,?,?,?)',[$did,$uid,$b64,$ip]);return(int)$this->lastInsertId();}
    public function findByDocument(int $did):array|false{return $this->fetchOne('SELECT s.*,u.nom,u.prenom,u.email FROM signatures s JOIN utilisateurs u ON u.id=s.utilisateur_id WHERE s.document_id=? ORDER BY s.signed_at DESC LIMIT 1',[$did]);}
    public function existsForDocument(int $did):bool{$r=$this->fetchOne('SELECT COUNT(*) AS nb FROM signatures WHERE document_id=?',[$did]);return(int)($r['nb']??0)>0;}
}
