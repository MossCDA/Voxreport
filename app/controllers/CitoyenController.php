<?php
// ============================================================
//  CitoyenController
// ============================================================
class CitoyenController
{
    private SignalementModel $sigModel;
    private DocumentPdfModel $docModel;
    private SignatureModel   $signaModel;

    public function __construct()
    {
        Auth::requireRole('citoyen','agent','administrateur');
        $this->sigModel   = new SignalementModel();
        $this->docModel   = new DocumentPdfModel();
        $this->signaModel = new SignatureModel();
    }

    public function dashboard(): void
    {
        $user         = Auth::user();
        $signalements = $this->sigModel->findByUserId((int)$user['id']);
        $stats = ['total'=>count($signalements),'nouveau'=>0,'en_cours'=>0,'traite'=>0,'rejete'=>0];
        foreach ($signalements as $s) $stats[$s['statut']] = ($stats[$s['statut']] ?? 0) + 1;
        require ROOT_PATH . '/app/views/citoyen/dashboard.php';
    }

    public function newForm(): void
    {
        Auth::requireRole('citoyen','agent','administrateur');
        $user    = Auth::user();
        $langues = (new class extends Model { public function all():array{ return $this->fetchAll('SELECT * FROM langues ORDER BY id'); } })->all();
        $error   = $_SESSION['sig_error'] ?? null;
        $old     = $_SESSION['sig_old']   ?? [];
        unset($_SESSION['sig_error'], $_SESSION['sig_old']);
        require ROOT_PATH . '/app/views/citoyen/nouveau_signalement.php';
    }

    public function store(): void
    {
        Auth::start();
        if (!Auth::checkCsrf($_POST['csrf_token'] ?? '')) { $this->sigErr('CSRF invalide.',$_POST); return; }
        $titre         = trim($_POST['titre']         ?? '');
        $transcription = trim($_POST['transcription'] ?? '');
        $langueId      = (int)($_POST['langue_id']    ?? 1);
        $user          = Auth::user();
        if (!$titre)         { $this->sigErr('Titre obligatoire.',  $_POST); return; }
        if (!$transcription) { $this->sigErr('Transcription vide.', $_POST); return; }
        $sigId = $this->sigModel->create((int)$user['id'], $langueId, $titre, $transcription);
        $this->_genPDF($sigId);
        header('Location: ' . BASE_URL . '/citoyen/signalement/' . $sigId); exit;
    }

    public function detail(array $params): void
    {
        $id          = (int)($params['id'] ?? 0);
        $signalement = $this->sigModel->findById($id);
        if (!$signalement) { http_response_code(404); require ROOT_PATH.'/app/views/shared/404.php'; return; }
        $historique = $this->sigModel->getHistorique($id);
        $documents  = $this->docModel->findBySignalement($id);
        $doc        = $this->docModel->getLatestBySignalement($id);
        $dejaSigne  = $doc ? $this->signaModel->existsForDocument((int)$doc['id']) : false;
        $user       = Auth::user();
        require ROOT_PATH . '/app/views/citoyen/detail_signalement.php';
    }

    private function _genPDF(int $sigId): void
    {
        try {
            require_once ROOT_PATH . '/app/lib/PVGenerator.php';
            $sig = $this->sigModel->findById($sigId);
            if (!$sig) return;
            $sig['historique'] = []; $sig['nb_audio'] = 0; $sig['nb_pdf'] = 0;
            $pv  = new PVGenerator(); $pv->generer($sig);
            $nom = 'pv_'.$sigId.'_'.date('YmdHis').'.pdf';
            $pv->Output('F', UPLOAD_PATH.'/pdf/'.$nom);
            $this->docModel->create($sigId, 'uploads/pdf/'.$nom, $nom);
        } catch (\Exception $e) { error_log('[VR][PDF]'.$e->getMessage()); }
    }

    private function sigErr(string $m, array $o): void
    {
        Auth::start(); $_SESSION['sig_error']=$m; $_SESSION['sig_old']=$o;
        header('Location:'.BASE_URL.'/citoyen/signalement/new'); exit;
    }
}
