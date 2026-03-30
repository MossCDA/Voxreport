<?php $pageTitle='Mes signalements';require ROOT_PATH.'/app/views/shared/header.php';?>
<div class="d-flex justify-content-between align-items-center mb-4">
<div><h4 class="fw-bold mb-0">Bonjour, <?= htmlspecialchars($user['prenom'])?> 👋</h4><p class="text-muted small mb-0">Tableau de bord citoyen</p></div>
<a href="<?= BASE_URL?>/citoyen/signalement/new" class="btn btn-vr">➕ Nouveau signalement</a>
</div>
<div class="row g-3 mb-4">
<div class="col-6 col-md-3"><div class="stat-card stat-blue"><div class="stat-value"><?= $stats['total']?></div><div class="stat-label">Total</div></div></div>
<div class="col-6 col-md-3"><div class="stat-card stat-yellow"><div class="stat-value"><?= ($stats['nouveau']??0)+($stats['en_cours']??0)?></div><div class="stat-label">En attente</div></div></div>
<div class="col-6 col-md-3"><div class="stat-card stat-green"><div class="stat-value"><?= $stats['traite']??0?></div><div class="stat-label">Traités</div></div></div>
<div class="col-6 col-md-3"><div class="stat-card stat-red"><div class="stat-value"><?= $stats['rejete']??0?></div><div class="stat-label">Rejetés</div></div></div>
</div>
<div class="card card-vr">
<div class="card-header d-flex justify-content-between py-2 px-3"><span>Mes signalements</span><span class="badge bg-light text-dark"><?= count($signalements)?></span></div>
<div class="card-body p-0">
<?php if(empty($signalements)):?>
<div class="text-center py-5 text-muted"><div style="font-size:3rem">📭</div><p class="mt-2">Aucun signalement.</p><a href="<?= BASE_URL?>/citoyen/signalement/new" class="btn btn-vr btn-sm">Premier signalement</a></div>
<?php else:?>
<div class="table-responsive"><table class="table table-vr table-hover mb-0">
<thead><tr><th>N° PV</th><th>Titre</th><th>Langue</th><th>Statut</th><th>Date</th><th>PDF</th><th></th></tr></thead>
<tbody>
<?php foreach($signalements as $s):?>
<tr>
<td class="text-muted"><?= str_pad($s['id'],6,'0',STR_PAD_LEFT)?></td>
<td class="fw-semibold"><?= htmlspecialchars($s['titre'])?></td>
<td><?= htmlspecialchars($s['langue'])?></td>
<td><span class="statut-badge badge-<?= $s['statut']?>"><?= STATUTS[$s['statut']]['label']??$s['statut']?></span></td>
<td class="text-muted"><?= date('d/m/Y H:i',strtotime($s['created_at']))?></td>
<td><?= $s['nb_pdf']>0?'<span class="badge bg-success">✓ PDF</span>':'<span class="badge bg-secondary">—</span>'?></td>
<td><a href="<?= BASE_URL?>/citoyen/signalement/<?= $s['id']?>" class="btn btn-sm btn-outline-primary">Voir</a></td>
</tr>
<?php endforeach;?>
</tbody></table></div>
<?php endif;?>
</div></div>
<?php require ROOT_PATH.'/app/views/shared/footer.php';?>
