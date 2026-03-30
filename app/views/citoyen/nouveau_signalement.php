<?php $pageTitle='Nouveau signalement';require ROOT_PATH.'/app/views/shared/header.php';?>
<div class="row justify-content-center"><div class="col-lg-8">
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="<?= BASE_URL?>/citoyen/dashboard" class="btn btn-sm btn-outline-secondary">← Retour</a>
    <h4 class="fw-bold mb-0">Nouveau signalement</h4>
</div>
<!-- Steps -->
<div class="d-flex mb-4">
<?php foreach(['① Dictée vocale','② Transcription','③ PDF + Signature'] as $i=>$s):?>
<div class="flex-fill text-center py-2 small fw-semibold"
     style="border-bottom:3px solid <?= $i===0?'#1e40af':'#e2e8f0'?>;color:<?= $i===0?'#1e40af':'#94a3b8'?>"><?= $s?></div>
<?php endforeach;?>
</div>
<?php if(!empty($error)):?><div class="alert alert-danger py-2 small"><?= htmlspecialchars($error)?></div><?php endif;?>
<form method="POST" action="<?= BASE_URL?>/citoyen/signalement" id="form-sig">
<input type="hidden" name="csrf_token" value="<?= Auth::csrfToken()?>">
<div class="card card-vr mb-3">
<div class="card-header py-2 px-3">📋 Informations</div>
<div class="card-body p-4">
<div class="row g-3">
<div class="col-md-8">
    <label class="form-label fw-semibold small">Titre <span class="text-danger">*</span></label>
    <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($old['titre']??'')?>" placeholder="Ex : Problème d'éclairage rue de la Paix" required>
</div>
<div class="col-md-4">
    <label class="form-label fw-semibold small">Langue <span class="text-danger">*</span></label>
    <select name="langue_id" id="langue-sel" class="form-select">
        <?php foreach($langues as $l):?>
        <option value="<?= $l['id']?>" data-code="<?= $l['code']?>" <?= ($old['langue_id']??1)==$l['id']?'selected':''?>><?= htmlspecialchars($l['libelle'])?></option>
        <?php endforeach;?>
    </select>
</div>
</div>
</div></div>
<div class="card card-vr mb-3">
<div class="card-header py-2 px-3">🎙 Enregistrement vocal</div>
<div class="card-body p-4">
<div class="text-center mb-3">
    <button type="button" id="btn-mic" class="btn btn-lg rounded-circle"
            style="width:80px;height:80px;font-size:2rem;background:#1e40af;color:#fff;border:none;box-shadow:0 4px 15px rgba(30,64,175,.4)">🎙</button>
    <p class="small text-muted mt-2" id="mic-status">Cliquez pour commencer l'enregistrement</p>
</div>
<div id="wave-wrap" class="d-none mb-3">
    <canvas id="wave-cvs" height="50" style="width:100%;border-radius:6px;background:#f1f5f9"></canvas>
</div>
<label class="form-label fw-semibold small">Transcription <span class="text-danger">*</span></label>
<textarea name="transcription" id="trans" class="form-control" rows="6"
          placeholder="La transcription apparaît ici automatiquement. Vous pouvez aussi écrire directement."
          required><?= htmlspecialchars($old['transcription']??'')?></textarea>
<div class="d-flex justify-content-between mt-2">
    <span class="small text-muted" id="char-c">0 car.</span>
    <div class="d-flex gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary" id="btn-clr">🗑 Effacer</button>
        <button type="button" class="btn btn-sm btn-outline-primary" id="btn-cpy">📋 Copier</button>
    </div>
</div>
<div class="alert alert-warning small py-2 mt-2 d-none" id="no-speech">⚠️ Reconnaissance vocale non disponible. Utilisez Chrome ou Edge.</div>
</div></div>
<div class="d-flex gap-3 justify-content-end">
    <a href="<?= BASE_URL?>/citoyen/dashboard" class="btn btn-outline-secondary">Annuler</a>
    <button type="submit" class="btn btn-vr btn-lg px-4">✅ Valider et générer le PV</button>
</div>
</form>
</div></div>
<script>
const btnMic=document.getElementById('btn-mic'),statusEl=document.getElementById('mic-status'),
      trans=document.getElementById('trans'),charC=document.getElementById('char-c'),
      warnEl=document.getElementById('no-speech'),langSel=document.getElementById('langue-sel');
let rec=null,isRec=false;
trans.addEventListener('input',()=>charC.textContent=trans.value.length+' car.');
charC.textContent=trans.value.length+' car.';
if(!('webkitSpeechRecognition' in window)&&!('SpeechRecognition' in window)){
    warnEl.classList.remove('d-none');btnMic.disabled=true;btnMic.style.opacity='.4';
}else{
    const SR=window.SpeechRecognition||window.webkitSpeechRecognition;
    rec=new SR();rec.continuous=true;rec.interimResults=true;
    function upLang(){const o=langSel.options[langSel.selectedIndex];rec.lang=o.dataset.code||'fr-FR';}
    langSel.addEventListener('change',upLang);upLang();
    rec.onstart=()=>{isRec=true;btnMic.style.background='#dc2626';btnMic.style.boxShadow='0 0 0 8px rgba(220,38,38,.2)';btnMic.textContent='⏹';statusEl.innerHTML='<span class="text-danger fw-semibold">● Enregistrement…</span>';document.getElementById('wave-wrap').classList.remove('d-none');};
    rec.onend=()=>{isRec=false;btnMic.style.background='#1e40af';btnMic.style.boxShadow='0 4px 15px rgba(30,64,175,.4)';btnMic.textContent='🎙';statusEl.textContent='Enregistrement terminé.';document.getElementById('wave-wrap').classList.add('d-none');};
    rec.onerror=e=>{statusEl.textContent='Erreur : '+e.error;rec.stop();};
    rec.onresult=e=>{let f='',it='';for(let i=e.resultIndex;i<e.results.length;i++){const t=e.results[i][0].transcript;if(e.results[i].isFinal)f+=t+' ';else it+=t;}if(f){trans.value+=f;charC.textContent=trans.value.length+' car.';}if(it)statusEl.innerHTML='<em class="text-muted">'+it+'</em>';};
    btnMic.addEventListener('click',()=>isRec?rec.stop():rec.start());
}
document.getElementById('btn-clr').addEventListener('click',()=>{if(confirm('Effacer ?')){trans.value='';charC.textContent='0 car.';}});
document.getElementById('btn-cpy').addEventListener('click',()=>{navigator.clipboard.writeText(trans.value).then(()=>{const b=document.getElementById('btn-cpy');b.textContent='✅ Copié!';setTimeout(()=>b.textContent='📋 Copier',1500);});});
// Wave animation
const wc=document.getElementById('wave-cvs'),wx=wc.getContext('2d');let wa=null,wt=0;
function drawW(){wc.width=wc.offsetWidth;wx.clearRect(0,0,wc.width,50);wx.beginPath();wx.strokeStyle='#1e40af';wx.lineWidth=2;for(let x=0;x<wc.width;x++){const y=25+Math.sin(x*.04+wt)*12+Math.sin(x*.08+wt*1.3)*6;x===0?wx.moveTo(x,y):wx.lineTo(x,y);}wx.stroke();wt+=.12;wa=requestAnimationFrame(drawW);}
new MutationObserver(()=>{const h=document.getElementById('wave-wrap').classList.contains('d-none');if(!h&&!wa)drawW();if(h&&wa){cancelAnimationFrame(wa);wa=null;}}).observe(document.getElementById('wave-wrap'),{attributes:true});
</script>
<?php require ROOT_PATH.'/app/views/shared/footer.php';?>
