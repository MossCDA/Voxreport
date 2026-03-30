<?php $pageTitle = 'Dashboard Agent'; require ROOT_PATH . '/app/views/shared/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-0">Dashboard Agent 🛡</h4>
        <p class="text-muted small mb-0">Bonjour <?= htmlspecialchars($user['prenom']) ?> — gestion des signalements</p>
    </div>
</div>

<!-- Stats -->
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

<!-- Filtres -->
<div class="card card-vr mb-4">
    <div class="card-body p-3">
        <form method="GET" action="<?= BASE_URL ?>/agent/dashboard" class="row g-2 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-semibold mb-1">Recherche</label>
                <input type="text" name="search" class="form-control form-control-sm"
                       placeholder="Titre, nom, prénom…"
                       value="<?= htmlspecialchars($filters['search']) ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-semibold mb-1">Statut</label>
                <select name="statut" class="form-select form-select-sm">
                    <option value="">Tous les statuts</option>
                    <?php foreach ($statuts as $key => $s): ?>
                        <option value="<?= $key ?>" <?= $filters['statut'] === $key ? 'selected' : '' ?>>
                            <?= $s['label'] ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-semibold mb-1">Langue</label>
                <select name="langue_code" class="form-select form-select-sm">
                    <option value="">Toutes</option>
                    <?php foreach ($langues as $code => $lib): ?>
                        <option value="<?= $code ?>" <?= $filters['langue_code'] === $code ? 'selected' : '' ?>>
                            <?= $lib ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-2">
                <button type="submit" class="btn btn-vr btn-sm w-100">🔍 Filtrer</button>
                <a href="<?= BASE_URL ?>/agent/dashboard" class="btn btn-outline-secondary btn-sm">✕</a>
            </div>
        </form>
    </div>
</div>

<!-- Tableau -->
<div class="card card-vr">
    <div class="card-header d-flex justify-content-between align-items-center py-2 px-3">
        <span>Signalements</span>
        <span class="badge bg-light text-dark"><?= count($signalements) ?> résultat(s)</span>
    </div>
    <div class="card-body p-0">
        <?php if (empty($signalements)): ?>
            <div class="text-center py-5 text-muted">
                <div style="font-size:2.5rem;">📭</div>
                <p class="mt-2">Aucun signalement ne correspond aux filtres.</p>
                <a href="<?= BASE_URL ?>/agent/dashboard" class="btn btn-outline-secondary btn-sm">Réinitialiser</a>
            </div>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-vr table-hover mb-0">
                <thead>
                    <tr>
                        <th>N° PV</th>
                        <th>Titre</th>
                        <th>Citoyen</th>
                        <th>Langue</th>
                        <th>Statut</th>
                        <th>Date</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($signalements as $s): ?>
                    <tr>
                        <td class="text-muted small"><?= str_pad($s['id'], 6, '0', STR_PAD_LEFT) ?></td>
                        <td>
                            <a href="<?= BASE_URL ?>/agent/signalement/<?= $s['id'] ?>"
                               class="text-decoration-none fw-semibold text-dark">
                                <?= htmlspecialchars($s['titre']) ?>
                            </a>
                        </td>
                        <td>
                            <span class="fw-semibold"><?= htmlspecialchars($s['prenom'] . ' ' . $s['nom']) ?></span><br>
                            <span class="small text-muted"><?= htmlspecialchars($s['email']) ?></span>
                        </td>
                        <td><span class="badge bg-light text-dark"><?= htmlspecialchars($s['langue']) ?></span></td>
                        <td>
                            <span class="statut-badge badge-<?= $s['statut'] ?>">
                                <?= STATUTS[$s['statut']]['label'] ?? $s['statut'] ?>
                            </span>
                        </td>
                        <td class="text-muted small"><?= date('d/m/Y H:i', strtotime($s['created_at'])) ?></td>
                        <td class="text-center">
                            <div class="d-flex gap-1 justify-content-center">
                                <a href="<?= BASE_URL ?>/agent/signalement/<?= $s['id'] ?>"
                                   class="btn btn-sm btn-outline-primary" title="Voir">👁</a>
                                <a href="<?= BASE_URL ?>/agent/signalement/<?= $s['id'] ?>/pdf"
                                   class="btn btn-sm btn-outline-secondary" title="PDF">📄</a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require ROOT_PATH . '/app/views/shared/footer.php'; ?>
