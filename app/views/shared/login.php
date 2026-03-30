<?php $pageTitle='Connexion';require ROOT_PATH.'/app/views/shared/header.php';?>
<div class="row justify-content-center mt-5"><div class="col-md-5 col-lg-4">
<div class="text-center mb-4"><div style="font-size:2.8rem">🎙</div><h2 class="fw-bold" style="color:var(--vr-blue)">VoxReport</h2><p class="text-muted small">Plateforme de signalement vocal multilingue</p></div>
<div class="card card-vr"><div class="card-header text-center py-3">Connexion</div><div class="card-body p-4">
<?php if(!empty($error)):?><div class="alert alert-danger py-2 small"><?= htmlspecialchars($error)?></div><?php endif;?>
<form method="POST" action="<?= BASE_URL?>/login">
<input type="hidden" name="csrf_token" value="<?= Auth::csrfToken()?>">
<div class="mb-3"><label class="form-label fw-semibold small">Email</label><input type="email" name="email" class="form-control" value="<?= htmlspecialchars($old['email']??'')?>" required autofocus></div>
<div class="mb-4"><label class="form-label fw-semibold small">Mot de passe</label>
<div class="input-group"><input type="password" name="password" id="pwd" class="form-control" required>
<button type="button" class="btn btn-outline-secondary" onclick="document.getElementById('pwd').type=document.getElementById('pwd').type==='password'?'text':'password'">👁</button></div></div>
<div class="d-grid"><button type="submit" class="btn btn-vr btn-lg">Se connecter</button></div>
</form>
<hr class="my-3"><p class="text-center text-muted small mb-1">Pas de compte ? <a href="<?= BASE_URL?>/register" class="fw-semibold">S'inscrire</a></p>
<p class="text-center text-muted small mb-0"><em>Admin par défaut :</em> <code>admin@voxreport.fr</code> / <code>Admin1234!</code></p>
</div></div></div></div>
<?php require ROOT_PATH.'/app/views/shared/footer.php';?>
