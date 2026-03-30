<?php
class SignalementModel extends Model {
    public function create(int $uid,int $lid,string $t,string $tr):int{$this->query('INSERT INTO signalements(utilisateur_id,langue_id,titre,transcription)VALUES(?,?,?,?)',[$uid,$lid,$t,$tr]);return(int)$this->lastInsertId();}
    public function findById(int $id):array|false{return $this->fetchOne('SELECT s.*,l.libelle AS langue,l.code AS langue_code,u.nom,u.prenom,u.email FROM signalements s JOIN langues l ON l.id=s.langue_id JOIN utilisateurs u ON u.id=s.utilisateur_id WHERE s.id=?',[$id]);}
    public function findByUserId(int $uid):array{return $this->fetchAll('SELECT s.*,l.libelle AS langue,l.code AS langue_code,(SELECT COUNT(*) FROM documents_pdf d WHERE d.signalement_id=s.id) AS nb_pdf FROM signalements s JOIN langues l ON l.id=s.langue_id WHERE s.utilisateur_id=? ORDER BY s.created_at DESC',[$uid]);}
    public function getAll(array $f=[]):array{
        $w=[];$p=[];
        if(!empty($f['statut'])){$w[]='s.statut=?';$p[]=$f['statut'];}
        if(!empty($f['langue_code'])){$w[]='l.code=?';$p[]=$f['langue_code'];}
        if(!empty($f['search'])){$w[]='(s.titre LIKE ? OR u.nom LIKE ? OR u.prenom LIKE ?)';$t='%'.$f['search'].'%';array_push($p,$t,$t,$t);}
        $sql='SELECT s.id,s.titre,s.statut,s.created_at,s.updated_at,u.nom,u.prenom,u.email,l.libelle AS langue,l.code AS langue_code FROM signalements s JOIN utilisateurs u ON u.id=s.utilisateur_id JOIN langues l ON l.id=s.langue_id';
        if($w)$sql.=' WHERE '.implode(' AND ',$w);
        $sql.=' ORDER BY s.created_at DESC';
        return $this->fetchAll($sql,$p);
    }
    public function changerStatut(int $id,string $nv,int $aid,string $com=''):void{
        $r=$this->fetchOne('SELECT statut FROM signalements WHERE id=?',[$id]);if(!$r)return;
        $this->query('UPDATE signalements SET statut=? WHERE id=?',[$nv,$id]);
        $this->query('INSERT INTO statuts_historique(signalement_id,agent_id,ancien_statut,nouveau_statut,commentaire)VALUES(?,?,?,?,?)',[$id,$aid,$r['statut'],$nv,$com]);
    }
    public function getHistorique(int $id):array{return $this->fetchAll('SELECT h.*,u.nom,u.prenom FROM statuts_historique h JOIN utilisateurs u ON u.id=h.agent_id WHERE h.signalement_id=? ORDER BY h.changed_at DESC',[$id]);}
    public function countByStatut():array{return $this->fetchAll('SELECT statut,COUNT(*) AS total FROM signalements GROUP BY statut');}
    public function countTotal():int{$r=$this->fetchOne('SELECT COUNT(*) AS nb FROM signalements');return(int)($r['nb']??0);}
    public function findByUserId2(int $uid):array{return $this->findByUserId($uid);}
    public function updateTranscription(int $id,string $t):void{$this->query('UPDATE signalements SET transcription=? WHERE id=?',[$t,$id]);}
}
