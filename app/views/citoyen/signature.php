<?php $pageTitle='Signer le document';require ROOT_PATH.'/app/views/shared/header.php';?>
<div class="row justify-content-center"><div class="col-lg-7">
<div class="d-flex align-items-center gap-2 mb-4">
<a href="<?= BASE_URL?>/citoyen/signalement/<?= $signalement['id']?>" class="btn btn-sm btn-outline-secondary">← Retour</a>
<h4 class="fw-bold mb-0">Signature électronique</h4>
</div>
<div class="d-flex mb-4">
<?php foreach(['① Dictée','② Transcription','③ PDF généré','④ Signature'] as $i=>$s):?>
<div class="flex-fill text-center py-2 small fw-semibold"
     style="border-bottom:3px solid <?= $i===3?'#1e40af':($i<3?'#16a34a':'#e2e8f0')?>;color:<?= $i===3?'#1e40af':($i<3?'#16a34a':'#94a3b8')?>">
<?= $s?></div>
<?php endforeach;?>
</div>
<div class="mb-4 p-3 rounded" style="background:#dbeafe;border-left:4px solid #1e40af;font-size:.9rem">
<div class="row g-2">
<div class="col-sm-6"><strong>N° PV :</strong> <?= str_pad($signalement['id'],6,'0',STR_PAD_LEFT)?></div>
<div class="col-sm-6"><strong>Statut :</strong> <span class="statut-badge badge-<?= $signalement['statut']?>"><?= STATUTS[$signalement['statut']]['label']??$signalement['statut']?></span></div>
<div class="col-12"><strong>Objet :</strong> <?= htmlspecialchars($signalement['titre'])?></div>
<?php if($doc):?><div class="col-12"><strong>Document :</strong> <a href="<?= BASE_URL?>/uploads/pdf/<?= htmlspecialchars($doc['nom_fichier'])?>" target="_blank">📄 <?= htmlspecialchars($doc['nom_fichier'])?></a></div><?php endif;?>
</div></div>
<?php if($dejaSigne):?>
<div class="text-center py-5"><div style="font-size:4rem">✅</div><h5 class="fw-bold text-success mt-2">Déjà signé</h5>
<?php if($doc):?><a href="<?= BASE_URL?>/uploads/pdf/<?= htmlspecialchars($doc['nom_fichier'])?>" class="btn btn-vr" target="_blank">📄 Télécharger</a><?php endif;?>
<a href="<?= BASE_URL?>/citoyen/dashboard" class="btn btn-outline-secondary ms-2">← Mes signalements</a></div>
<?php else:?>
<div class="card card-vr" id="sig-form">
<div class="card-header py-2 px-3">✍ Votre signature</div>
<div class="card-body p-4">
<p class="text-muted small mb-3">Tracez votre signature avec la souris ou votre doigt.</p>
<canvas id="sig-cvs" style="width:100%;height:180px;border:2px dashed #94a3b8;border-radius:8px;background:#fff;cursor:crosshair;display:block;touch-action:none"></canvas>
<p class="text-center small text-muted mt-1" id="sig-hint">✏ Signez ici</p>
<div class="d-flex gap-2 mt-2 mb-3">
<button type="button" class="btn btn-sm btn-outline-secondary" id="btn-clr">🗑 Effacer</button>
<button type="button" class="btn btn-sm btn-outline-primary" id="btn-prev">👁 Aperçu</button>
</div>
<div class="alert alert-danger d-none py-2 small" id="sig-err"></div>
<div class="d-grid"><button type="button" class="btn btn-vr btn-lg" id="btn-sign">
<span class="btn-label">✅ Valider et signer</span>
<span class="btn-spin d-none"><span class="spinner-border spinner-border-sm me-2"></span>Signature…</span>
</button></div>
<p class="text-center text-muted small mt-3 mb-0">En signant, vous certifiez l'exactitude des informations.</p>
</div></div>
<div id="sig-ok" class="text-center py-5 d-none">
<div style="font-size:4rem">✅</div><h5 class="fw-bold text-success mt-2">Document signé !</h5>
<div class="d-flex gap-3 justify-content-center mt-3">
<a href="#" id="lien-pdf" class="btn btn-vr" target="_blank">📄 Télécharger le PDF signé</a>
<a href="<?= BASE_URL?>/citoyen/dashboard" class="btn btn-outline-secondary">← Mes signalements</a>
</div></div>
<?php endif;?>
</div></div>
<div class="modal fade" id="modal-ap" tabindex="-1">
<div class="modal-dialog modal-dialog-centered"><div class="modal-content">
<div class="modal-header"><h6 class="modal-title">Aperçu signature</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
<div class="modal-body text-center"><img id="ap-img" src="" style="max-width:100%;border:1px solid #e2e8f0;border-radius:6px"></div>
</div></div></div>
<?php if(!$dejaSigne):?>
<script>
const cvs=document.getElementById('sig-cvs'),ctx=cvs.getContext('2d'),hint=document.getElementById('sig-hint'),
      errEl=document.getElementById('sig-err'),formEl=document.getElementById('sig-form'),okEl=document.getElementById('sig-ok'),
      btnSign=document.getElementById('btn-sign');
