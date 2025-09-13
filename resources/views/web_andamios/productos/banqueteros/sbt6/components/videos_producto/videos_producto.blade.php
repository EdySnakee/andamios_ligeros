<style>
/* ========== Estilos base, sin dependencias ========== */
:root{
  --clr-text:#0f172a;       /* ajusta a tu paleta */
  --clr-muted:#475569;
  --card-bg:#ffffff;
  --ring: rgba(0,0,0,.10);
}
.video-section{max-width:1080px;margin:28px auto;padding:0 14px;font-family:system-ui,-apple-system,Segoe UI,Roboto,Arial}
.vcard{background:var(--card-bg); border:1px solid var(--ring); border-radius:14px; box-shadow:0 8px 24px rgba(0,0,0,.06); overflow:hidden;}

/* ---- Helper de relación de aspecto (soporta navegadores viejos) ---- */
.ratio{position:relative;width:100%;height:0;overflow:hidden;background:#000;}
.ratio > *{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;}
.ratio-9x16{padding-top:177.78%;} /* 9:16 */
.ratio-16x9{padding-top:56.25%;}  /* 16:9 */

/* ---- Bloque A: video vertical + texto al costado ---- */
.vsplit{display:flex; gap:18px; align-items:stretch;}
.vsplit .media{flex:0 0 360px; max-width:420px;}
.vsplit .content{flex:1; padding:16px 18px 18px 6px;}
.vsplit h3{margin:0 0 6px 0; font-weight:800; font-size:22px; color:var(--clr-text)}
.vsplit p{margin:8px 0; color:var(--clr-muted); line-height:1.45;}

/* ---- Bloque B: video horizontal + texto abajo ---- */
.vstack{display:block;}
.vstack .media{width:100%;}
.vstack .content{padding:14px 16px 18px 16px; border-top:1px solid var(--ring);}
.vstack h3{margin:0 0 6px 0; font-weight:800; font-size:20px; color:var(--clr-text)}
.vstack p{margin:8px 0; color:var(--clr-muted); line-height:1.5}

/* ---- Botones/video ---- */
video{display:block; width:100%; height:100%; background:#000;}
.v-controls{position:absolute; right:10px; bottom:10px; display:flex; gap:8px; z-index:2}
.v-btn{background:rgba(255,255,255,.9); border:1px solid var(--ring); border-radius:999px; padding:6px 10px; font-weight:700; font-size:12px; cursor:pointer}
.v-btn:focus{outline:2px solid #5aa6ff; outline-offset:2px}

/* ---- Responsive ---- */
@media (max-width: 900px){
  .vsplit{flex-direction:column;}
  .vsplit .media{flex:initial; max-width:100%;}
  .vsplit .content{padding:12px 14px 16px;}
}
</style>

<div class="video-section">

  <!-- ===== BLOQUE A: Video vertical con texto al costado ===== -->
  <section class="vcard vsplit" aria-label="Video vertical SBT-6">
    <div class="media">
      <div class="ratio ratio-9x16">
        <video id="vid-portrait" preload="metadata" playsinline muted controls poster="/img/poster-vertical.jpg">
          <source src="/videos/sbt6-vertical.mp4" type="video/mp4">
          Tu navegador no soporta video HTML5.
        </video>
        <!-- Controles opcionales (play/pause) -->
        <div class="v-controls">
          <button class="v-btn" data-target="vid-portrait" data-action="toggle">Play/Pause</button>
          <button class="v-btn" data-target="vid-portrait" data-action="mute">Silencio</button>
        </div>
      </div>
    </div>

    <div class="content">
      <h3>Andamio SBT-6 en acción (vertical)</h3>
      <p>Demostración rápida del armado, plegado y bloqueo con seguro tipo mariposa. El formato 9:16
         es ideal para insertar este bloque en páginas con enfoque móvil o para reciclar material de Reels/TikTok.</p>
      <p><strong>Tip:</strong> Puedes reemplazar el <code>poster</code> y el <code>src</code> por tus archivos reales; el contenedor mantiene
         la proporción aunque cambie el tamaño del viewport.</p>
    </div>
  </section>

  <!-- Espaciado -->
  <div style="height:24px"></div>

  <!-- ===== BLOQUE B: Video horizontal con texto abajo ===== -->
  <section class="vcard vstack" aria-label="Video horizontal SBT-6">
    <div class="media">
      <div class="ratio ratio-16x9">
        <video id="vid-landscape" preload="metadata" playsinline muted controls poster="/img/poster-horizontal.jpg">
          <source src="/videos/sbt6-horizontal.mp4" type="video/mp4">
          Tu navegador no soporta video HTML5.
        </video>
        <div class="v-controls">
          <button class="v-btn" data-target="vid-landscape" data-action="toggle">Play/Pause</button>
          <button class="v-btn" data-target="vid-landscape" data-action="mute">Silencio</button>
        </div>
      </div>
    </div>

    <div class="content">
      <h3>Recorrido horizontal 16:9</h3>
      <p>Muestra del uso con plataforma, ruedas con freno y diagonal de seguridad. Este bloque prioriza la claridad en desktop,
         manteniendo el texto descriptivo debajo del reproductor.</p>
    </div>
  </section>

</div>

<script>
/* ===== JS ES5: botones simples y autoplay visible (opcional) ===== */
(function(){
  // Botones
  function onBtn(e){
    var btn = e.target || e.srcElement;
    var id = btn.getAttribute('data-target');
    var act = btn.getAttribute('data-action');
    var vid = document.getElementById(id);
    if(!vid) return;

    if(act === 'toggle'){
      if(vid.paused) { vid.play(); btn.innerHTML = 'Pausar'; }
      else { vid.pause(); btn.innerHTML = 'Play'; }
    } else if(act === 'mute'){
      vid.muted = !vid.muted;
      btn.innerHTML = vid.muted ? 'Activar sonido' : 'Silencio';
    }
  }
  var controls = document.getElementsByClassName('v-btn');
  for(var i=0;i<controls.length;i++){ controls[i].addEventListener('click', onBtn, false); }

  // Autoplay cuando entra en viewport (si el navegador lo permite y está silenciado)
  if('IntersectionObserver' in window){
    var vids = [document.getElementById('vid-portrait'), document.getElementById('vid-landscape')];
    var io = new IntersectionObserver(function(entries){
      for(var j=0;j<entries.length;j++){
        var en = entries[j];
        var v = en.target;
        if(en.isIntersecting && v.muted){
          try{ v.play(); }catch(e){}
        } else {
          try{ v.pause(); }catch(e){}
        }
      }
    }, {threshold:0.5});
    for(var k=0;k<vids.length;k++){ if(vids[k]) io.observe(vids[k]); }
  }
})();
</script>
