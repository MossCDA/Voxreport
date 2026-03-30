<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle??'VoxReport') ?> — VoxReport</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
:root{--vr-blue:#1e40af;--vr-blue-l:#dbeafe;--vr-green:#16a34a;--vr-red:#dc2626;--vr-gray:#f1f5f9;}
body{background:var(--vr-gray);font-family:'Segoe UI',system-ui,sans-serif;}
.navbar-vr{background:var(--vr-blue);padding:.6rem 1.2rem;}
.navbar-vr .navbar-brand{color:#fff;font-weight:700;font-size:1.15rem;}
.navbar-vr .nav-link{color:rgba(255,255,255,.85);font-size:.9rem;}
.navbar-vr .nav-link:hover{color:#fff;}
.badge-role{font-size:.7rem;padding:.2rem .5rem;border-radius:20px;background:rgba(255,255,255,.2);color:#fff;vertical-align:middle;margin-left:.3rem;}
.card-vr{border:none;border-radius:10px;box-shadow:0 2px 12px rgba(0,0,0,.07);}
.card-vr .card-header{background:var(--vr-blue);color:#fff;border-radius:10px 10px 0 0;font-weight:600;font-size:.9rem;}
.stat-card{border-radius:10px;padding:1.2rem 1.5rem;color:#fff;}
.stat-card .stat-value{font-size:2rem;font-weight:700;line-height:1;}
.stat-card .stat-label{font-size:.82rem;opacity:.85;margin-top:.2rem;}
.stat-blue{background:linear-gradient(135deg,#1e40af,#3b82f6);}
.stat-yellow{background:linear-gradient(135deg,#b45309,#f59e0b);}
.stat-green{background:linear-gradient(135deg,#065f46,#10b981);}
.stat-red{background:linear-gradient(135deg,#991b1b,#f87171);}
.badge-nouveau{background:#dbeafe;color:#1e40af;}
.badge-en_cours{background:#fef9c3;color:#854d0e;}
.badge-traite{background:#dcfce7;color:#166534;}
.badge-rejete{background:#fee2e2;color:#991b1b;}
.statut-badge{border-radius:20px;padding:.2rem .7rem;font-size:.78rem;font-weight:600;}
.btn-vr{background:var(--vr-blue);color:#fff;border:none;}
.btn-vr:hover{background:#1e3a8a;color:#fff;}
.table-vr thead th{background:#f8fafc;font-size:.82rem;color:#64748b;font-weight:600;border-bottom:2px solid #e2e8f0;}
.table-vr tbody tr:hover{background:#f8fafc;}
.table-vr td{vertical-align:middle;font-size:.88rem;}
footer{text-align:center;padding:1.5rem;font-size:.78rem;color:#94a3b8;margin-top:2rem;}
</style>
</head>
<body>
<nav class="navbar navbar-vr d-flex justify-content-between align-items-center">
    <a class="navbar-brand" href="<?= BASE_URL ?>/">🎙 VoxReport</a>
    <div class="d-flex align-items-center gap-3">
        <?php if(Auth::check()):$u=Auth::user(); ?>
        <span class="nav-link"><?= htmlspecialchars($u['prenom'].' '.$u['nom']) ?><span class="badge-role"><?= htmlspecialchars($u['role']) ?></span></span>
        <?php if(Auth::isCitoyen()): ?><a class="nav-link" href="<?= BASE_URL ?>/citoyen/dashboard">Mes signalements</a>
        <?php elseif(Auth::isAgent()): ?><a class="nav-link" href="<?= BASE_URL ?>/agent/dashboard">Dashboard</a>
        <?php elseif(Auth::isAdmin()): ?><a class="nav-link" href="<?= BASE_URL ?>/admin/dashboard">Admin</a><a class="nav-link" href="<?= BASE_URL ?>/admin/utilisateurs">Utilisateurs</a>
        <?php endif; ?>
        <a href="<?= BASE_URL ?>/logout" class="btn btn-sm btn-outline-light">Déconnexion</a>
        <?php else: ?>
        <a href="<?= BASE_URL ?>/login" class="nav-link">Connexion</a>
        <a href="<?= BASE_URL ?>/register" class="btn btn-sm btn-outline-light">S'inscrire</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container-fluid px-4 py-3">