let drawing=false,hasC=false;
function setup(){const r=cvs.getBoundingClientRect(),d=window.devicePixelRatio||1;cvs.width=r.width*d;cvs.height=r.height*d;ctx.scale(d,d);ctx.strokeStyle='#1e293b';ctx.lineWidth=2.5;ctx.lineCap='round';ctx.lineJoin='round';}
function pos(e){const r=cvs.getBoundingClientRect(),s=e.touches?e.touches[0]:e;return{x:s.clientX-r.left,y:s.clientY-r.top};}
cvs.addEventListener('mousedown',e=>{drawing=true;const p=pos(e);ctx.beginPath();ctx.moveTo(p.x,p.y);});
cvs.addEventListener('mousemove',e=>{if(!drawing)return;const p=pos(e);ctx.lineTo(p.x,p.y);ctx.stroke();mark();});
cvs.addEventListener('mouseup',()=>drawing=false);cvs.addEventListener('mouseleave',()=>drawing=false);
cvs.addEventListener('touchstart',e=>{e.preventDefault();drawing=true;const p=pos(e);ctx.beginPath();ctx.moveTo(p.x,p.y);},{passive:false});
cvs.addEventListener('touchmove',e=>{e.preventDefault();if(!drawing)return;const p=pos(e);ctx.lineTo(p.x,p.y);ctx.stroke();mark();},{passive:false});
cvs.addEventListener('touchend',()=>drawing=false);
function mark(){if(!hasC){hasC=true;cvs.style.borderColor='#1e40af';cvs.style.borderStyle='solid';hint.style.opacity='0';}}
document.getElementById('btn-clr').addEventListener('click',()=>{ctx.clearRect(0,0,cvs.width,cvs.height);hasC=false;cvs.style.borderColor='#94a3b8';cvs.style.borderStyle='dashed';hint.style.opacity='1';errEl.classList.add('d-none');});
document.getElementById('btn-prev').addEventListener('click',()=>{if(!hasC){errEl.textContent='Signez d\'abord.';errEl.classList.remove('d-none');return;}document.getElementById('ap-img').src=cvs.toDataURL('image/png');new bootstrap.Modal(document.getElementById('modal-ap')).show();});
btnSign.addEventListener('click',async()=>{
    errEl.classList.add('d-none');
    if(!hasC){cvs.style.borderColor='#dc2626';errEl.textContent='Veuillez tracer votre signature.';errEl.classList.remove('d-none');return;}
    const sd=cvs.toDataURL('image/png');
    if(atob(sd.replace(/^data:image\/\w+;base64,/,'')).length<1100){errEl.textContent='Signature trop légère.';errEl.classList.remove('d-none');return;}
    btnSign.querySelector('.btn-label').classList.add('d-none');btnSign.querySelector('.btn-spin').classList.remove('d-none');btnSign.disabled=true;
    try{
        const res=await fetch('<?= BASE_URL?>/signature/signer',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-Token':'<?= Auth::csrfToken()?>'},body:JSON.stringify({signalement_id:<?= (int)$signalement['id']?>,document_id:<?= (int)($doc['id']??0)?>,signature_data:sd})});
        const data=await res.json();if(!res.ok||data.error)throw new Error(data.error||'Erreur serveur.');
        formEl.style.display='none';okEl.classList.remove('d-none');document.getElementById('lien-pdf').href=data.pdf_url;
    }catch(e){errEl.textContent=e.message;errEl.classList.remove('d-none');btnSign.querySelector('.btn-label').classList.remove('d-none');btnSign.querySelector('.btn-spin').classList.add('d-none');btnSign.disabled=false;}
});
setup();
</script>
<?php endif;?>
<?php require ROOT_PATH.'/app/views/shared/footer.php';?>
