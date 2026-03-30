<?php
require_once __DIR__ . '/fpdf/fpdf.php';

class PVGenerator extends FPDF
{
    private string $pvNumber = '000000';

    public function __construct()
    {
        parent::__construct('P','mm','A4');
        $this->SetMargins(15,15,15);
        $this->SetAutoPageBreak(true,20);
        $this->AliasNbPages('{nb}');
    }

    public function Header(): void
    {
        $this->SetFillColor(30,64,175);$this->Rect(0,0,210,22,'F');
        $this->SetTextColor(255,255,255);$this->SetFont('helvetica','B',16);$this->SetY(5);
        $this->Cell(0,8,'VoxReport',0,1,'C');
        $this->SetFont('helvetica','',9);$this->Cell(0,5,'Plateforme de signalement vocal multilingue',0,1,'C');
        $this->SetTextColor(0,0,0);$this->SetY(28);
    }

    public function Footer(): void
    {
        $this->SetY(-15);$this->SetDrawColor(200,200,200);$this->Line(15,$this->GetY(),195,$this->GetY());
        $this->SetFont('helvetica','',7);$this->SetTextColor(120,120,120);
        $this->Cell(0,8,'VoxReport — PV n°'.$this->pvNumber.' — Page '.$this->PageNo().'/{nb}',0,0,'C');
    }

    public function generer(array $sig): void
    {
        $this->pvNumber = str_pad($sig['id'],6,'0',STR_PAD_LEFT);
        $this->AddPage();

        $this->SetFont('helvetica','B',14);$this->SetTextColor(30,64,175);
        $this->Cell(0,10,'PROCES-VERBAL DE SIGNALEMENT',0,1,'C');
        $this->SetFont('helvetica','',9);$this->SetTextColor(100,100,100);
        $this->Cell(0,5,'N° '.$this->pvNumber.' — Genere le '.date('d/m/Y a H:i'),0,1,'C');
        $this->Ln(4);$this->_badge($sig['statut']??'nouveau');$this->Ln(6);

        $this->_section('DECLARANT');
        $this->_row('Nom',trim(($sig['prenom']??'').' '.($sig['nom']??'')));
        $this->_row('Email',$sig['email']??'');
        $this->_row('Langue',$sig['langue']??'Francais');
        $this->_row('Date',date('d/m/Y H:i',strtotime($sig['created_at']??'now')));
        $this->Ln(4);

        $this->_section('OBJET DU SIGNALEMENT');
        $this->SetFont('helvetica','B',10);$this->SetTextColor(0,0,0);
        $this->Cell(0,7,$this->_l($sig['titre']??''),0,1);$this->Ln(2);

        $this->_section('TRANSCRIPTION VOCALE');
        $this->SetFillColor(245,247,250);$this->SetDrawColor(200,200,200);
        $this->SetFont('helvetica','',9);$this->SetTextColor(30,30,30);
        $this->MultiCell(0,5.5,$this->_l($sig['transcription']??'(aucune transcription)'),1,'J',true);
        $this->Ln(4);

        if (!empty($sig['historique'])) {
            $this->_section('HISTORIQUE DES STATUTS');
            foreach ($sig['historique'] as $h) {
                $this->SetFont('helvetica','',8);$this->SetTextColor(80,80,80);
                $line = date('d/m/Y H:i',strtotime($h['changed_at'])).' — '.($h['prenom']??'').' '.($h['nom']??'').
                        ' : '.strtoupper($h['ancien_statut']).' -> '.strtoupper($h['nouveau_statut']);
                if (!empty($h['commentaire'])) $line .= ' ('.$h['commentaire'].')';
                $this->Cell(0,5,$this->_l($line),0,1);
            }
            $this->Ln(4);
        }

        $this->_section('PIECES JOINTES');
        $this->SetFont('helvetica','',9);$this->SetTextColor(60,60,60);
        $this->Cell(0,5,'Enregistrements audio : '.($sig['nb_audio']??0),0,1);
        $this->Cell(0,5,'Documents PDF generes  : '.($sig['nb_pdf']??0),0,1);
        $this->Ln(6);$this->_certif();$this->_sigZone($sig);
    }

