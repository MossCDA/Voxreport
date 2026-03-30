<?php
class DocumentPdfModel extends Model {
    public function create(int $sid,string $c,string $n):int{$this->query('INSERT INTO documents_pdf(signalement_id,chemin_fichier,nom_fichier)VALUES(?,?,?)',[$sid,$c,$n]);return(int)$this->lastInsertId();}
    public function findById(int $id):array|false{return $this->fetchOne('SELECT * FROM documents_pdf WHERE id=?',[$id]);}
    public function findBySignalement(int $sid):array{return $this->fetchAll('SELECT * FROM documents_pdf WHERE signalement_id=? ORDER BY generated_at DESC',[$sid]);}
    public function getLatestBySignalement(int $sid):array|false{return $this->fetchOne('SELECT * FROM documents_pdf WHERE signalement_id=? ORDER BY generated_at DESC LIMIT 1',[$sid]);}
    public function updateChemin(int $id,string $c,string $n):void{$this->query('UPDATE documents_pdf SET chemin_fichier=?,nom_fichier=? WHERE id=?',[$c,$n,$id]);}
}
