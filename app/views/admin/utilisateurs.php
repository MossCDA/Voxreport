<?php $pageTitle = 'Gestion des utilisateurs'; require ROOT_PATH . '/app/views/shared/header.php'; ?>

<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?= BASE_URL ?>/admin/dashboard" class="btn btn-sm btn-outline-secondary">← Dashboard</a>
    <h4 class="fw-bold mb-0">Gestion des utilisateurs 👥</h4>
    <span class="badge bg-secondary ms-1"><?= count($utilisateurs) ?></span>
</div>

<!-- Flash -->
<?php if ($flash): ?>
<div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : ($flash['type'] === 'warning' ? 'warning' : 'danger') ?> py-2 small alert-dismissible fade show">
    <?= htmlspecialchars($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="card card-vr">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-vr table-hover mb-0">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Utilisateur</th>
                        <th>Email</th>
                        <th>Rôle actuel</th>
                        <th>Statut</th>
                        <th>Inscription</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $u):
                        $isSelf = (int)Auth::user()['id'] === (int)$u['id'];
                    ?>
                    <tr class="<?= !$u['actif'] ? 'table-secondary opacity-75' : '' ?>">
                        <td class="text-muted small"><?= $u['id'] ?></td>
                        <td>
                            <strong><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></strong>
                            <?php if ($isSelf): ?>
                                <span class="badge bg-info text-dark ms-1 small">Vous</span>
                            <?php endif; ?>
                        </td>
                        <td class="small"><?= htmlspecialchars($u['email']) ?></td>
                        <td>
                            <?php
                            $roleColors = [
                                'citoyen'       => 'bg-primary',
                                'agent'         => 'bg-purple',
                                'administrateur'=> 'bg-warning text-dark',
                            ];
                            $rc = $roleColors[$u['role_libelle']] ?? 'bg-secondary';
                            ?>
                            <span class="badge <?= $rc ?>"><?= htmlspecialchars($u['role_libelle']) ?></span>
                        </td>
                        <td>
                            <?php if ($u['actif']): ?>
                                <span class="badge bg-success">✅ Actif</span>
                            <?php else: ?>
                                <span class="badge bg-danger">🚫 Désactivé</span>
                            <?php endif; ?>
                        </td>
                        <td class="text-muted small"><?= date('d/m/Y', strtotime($u['created_at'])) ?></td>
                        <td>
                            <div class="d-flex gap-1 justify-content-center flex-wrap">

                                <!-- Changer le rôle -->
                                <?php if (!$isSelf): ?>
                                <button type="button"
                                        class="btn btn-sm btn-outline-primary"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-role-<?= $u['id'] ?>"
                                        title="Changer le rôle">
                                    🎭 Rôle
                                </button>

                                <!-- Toggle actif -->
                                <form method="POST"
                                      action="<?= BASE_URL ?>/admin/utilisateur/<?= $u['id'] ?>/toggle"
                                      onsubmit="return confirm('<?= $u['actif'] ? 'Désactiver' : 'Réactiver' ?> ce compte ?')">
                                    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                    <button type="submit"
                                            class="btn btn-sm <?= $u['actif'] ? 'btn-outline-danger' : 'btn-outline-success' ?>"
                                            title="<?= $u['actif'] ? 'Désactiver' : 'Réactiver' ?>">
                                        <?= $u['actif'] ? '🚫' : '✅' ?>
                                    </button>
                                </form>
                                <?php else: ?>
                                <span class="text-muted small fst-italic">—</span>
                                <?php endif; ?>

                            </div>
                        </td>
                    </tr>

                    <!-- Modal changement de rôle -->
                    <?php if (!$isSelf): ?>
                    <div class="modal fade" id="modal-role-<?= $u['id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-dialog-centered modal-sm">
                            <div class="modal-content">
                                <div class="modal-header py-2">
                                    <h6 class="modal-title">Changer le rôle</h6>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <form method="POST"
                                      action="<?= BASE_URL ?>/admin/utilisateur/<?= $u['id'] ?>/role">
                                    <input type="hidden" name="csrf_token" value="<?= Auth::csrfToken() ?>">
                                    <div class="modal-body">
                                        <p class="small text-muted mb-2">
                                            Utilisateur : <strong><?= htmlspecialchars($u['prenom'] . ' ' . $u['nom']) ?></strong>
                                        </p>
                                        <select name="role_id" class="form-select form-select-sm">
                                            <?php foreach ($roles as $rid => $rlibelle): ?>
                                            <option value="<?= $rid ?>"
                                                <?= $u['role_id'] == $rid ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($rlibelle) ?>
                                            </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="modal-footer py-2">
                                        <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                        <button type="submit" class="btn btn-sm btn-vr">Enregistrer</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.bg-purple { background-color: #7c3aed !important; color: #fff; }
</style>

<?php require ROOT_PATH . '/app/views/shared/footer.php'; ?>
