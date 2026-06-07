<?php if (!isset($_COOKIE["cookie_consent"])): ?>
<div id="banner-cookies" class="banner-cookies"> <div class="banner-cookies-conteudo"> <div class="banner-cookies-texto"> <span class="cookie-icon">🍪</span> <div> <strong>Este site utiliza cookies</strong> <p>Usamos cookies para melhorar sua experiência e manter você logado.</p> </div> </div> <div class="banner-cookies-acoes"> <a href="<?php echo BASE_URL; ?>/index.php?aceitar_cookies=1" class="btn-cookies-aceitar">ACEITAR</a> </div> </div>
</div>
<style>.banner-cookies{position:fixed;top:0;left:0;right:0;background:#2C2C2C;color:#FFF;padding:14px 25px;border-bottom:2px solid #E8A317;box-shadow:0 2px 10px rgba(0,0,0,.15);z-index:9999;animation:slideDownBanner.4s ease-out}
@keyframes slideDownBanner{from{transform:translateY(-100%);opacity:0}to{transform:translateY(0);opacity:1}}
@keyframes slideUpBanner{from{transform:translateY(0);opacity:1}to{transform:translateY(-100%);opacity:0}}.banner-cookies-saindo{animation:slideUpBanner.4s ease-in forwards}.banner-cookies-conteudo{max-width:1200px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;gap:20px;flex-wrap:wrap}.banner-cookies-texto{flex:1;min-width:280px;display:flex;align-items:center;gap:14px}.cookie-icon{font-size:26px}.banner-cookies-texto strong{font-size:13px;display:block;font-weight:600;color:#E8A317}.banner-cookies-texto p{margin:3px 0 0;font-size:12px;line-height:1.4;color:#CCC}.banner-cookies-acoes{display:flex;gap:10px}.btn-cookies-aceitar{background:#E8A317;color:#FFF;padding:9px 22px;border-radius:5px;text-decoration:none;font-weight:600;font-size:12px;text-transform:uppercase;letter-spacing:.5px;transition:all.2s;border:none}.btn-cookies-aceitar:hover{background:#C68910}






</style>
<script>
(function(){ var banner = document.getElementById('banner-cookies'); if(!banner) return; setTimeout(function(){ banner.classList.add('banner-cookies-saindo'); setTimeout(function(){banner.style.display='none';},400); },15000);
})();
</script>
<?php endif; ?>