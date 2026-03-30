<?php $pageTitle = 'Administration'; require ROOT_PATH . '/app/views/shared/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Administration ⚙️</h4>
        <p class="text-muted small mb-0">Vue globale de la plateforme</p>
    </div>
    <a href="<?= BASE_URL ?>/admin/utilisateurs" class="btn btn-vr">
        👥 Gérer les utilisateurs
    </a>
</div>

<!-- Flash -->
<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'warning' ?> py-2 small alert-dismissible fade show">
    <?= htmlspecialchars($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Stats signalements -->
<h6 class="fw-bold text-muted text-uppercase small mb-3 mt-2">📊 Signalements</h6>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card stat-blue">
            <div class="stat-value"><?= $statsCounts['total'] ?></div>
            <div class="stat-label">Total</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#1e40af,#6366f1)">
            <div class="stat-value"><?= $statsCounts['nouveau'] ?></div>
            <div class="stat-label">Nouveaux</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-yellow">
            <div class="stat-value"><?= $statsCounts['en_cours'] ?></div>
            <div class="stat-label">En cours</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card stat-green">
            <div class="stat-value"><?= $statsCounts['traite'] ?></div>
            <div class="stat-label">Traités</div>
        </div>
    </div>
</div>

<!-- Stats utilisateurs -->
<h6 class="fw-bold text-muted text-uppercase small mb-3">👥 Utilisateurs</h6>
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#374151,#6b7280)">
            <div class="stat-value"><?= $userStats['total'] ?? 0 ?></div>
            <div class="stat-label">Total comptes</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#0369a1,#38bdf8)">
            <div class="stat-value"><?= $userStats['citoyen'] ?? 0 ?></div>
            <div class="stat-label">Citoyens</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#7c3aed,#a78bfa)">
            <div class="stat-value"><?= $userStats['agent'] ?? 0 ?></div>
            <div class="stat-label">Agents</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#b45309,#fbbf24)">
            <div class="stat-value"><?= $userStats['administrateur'] ?? 0 ?></div>
            <div class="stat-label">Admins</div>
        </div>
    </div>
</div>

<div class="row g-4">

    <!-- Graphique répartition statuts -->
    <div class="col-lg-5">
        <div class="card card-vr h-100">
            <div class="card-header py-2 px-3">📈 Répartition des statuts</div>
            <div class="card-body d-flex align-items-center justify-content-center p-4">
                <?php if ($statsCounts['total'] > 0): ?>
                <canvas id="chart-statuts" width="260" height="260"></canvas>
                <?php else: ?>
                <p class="text-muted text-center small">Aucun signalement enregistré.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Derniers signalements -->
    <div class="col-lg-7">
        <div class="card card-vr h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-2 px-3">
                <span>🕒 Derniers signalements</span>
                <a href="<?= BASE_URL ?>/agent/dashboard" class="btn btn-sm btn-outline-primary">Voir tout</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($derniers)): ?>
                <p class="text-muted text-center py-4 small">Aucun signalement.</p>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-vr table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Citoyen</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($derniers as $s): ?>
                            <tr>
                                <td>
                                    <a href="<?= BASE_URL ?>/agent/signalement/<?= $s['id'] ?>"
                                       class="text-decoration-none fw-semibold text-dark small">
                                        <?= htmlspecialchars(mb_substr($s['titre'], 0, 35)) ?>…
                                    </a>
                                </td>
                                <td class="small"><?= htmlspecialchars($s['prenom'] . ' ' . $s['nom']) ?></td>
                                <td>
                                    <span class="statut-badge badge-<?= $s['statut'] ?>">
                                        <?= STATUTS[$s['statut']]['label'] ?? $s['statut'] ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= date('d/m/Y', strtotime($s['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php if ($statsCounts['total'] > 0): ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chart-statuts'), {
    type: 'doughnut',
    data: {
        labels: ['Nouveau', 'En cours', 'Traité', 'Rejeté'],
        datasets: [{
            data: [
                <?= $statsCounts['nouveau'] ?>,
                <?= $statsCounts['en_cours'] ?>,
                <?= $statsCounts['traite'] ?>,
                <?= $statsCounts['rejete'] ?>
            ],
            backgroundColor: ['#3b82f6','#f59e0b','#10b981','#f87171'],
            borderWidth: 0,
            hoverOffset: 8
        }]
    },
    options: {
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom', labels: { padding: 16, font: { size: 12 } } }
        }
    }
});
</script>
<?php endif; ?>

<?php require ROOT_PATH . '/app/views/shared/footer.php'; ?>
