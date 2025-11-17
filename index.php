<?php
require 'config.php';
?><!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Boutique — Méditations (PDF)</title>
  <style>
    :root{--bg:#0f0f12;--card:#111217;--muted:#9aa0a6;--accent:#7b61ff}
    html,body{height:100%;margin:0;font-family:Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial;color:#e6e9ee;background:linear-gradient(180deg,#050506, #0f0f12)}
    .wrap{max-width:880px;margin:40px auto;padding:28px}
    header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px}
    h1{font-size:20px;margin:0}
    .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px}
    .card{background:var(--card);padding:18px;border-radius:12px;box-shadow:0 6px 18px rgba(0,0,0,.6)}
    .thumb{height:120px;border-radius:8px;background:linear-gradient(180deg,#2b2340,#1a1228);display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:13px;margin-bottom:12px}
    .meta{display:flex;justify-content:space-between;align-items:center}
    .title{font-weight:600}
    .price{font-weight:700}
    .btn{appearance:none;border:0;padding:10px 12px;border-radius:10px;background:var(--accent);color:white;font-weight:600;cursor:pointer}
    .foot{margin-top:22px;color:var(--muted);font-size:13px;text-align:center}
    .small{font-size:13px;color:var(--muted)}
    form.inline{display:flex;gap:8px;align-items:center}
  </style>
</head>
<body>
  <div class="wrap">
    <header>
      <h1>Méditations — PDF (€<?=PRICE_EUR?>)</h1>
      <div class="small">Minimaliste · Paiement sécurisé (Stripe)</div>
    </header>

    <main>
      <div class="grid">
        <?php
        $files = array_values(array_filter(scandir(PDF_DIR), function($f){return !in_array($f,['.','..']) && preg_match('/\.pdf$/i',$f);}));
        if(empty($files)){
          echo '<div class="card">Aucun PDF trouvé. Déposez vos fichiers .pdf dans le dossier <code>/pdfs</code>.</div>';
        }
        foreach($files as $i => $file):
          $slug = urlencode($file);
          $name = pathinfo($file, PATHINFO_FILENAME);
        ?>
        <div class="card">
          <div class="thumb">PDF · <?=htmlspecialchars($name)?></div>
          <div class="meta">
            <div>
              <div class="title"><?=htmlspecialchars($name)?></div>
              <div class="small">Durée estimée: 10–20 minutes · Voix & ambiance suggérées</div>
            </div>
            <div style="text-align:right">
              <div class="price">€<?=PRICE_EUR?></div>
              <div style="margin-top:8px">
                <button class="btn" onclick="buy('<?=$slug?>')">Acheter</button>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach;?>
      </div>

      <div class="foot">Astuce: renseigne tes clés Stripe dans <code>config.php</code> et active HTTPS. Un dossier <code>/pdfs</code> doit exister.</div>
    </main>
  </div>

<script src="https://js.stripe.com/v3/"></script>
<script>
const stripePublishable = "<?=defined('STRIPE_PUBLISHABLE')?STRIPE_PUBLISHABLE:''?>";

async function buy(file){
  try{
    const res = await fetch('create_checkout.php', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({file})
    });
    const j = await res.json();
    if(j.error) return alert('Erreur: '+j.error);
    const stripe = Stripe(stripePublishable);
    stripe.redirectToCheckout({sessionId: j.sessionId});
  }catch(e){
    alert('Erreur réseau');
  }
}
</script>

</body>
</html>
