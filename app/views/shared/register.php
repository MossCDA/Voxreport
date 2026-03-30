<?php $pageTitle='Inscription';require ROOT_PATH.'/app/views/shared/header.php';?>
<div class="row justify-content-center mt-4"><div class="col-md-6 col-lg-5">
<div class="text-center mb-4"><div style="font-size:2.5rem">🎙</div><h2 class="fw-bold" style="color:var(--vr-blue)">Créer un compte</h2></div>
<div class="card card-vr"><div class="card-header text-center py-3">Inscription</div><div class="card-body p-4">
<?php if(!empty($error)):?><div class="alert alert-danger py-2 small"><?= htmlspecialchars($error)?></div><?php endif;?>
<form method="POST" action="<?= BASE_URL?>/register">
<input type="hidden" name="csrf_token" value="<?= Auth::csrfToken()?>">
<div class="row g-3 mb-3">
<div class="col-6"><label class="form-label fw-semibold small">Prénom</label><input type="text" name="prenom" class="form-control" value="<?= htmlspecialchars($old['prenom']??'')?>" required autofocus></div>
<div class="col-6"><label class="form-label fw-semibold small">Nom</label><input type="text" name="nom" class="form-control" value="<?= htmlspecialchars($old['nom']??'')?>" required></div>
</div>
<div class="mb-3"><label class="form-label fw-semibold small">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email']??'')?>" required></div>
<div class="mb-3"><label class="form-label fw-semibold small">Mot de passe</label>
<div class="input-group"><input type="password" name="password" id="p1" class="form-control" required>
<button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('p1').type=document.getElementById('p1').type==='password'?'text':'password'">👁</button></div>
<div class="form-text">8 car. min., 1 majuscule, 1 chiffre.</div></div>
<div class="mb-4"><label class="form-label fw-semibold small">Confirmer</label>
<div class="input-group"><input type="password" name="confirm" id="p2" class="form-control" required>
<button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('p2').type=document.getElementById('p2').type==='password'?'text':'password'">👁</button></div></div>
<div class="d-grid"><button type="submit" class="btn btn-vr btn-lg">Créer mon compte</button></div>
</form>
<hr class="my-3"><p class="text-center text-muted small mb-0">Déjà inscrit ? <a href="<?= BASE_URL?>/login" class="fw-semibold">Se connecter</a></p>
</div></div></div></div>
<?php require ROOT_PATH.'/app/views/shared/footer.php';?>
