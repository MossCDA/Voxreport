<?php
class SignatureController
{
    private SignatureModel   $sigModel;
    private DocumentPdfModel $docModel;
    private SignalementModel $signaModel;

    public function __construct()
    {
        Auth::require();
        $this->sigModel   = new SignatureModel();
        $this->docModel   = new DocumentPdfModel();
        $this->signaModel = new SignalementModel();
    }

    public function index(array $params): void
    {
        $signaId     = (int)($params['id'] ?? 0);
        $signalement = $this->signaModel->findById($signaId);
        if (!$signalement) { http_response_code(404); require ROOT_PATH.'/app/views/shared/404.php'; return; }
        $doc       = $this->docModel->getLatestBySignalement($signaId);
        $dejaSigne = $doc ? $this->sigModel->existsForDocument((int)$doc['id']) : false;
        $user      = Auth::user();
        require ROOT_PATH . '/app/views/citoyen/signature.php';
    }

    public function signer(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        Auth::require();
        if (!Auth::checkCsrf($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '')) { http_response_code(403); echo json_encode(['error'=>'CSRF invalide.']); return; }
        $body    = json_decode(file_get_contents('php://input'), true);
        $signaId = (int)($body['signalement_id'] ?? 0);
        $docId   = (int)($body['document_id']    ?? 0);
        $sigData = trim($body['signature_data']  ?? '');
        if (!$signaId||!$docId) { http_response_code(422); echo json_encode(['error'=>'Identifiants manquants.']); return; }
        if (!preg_match('#^data:image/png;base64,[A-Za-z0-9+/=]+$#',$sigData)) { http_response_code(422); echo json_encode(['error'=>'Format invalide.']); return; }
        if (strlen(base64_decode(preg_replace('#^data:image/\w+;base64,#i','',$sigData)))<1100) { http_response_code(422); echo json_encode(['error'=>'Signature vide.']); return; }
        $doc = $this->docModel->findById($docId);
        if (!$doc||(int)$doc['signalement_id']!==$signaId) { http_response_code(403); echo json_encode(['error'=>'Accès refusé.']); return; }
        if ($this->sigModel->existsForDocument($docId)) { http_response_code(409); echo json_encode(['error'=>'Déjà signé.']); return; }
        $user = Auth::user();
        $ip   = $_SERVER['HTTP_CLIENT_IP']??$_SERVER['HTTP_X_FORWARDED_FOR']??$_SERVER['REMOTE_ADDR']??'0.0.0.0';
        $this->sigModel->create($docId,(int)$user['id'],$sigData,$ip);
        $nom = $this->_regen($signaId,$docId,$sigData,$user,$ip);
        echo json_encode(['success'=>true,'pdf_url'=>BASE_URL.'/uploads/pdf/'.$nom,'message'=>'Signé avec succès.']);
    }

    private function _regen(int $sid,int $did,string $sig,array $user,string $ip):string
    {
        require_once ROOT_PATH.'/app/lib/PVGenerator.php';
        $s=$this->signaModel->findById($sid);
        $s['historique']=$this->signaModel->getHistorique($sid);
        $s['nb_audio']=0;$s['nb_pdf']=1;
        $s['signature_base64']=$sig;
        $s['signature_info']=['nom'=>$user['nom'],'prenom'=>$user['prenom'],'signed_at'=>date('Y-m-d H:i:s'),'ip_signataire'=>$ip];
        $pv=new PVGenerator();$pv->generer($s);
        $nom='pv_'.$sid.'_signe_'.date('YmdHis').'.pdf';
        $pv->Output('F',UPLOAD_PATH.'/pdf/'.$nom);
        $this->docModel->updateChemin($did,'uploads/pdf/'.$nom,$nom);
        return $nom;
    }
}
