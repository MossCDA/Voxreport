<?php $pageTitle='Signalement #'.str_pad($signalement['id'],6,'0',STR_PAD_LEFT);require ROOT_PATH.'/app/views/shared/header.php';?>
<div class="d-flex align-items-center gap-2 mb-4">
<a href="<?= BASE_URL?>/citoyen/dashboard" class="btn btn-sm btn-outline-secondary">← Retour</a>
<h4 class="fw-bold mb-0">PV n°<?= str_pad($signalement['id'],6,'0',STR_PAD_LEFT)?></h4>
<span class="statut-badge badge-<?= $signalement['statut']?>"><?= STATUTS[$signalement['statut']]['label']??$signalement['statut']?></span>
</div>
<div class="row g-4">
<div class="col-lg-8">
<div class="card card-vr mb-4"><div class="card-header py-2 px-3">📋 Informations</div><div class="card-body p-4">
<div class="row g-3">
<div class="col-sm-6"><span class="small text-muted">Titre</span><p class="fw-semibold mb-0"><?= htmlspecialchars($signalement['titre'])?></p></div>
<div class="col-sm-3"><span class="small text-muted">Langue</span><p class="fw-semibold mb-0"><?= htmlspecialchars($signalement['langue'])?></p></div>
<div class="col-sm-3"><span class="small text-muted">Date</span><p class="fw-semibold mb-0"><?= date('d/m/Y H:i',strtotime($signalement['created_at']))?></p></div>
</div></div></div>
<div class="card card-vr mb-4"><div class="card-header py-2 px-3">🗣 Transcription</div><div class="card-body p-4">
<div style="background:#f8fafc;border-radius:8px;padding:1rem;font-size:.92rem;line-height:1.7;border:1px solid #e2e8f0"><?= nl2br(htmlspecialchars($signalement['transcription']))?></div>
</div></div>
<?php if(!empty($historique)):?>
<div class="card card-vr"><div class="card-header py-2 px-3">🕒 Historique</div><div class="card-body p-0">
<ul class="list-group list-group-flush">
<?php foreach($historique as $h):?>
<li class="list-group-item py-2 px-4">
<div class="d-flex justify-content-between">
<div><span class="statut-badge badge-<?= $h['ancien_statut']?>"><?= STATUTS[$h['ancien_statut']]['label']??$h['ancien_statut']?></span> → <span class="statut-badge badge-<?= $h['nouveau_statut']?>"><?= STATUTS[$h['nouveau_statut']]['label']??$h['nouveau_statut']?></span><?php if($h['commentaire']):?> <span class="text-muted small ms-2">— <?= htmlspecialchars($h['commentaire'])?></span><?php endif;?></div>
<span class="text-muted small"><?= htmlspecialchars($h['prenom'].' '.$h['nom'])?> — <?= date('d/m/Y H:i',strtotime($h['changed_at']))?></span>
</div></li>
<?php endforeach;?>
</ul></div></div>
<?php endif;?>
</div>
<div class="col-lg-4">
<div class="card card-vr mb-4"><div class="card-header py-2 px-3">📄 Documents PDF</div><div class="card-body p-3">
<?php if(empty($documents)):?><p class="text-muted small text-center mb-0">Aucun document.</p>
<?php else: foreach($documents as $d):?>
<div class="d-flex justify-content-between py-1">
<span class="small text-truncate me-2">📄 <?= htmlspecialchars($d['nom_fichier'])?></span>
<a href="<?= BASE_URL?>/uploads/pdf/<?= htmlspecialchars($d['nom_fichier'])?>" class="btn btn-sm btn-outline-primary" target="_blank">⬇</a>
</div>
<?php endforeach; endif;?>
</div></div>
<div class="card card-vr"><div class="card-header py-2 px-3">⚡ Actions</div><div class="card-body p-3 d-grid gap-2">
<?php if($doc&&!$dejaSigne):?>
<a href="<?= BASE_URL?>/citoyen/signalement/<?= $signalement['id']?>/signer" class="btn btn-vr">✍ Signer le document</a>
<?php elseif($dejaSigne):?>
<button class="btn btn-success" disabled>✅ Document signé</button>
<?php endif;?>
<?php if($doc):?>
<a href="<?= BASE_URL?>/uploads/pdf/<?= htmlspecialchars($doc['nom_fichier'])?>" class="btn btn-outline-primary" target="_blank">📄 Télécharger le PDF</a>
<?php endif;?>
</div></div>
</div></div>
<?php require ROOT_PATH.'/app/views/shared/footer.php';?>
