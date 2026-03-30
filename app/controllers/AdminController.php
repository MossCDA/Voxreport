<?php
// ============================================================
//  VoxReport — AdminController
//  GET  /admin/dashboard          → stats globales
//  GET  /admin/utilisateurs       → liste des utilisateurs
//  POST /admin/utilisateur/{id}/role   → changer le rôle
//  POST /admin/utilisateur/{id}/toggle → activer/désactiver
// ============================================================

class AdminController
{
    private UtilisateurModel $userModel;
    private SignalementModel $sigModel;

    public function __construct()
    {
        Auth::requireRole('administrateur');
        $this->userModel = new UtilisateurModel();
        $this->sigModel  = new SignalementModel();
    }

    // ---- Dashboard stats ----
    public function dashboard(): void
    {
        $user = Auth::user();

        // Signalements par statut
        $rows         = $this->sigModel->countByStatut();
        $statsCounts  = ['total' => 0, 'nouveau' => 0, 'en_cours' => 0, 'traite' => 0, 'rejete' => 0];
        foreach ($rows as $r) {
            $statsCounts[$r['statut']] = (int)$r['total'];
            $statsCounts['total']     += (int)$r['total'];
        }

        // Utilisateurs par rôle
        $roleRows  = $this->userModel->countByRole();
        $userStats = [];
        foreach ($roleRows as $r) {
            $userStats[$r['libelle']] = (int)$r['total'];
        }
        $userStats['total'] = array_sum($userStats);

        // 10 derniers signalements
        $derniers = $this->sigModel->getAll([]);
        $derniers = array_slice($derniers, 0, 10);

        $flash = $_SESSION['admin_flash'] ?? null;
        unset($_SESSION['admin_flash']);

        require ROOT_PATH . '/app/views/admin/dashboard.php';
    }

    // ---- Liste utilisateurs ----
    public function utilisateurs(): void
    {
        $user         = Auth::user();
        $utilisateurs = $this->userModel->getAll();

        $roles = [
            1 => 'citoyen',
            2 => 'agent',
            3 => 'administrateur',
        ];

        $flash = $_SESSION['admin_flash'] ?? null;
        unset($_SESSION['admin_flash']);

        require ROOT_PATH . '/app/views/admin/utilisateurs.php';
    }

    // ---- POST : changer le rôle ----
    public function changerRole(array $params): void
    {
        Auth::start();

        if (!Auth::checkCsrf($_POST['csrf_token'] ?? '')) {
            $this->flash('Token CSRF invalide.', 'error');
            header('Location: ' . BASE_URL . '/admin/utilisateurs');
            exit;
        }

        $uid    = (int)($params['id'] ?? 0);
        $roleId = (int)($_POST['role_id'] ?? 0);

        if (!in_array($roleId, [1, 2, 3], true)) {
            $this->flash('Rôle invalide.', 'error');
            header('Location: ' . BASE_URL . '/admin/utilisateurs');
            exit;
        }

        // Empêcher l'admin de se rétrograder lui-même
        $current = Auth::user();
        if ((int)$current['id'] === $uid) {
            $this->flash('Vous ne pouvez pas modifier votre propre rôle.', 'warning');
            header('Location: ' . BASE_URL . '/admin/utilisateurs');
            exit;
        }

        $this->userModel->updateRole($uid, $roleId);
        $this->flash('Rôle mis à jour avec succès.', 'success');
        header('Location: ' . BASE_URL . '/admin/utilisateurs');
        exit;
    }

    // ---- POST : activer / désactiver ----
    public function toggleActif(array $params): void
    {
        Auth::start();

        if (!Auth::checkCsrf($_POST['csrf_token'] ?? '')) {
            $this->flash('Token CSRF invalide.', 'error');
            header('Location: ' . BASE_URL . '/admin/utilisateurs');
            exit;
        }

        $uid     = (int)($params['id'] ?? 0);
        $current = Auth::user();

        if ((int)$current['id'] === $uid) {
            $this->flash('Vous ne pouvez pas désactiver votre propre compte.', 'warning');
            header('Location: ' . BASE_URL . '/admin/utilisateurs');
            exit;
        }

        $this->userModel->toggleActif($uid);
        $this->flash('Statut du compte mis à jour.', 'success');
        header('Location: ' . BASE_URL . '/admin/utilisateurs');
        exit;
    }

    // ---- Helpers ----
    private function flash(string $message, string $type): void
    {
        Auth::start();
        $_SESSION['admin_flash'] = ['message' => $message, 'type' => $type];
    }
}
