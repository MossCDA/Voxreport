<?php
// ============================================================
//  VoxReport — AgentController
//  GET  /agent/dashboard              → tableau de bord filtrable
//  GET  /agent/signalement/{id}       → détail d'un signalement
//  POST /agent/signalement/{id}/statut → changer le statut
//  GET  /agent/signalement/{id}/pdf   → télécharger le PDF
// ============================================================

class AgentController
{
    private SignalementModel $sigModel;
    private DocumentPdfModel $docModel;
    private SignatureModel   $signaModel;

    public function __construct()
    {
        Auth::requireRole('agent', 'administrateur');
        $this->sigModel   = new SignalementModel();
        $this->docModel   = new DocumentPdfModel();
        $this->signaModel = new SignatureModel();
    }

    // ---- Dashboard ----
    public function dashboard(): void
    {
        $user = Auth::user();

        // Filtres GET
        $filters = [
            'statut'      => $_GET['statut']      ?? '',
            'langue_code' => $_GET['langue_code'] ?? '',
            'search'      => $_GET['search']      ?? '',
        ];

        $signalements = $this->sigModel->getAll(array_filter($filters));

        // Stats pour les compteurs
        $statsCounts = $this->_buildStats();

        $langues = LANGUES;
        $statuts = STATUTS;

        require ROOT_PATH . '/app/views/agent/dashboard.php';
    }

    // ---- Détail signalement ----
    public function detail(array $params): void
    {
        $id          = (int)($params['id'] ?? 0);
        $signalement = $this->sigModel->findById($id);

        if (!$signalement) {
            http_response_code(404);
            require ROOT_PATH . '/app/views/shared/404.php';
            return;
        }

        $historique = $this->sigModel->getHistorique($id);
        $documents  = $this->docModel->findBySignalement($id);
        $doc        = $this->docModel->getLatestBySignalement($id);
        $signature  = $doc ? $this->signaModel->findByDocument((int)$doc['id']) : false;
        $user       = Auth::user();
        $statuts    = STATUTS;

        $flash = $_SESSION['agent_flash'] ?? null;
        unset($_SESSION['agent_flash']);

        require ROOT_PATH . '/app/views/agent/detail_signalement.php';
    }

    // ---- POST : changer le statut ----
    public function changerStatut(array $params): void
    {
        Auth::start();

        if (!Auth::checkCsrf($_POST['csrf_token'] ?? '')) {
            $this->flashRedirect('Token CSRF invalide.', 'error', $params['id']);
            return;
        }

        $id           = (int)($params['id'] ?? 0);
        $nouveauStatut = trim($_POST['statut']      ?? '');
        $commentaire   = trim($_POST['commentaire'] ?? '');
        $user          = Auth::user();

        if (!array_key_exists($nouveauStatut, STATUTS)) {
            $this->flashRedirect('Statut invalide.', 'error', $id);
            return;
        }

        $signalement = $this->sigModel->findById($id);
        if (!$signalement) {
            $this->flashRedirect('Signalement introuvable.', 'error', $id);
            return;
        }

        if ($signalement['statut'] === $nouveauStatut) {
            $this->flashRedirect('Le statut est déjà "' . STATUTS[$nouveauStatut]['label'] . '".', 'warning', $id);
            return;
        }

        $this->sigModel->changerStatut($id, $nouveauStatut, (int)$user['id'], $commentaire);

        $this->flashRedirect(
            'Statut mis à jour : ' . STATUTS[$nouveauStatut]['label'],
            'success',
            $id
        );
    }

    // ---- Téléchargement PDF ----
    public function telechargerPdf(array $params): void
    {
        $id  = (int)($params['id'] ?? 0);
        $doc = $this->docModel->getLatestBySignalement($id);

        if (!$doc) {
            http_response_code(404);
            die('Aucun PDF disponible pour ce signalement.');
        }

        $chemin = UPLOAD_PATH . '/pdf/' . basename($doc['nom_fichier']);

        if (!file_exists($chemin)) {
            http_response_code(404);
            die('Fichier PDF introuvable sur le serveur.');
        }

        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . $doc['nom_fichier'] . '"');
        header('Content-Length: ' . filesize($chemin));
        header('Cache-Control: private');
        readfile($chemin);
        exit;
    }

    // ---- Helpers ----
    private function _buildStats(): array
    {
        $rows   = $this->sigModel->countByStatut();
        $counts = ['total' => 0, 'nouveau' => 0, 'en_cours' => 0, 'traite' => 0, 'rejete' => 0];
        foreach ($rows as $r) {
            $counts[$r['statut']] = (int)$r['total'];
            $counts['total']     += (int)$r['total'];
        }
        return $counts;
    }

    private function flashRedirect(string $message, string $type, int $sigId): void
    {
        Auth::start();
        $_SESSION['agent_flash'] = ['message' => $message, 'type' => $type];
        header('Location: ' . BASE_URL . '/agent/signalement/' . $sigId);
        exit;
    }
}
