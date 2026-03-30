<?php
// ============================================================
//  VoxReport — Point d'entrée unique
// ============================================================

define('ROOT_PATH', dirname(__DIR__));

require ROOT_PATH . '/config/config.php';
require ROOT_PATH . '/app/core/Database.php';
require ROOT_PATH . '/app/core/Model.php';
require ROOT_PATH . '/app/core/Auth.php';
require ROOT_PATH . '/app/core/Router.php';

require ROOT_PATH . '/app/models/UtilisateurModel.php';
require ROOT_PATH . '/app/models/SignalementModel.php';
require ROOT_PATH . '/app/models/DocumentPdfModel.php';
require ROOT_PATH . '/app/models/SignatureModel.php';

require ROOT_PATH . '/app/controllers/AuthController.php';
require ROOT_PATH . '/app/controllers/CitoyenController.php';
require ROOT_PATH . '/app/controllers/AgentController.php';
require ROOT_PATH . '/app/controllers/AdminController.php';
require ROOT_PATH . '/app/controllers/SignatureController.php';

Auth::start();

$router = new Router();

// ---- Auth ----
$router->get( '/login',    fn() => (new AuthController())->loginForm());
$router->post('/login',    fn() => (new AuthController())->loginPost());
$router->get( '/register', fn() => (new AuthController())->registerForm());
$router->post('/register', fn() => (new AuthController())->registerPost());
$router->get( '/logout',   fn() => (new AuthController())->logout());

// ---- Accueil → redirect ----
$router->get('/', function() {
    if (!Auth::check()) { header('Location: ' . BASE_URL . '/login'); exit; }
    $role = Auth::user()['role'];
    if ($role === 'administrateur') header('Location: ' . BASE_URL . '/admin/dashboard');
    elseif ($role === 'agent')      header('Location: ' . BASE_URL . '/agent/dashboard');
    else                            header('Location: ' . BASE_URL . '/citoyen/dashboard');
    exit;
});

// ---- Citoyen ----
$router->get( '/citoyen/dashboard',               fn() => (new CitoyenController())->dashboard());
$router->get( '/citoyen/signalement/new',         fn() => (new CitoyenController())->newForm());
$router->post('/citoyen/signalement',             fn() => (new CitoyenController())->store());
$router->get( '/citoyen/signalement/{id}',        fn($p) => (new CitoyenController())->detail($p));
$router->get( '/citoyen/signalement/{id}/signer', fn($p) => (new SignatureController())->index($p));

// ---- Signature JSON ----
$router->post('/signature/signer', fn() => (new SignatureController())->signer());

// ---- Agent ----
$router->get( '/agent/dashboard',                  fn() => (new AgentController())->dashboard());
$router->get( '/agent/signalement/{id}',           fn($p) => (new AgentController())->detail($p));
$router->post('/agent/signalement/{id}/statut',    fn($p) => (new AgentController())->changerStatut($p));
$router->get( '/agent/signalement/{id}/pdf',       fn($p) => (new AgentController())->telechargerPdf($p));

// ---- Admin ----
$router->get( '/admin/dashboard',                  fn() => (new AdminController())->dashboard());
$router->get( '/admin/utilisateurs',               fn() => (new AdminController())->utilisateurs());
$router->post('/admin/utilisateur/{id}/role',      fn($p) => (new AdminController())->changerRole($p));
$router->post('/admin/utilisateur/{id}/toggle',    fn($p) => (new AdminController())->toggleActif($p));

$router->dispatch();