    public function incrusterSignature(string $b64, array $info): void
    {
        $data = base64_decode(preg_replace('#^data:image/\w+;base64,#i','',$b64));
        $tmp  = sys_get_temp_dir().'/vr_sig_'.uniqid().'.png';
        file_put_contents($tmp,$data);
        $this->AddPage();
        $this->SetFont('helvetica','B',12);$this->SetTextColor(30,64,175);
        $this->Cell(0,10,'SIGNATURE ELECTRONIQUE',0,1,'C');$this->Ln(4);
        $this->SetFont('helvetica','',9);$this->SetTextColor(60,60,60);
        $this->Cell(0,5,'Signataire : '.$this->_l(trim(($info['prenom']??'').' '.($info['nom']??''))),0,1);
        $this->Cell(0,5,'Date       : '.date('d/m/Y H:i:s',strtotime($info['signed_at']??'now')),0,1);
        $this->Cell(0,5,'Adresse IP : '.($info['ip_signataire']??'N/A'),0,1);$this->Ln(6);
        $y = $this->GetY();$this->SetDrawColor(180,180,180);$this->Rect(40,$y,130,40);
        if (file_exists($tmp)) $this->Image($tmp,42,$y+2,126,36,'PNG');
        $this->Ln(46);
        $this->SetFont('helvetica','',8);$this->SetTextColor(120,120,120);
        $this->MultiCell(0,4,'Ce document a ete signe electroniquement via la plateforme VoxReport.',0,'C');
        @unlink($tmp);
    }

    private function _section(string $t): void
    {
        $this->SetFillColor(240,244,255);$this->SetDrawColor(30,64,175);
        $this->SetFont('helvetica','B',9);$this->SetTextColor(30,64,175);$this->SetLineWidth(.3);
        $this->Cell(0,6,$t,'LB',1,'L',true);$this->SetLineWidth(.2);$this->Ln(2);
    }

    private function _row(string $l, string $v): void
    {
        $this->SetFont('helvetica','B',8);$this->SetTextColor(80,80,80);$this->Cell(42,5,$l.' :',0,0);
        $this->SetFont('helvetica','',8);$this->SetTextColor(0,0,0);$this->Cell(0,5,$this->_l($v),0,1);
    }

    private function _badge(string $s): void
    {
        $m=['nouveau'=>[219,234,254,30,64,175,'NOUVEAU'],'en_cours'=>[254,243,199,146,64,14,'EN COURS'],
            'traite'=>[209,250,229,6,95,70,'TRAITE'],'rejete'=>[254,226,226,153,27,27,'REJETE']];
        $c=$m[$s]??$m['nouveau'];
        $this->SetFillColor($c[0],$c[1],$c[2]);$this->SetTextColor($c[3],$c[4],$c[5]);
        $this->SetFont('helvetica','B',9);$w=40;$this->SetX((210-$w)/2);
        $this->Cell($w,7,'STATUT : '.$c[6],0,1,'C',true);
    }

    private function _certif(): void
    {
        $y=$this->GetY();$this->SetFillColor(249,250,251);$this->SetDrawColor(200,200,200);
        $this->Rect(15,$y,180,18,'FD');$this->SetFont('helvetica','',7);$this->SetTextColor(80,80,80);
        $this->SetXY(17,$y+2);
        $this->MultiCell(176,4,'Je soussigne(e) certifie que les informations contenues dans ce document sont exactes et sinceres. Ce proces-verbal constitue une declaration officielle via VoxReport.',0,'J');
        $this->Ln(4);
    }

    private function _sigZone(array $sig): void
    {
        $this->_section('SIGNATURE DU DECLARANT');
        if (!empty($sig['signature_base64'])) {
            $this->incrusterSignature($sig['signature_base64'],$sig['signature_info']??[]);
        } else {
            $this->SetFont('helvetica','',8);$this->SetTextColor(100,100,100);
            $this->Cell(0,5,'Date et lieu : ______________________________________',0,1);$this->Ln(3);
            $y=$this->GetY();$this->SetDrawColor(180,180,180);$this->Rect(50,$y,110,30);
            $this->SetFont('helvetica','',7);$this->SetXY(50,$y+32);
            $this->Cell(110,4,'Signature electronique ou manuscrite',0,1,'C');$this->Ln(8);
        }
    }

    private function _l(string $s): string
    {
        return mb_convert_encoding($s,'ISO-8859-1','UTF-8');
    }
}
