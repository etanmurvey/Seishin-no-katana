<?php
require 'config.php';
?><!doctype html><html><head><meta charset='utf-8'><meta name='viewport' content='width=device-width'><title>Paiement réussi</title>
<style>body{font-family:Arial,Helvetica,sans-serif;background:#0f0f12;color:#e6e9ee;display:flex;align-items:center;justify-content:center;height:100vh}.box{background:#111217;padding:24px;border-radius:12px;text-align:center}</style>
</head><body>
<div class="box">
  <h2>Paiement reçu — génération du lien de téléchargement...</h2>
  <div id="msg">Un instant — vérification de la transaction.</div>
  <script>
  (async ()=>{
    const params = new URLSearchParams(window.location.search);
    const session = params.get('session_id');
    if(!session){ document.getElementById('msg').innerText='Session manquante.'; return; }
    try{
      const res = await fetch('create_download.php', {method:'POST',headers:{'Content-Type':'application/json'},body: JSON.stringify({session_id:session})});
      const j = await res.json();
      if(j.error) document.getElementById('msg').innerText = 'Erreur: '+j.error;
      else if(j.url) window.location = j.url;
      else document.getElementById('msg').innerText = 'Réponse inattendue.';
    }catch(e){
      document.getElementById('msg').innerText = 'Erreur réseau.';
    }
  })();
  </script>
</div>
</body></html>
