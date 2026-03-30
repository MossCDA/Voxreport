<?php $pageTitle = 'Signalement #' . str_pad($signalement['id'],6,'0',STR_PAD_LEFT);
require ROOT_PATH . '/app/views/shared/header.php'; ?>

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?= BASE_URL ?>/agent/dashboard" class="btn btn-sm btn-outline-secondary">← Dashboard</a>
    <h4 class="fw-bold mb-0">PV n°<?= str_pad($signalement['id'],6,'0',STR_PAD_LEFT) ?></h4>
    <span class="statut-badge badge-<?= $signalement['statut'] ?>">
        <?= STATUTS[$signalement['statut']]['label'] ?? $signalement['statut'] ?>
    </span>
</div>

<!-- Flash message -->
<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'warning' ? 'warning' : 'danger') ?> py-2 small alert-dismissible fade show">
    <?= htmlspecialchars($flash['message']) ?>
    <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="row g-4">

    <!-- Colonne gauche -->
    <div class="col-lg-8">

        <!-- Infos déclarant -->
        <div class="card card-vr mb-4">
            <div class="card-header py-2 px-3">👤 Déclarant</div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-sm-4">
                        <span class="small text-muted d-block">Nom complet</span>
                        <strong><?= htmlspecialchars($signalement['prenom'] . ' ' . $signalement['nom']) ?></strong>
                    </div>
                    <div class="col-sm-4">
                        <span class="small text-muted d-block">Email</span>
                        <span><?= htmlspecialchars($signalement['email']) ?></span>
                    </div>
                    <div class="col-sm-2">
                        <span class="small text-muted d-block">Langue</span>
                        <span><?= htmlspecialchars($signalement['langue']) ?></span>
                    </div>
                    <div class="col-sm-2">
                        <span class="small text-muted d-block">Date</span>
                        <span><?= date('d/m/Y H:i', strtotime($signalement['created_at'])) ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transcription -->
        <div class="card card-vr mb-4">
            <div class="card-header py-2 px-3">🗣 Transcription vocale</div>
            <div class="card-body p-4">
                <h6 class="fw-bold mb-3"><?= htmlspecialchars($signalement['titre']) ?></h6>
                <div style="background:#f8fafc;border-radius:8px;padding:1rem;font-size:.92rem;line-height:1.7;border:1px solid #e2e8f0;max-height:300px;overflow-y:auto;">
                    <?= nl2br(htmlspecialchars($signalement['transcription'])) ?>
                </div>
            </div>
        </div>

        <!-- Historique statuts -->
        <div class="card card-vr">
            <div class="card-header py-2 px-3">🕒 Historique des statuts</div>
            <div class="card-body p-0">
                <?php if (empty($historique)): ?>
                    <p class="text-muted text-center py-3 small">Aucun changement de statut enregistré.</p>
                <?php else: ?>
                <ul class="list-group list-group-flush">
                    <?php foreach ($historique as $h): ?>
                    <li class="list-group-item py-2 px-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <span class="statut-badge badge-<?= $h['ancien_statut'] ?>">
                                    <?= STATUTS[$h['ancien_statut']]['label'] ?? $h['ancien_statut'] ?>
                                </span>
                                <span class="mx-1 text-muted">→</span>
                                <span class="statut-badge badge-<?= $h['nouveau_statut'] ?>">
                                    <?= STATUTS[$h['nouveau_statut']]['label'] ?? $h['nouveau_statut'] ?>
                                </span>
                                <?php if ($h['commentaire']): ?>
                                    <span class="text-muted small ms-2">— <?= htmlspecialchars($h['commentaire']) ?></span>
                                <?php endif; ?>
                            </div>
                            <span class="text-muted small">
                                <?= htmlspecialchars($h['prenom'] . ' ' . $h['nom']) ?>
                                — <?= date('d/m/Y H:i', strtotime($h['changed_at'])) ?>
                            </span>
                        </div>
                    </li>
                    <?php endforeach; ?>
                </ul>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Colonne droite -->
    <div class="col-lg-4">

        <!-- Changer le statut -->
        <div class="card card-vr mb-4">
            <div class="card-header py-2 px-3">⚡ Changer le statut</div>
            <div class="card-body p-3">
                <form method="POST"
                      action="<?= BASE_URL ?>/agent/signalement/<?= $signalement['id'] ?>/statut">
                    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nouveau statut</label>
                        <select name="statut" class="form-select form-select-sm">
                            <?php foreach ($statuts as $key => $s): ?>
                                <option value="<?= $key ?>"
                                    <?= $signalement['statut'] === $key ? 'selected' : '' ?>>
                                    <?= $s['label'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Commentaire <span class="text-muted">(optionnel)</span></label>
                        <textarea name="commentaire" class="form-control form-control-sm" rows="3"
                                  placeholder="Motif du changement, observations…"></textarea>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-vr btn-sm">✅ Enregistrer le statut</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Documents -->
        <div class="card card-vr mb-4">
            <div class="card-header py-2 px-3">📄 Documents PDF</div>
            <div class="card-body p-3">
                <?php if (empty($documents)): ?>
                    <p class="text-muted small text-center mb-0">Aucun document.</p>
                <?php else: ?>
                    <?php foreach ($documents as $doc): ?>
                    <div class="d-flex justify-content-between align-items-center py-1 border-bottom">
                        <span class="small text-truncate me-2" title="<?= htmlspecialchars($doc['nom_fichier']) ?>">
                            📄 <?= htmlspecialchars(substr($doc['nom_fichier'], 0, 28)) ?>…
                        </span>
                        <a href="<?= BASE_URL ?>/uploads/pdf/<?= htmlspecialchars($doc['nom_fichier']) ?>"
                           class="btn btn-sm btn-outline-primary flex-shrink-0" target="_blank">⬇</a>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Signature -->
        <div class="card card-vr">
            <div class="card-header py-2 px-3">✍ Signature</div>
            <div class="card-body p-3">
                <?php if ($signature): ?>
                    <div class="text-center">
                        <span class="badge bg-success mb-2">✅ Signé</span>
                        <p class="small text-muted mb-1">
                            Par : <strong><?= htmlspecialchars($signature['prenom'] . ' ' . $signature['nom']) ?></strong>
                        </p>
                        <p class="small text-muted mb-0">
                            Le : <?= date('d/m/Y à H:i', strtotime($signature['signed_at'])) ?>
                        </p>
                    </div>
                <?php else: ?>
                    <p class="text-muted small text-center mb-0">
                        <span class="badge bg-warning text-dark">⏳ Non signé</span>
                    </p>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<?php require ROOT_PATH . '/app/views/shared/footer.php'; ?>
