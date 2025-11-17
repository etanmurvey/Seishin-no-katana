# Boutique PDF Méditation - Installation

Contenu: un site PHP minimaliste pour vendre des PDF (Stripe Checkout).

Fichiers importants:
- config.php — configure les clés Stripe, le prix et chemins.
- index.php — page catalogue + bouton d'achat.
- create_checkout.php — crée une session Stripe Checkout.
- success.php — page de redirection Stripe qui demande le lien de téléchargement.
- create_download.php — vérifie la session Stripe et crée un lien signé.
- download.php — sert le PDF après validation du token.
- /pdfs — dossier où déposer vos fichiers PDF (à créer, chmod 755).

Installation rapide:
1. Dépose le dossier `meditation-pdf-shop` sur ton hébergement PHP (PHP 7.4+ recommandé).
2. Crée le dossier `pdfs` et mets-y tes fichiers `.pdf`.
3. Édite `config.php`:
   - CHANGE `SECRET_KEY` par une clé longue aléatoire (ex: `bin2hex(random_bytes(32))`).
   - Mets tes clés Stripe `STRIPE_SECRET` et `STRIPE_PUBLISHABLE`.
4. Assure-toi que le site est servi en HTTPS (Stripe l'exige).
5. Visite `index.php`. Clique « Acheter » -> Stripe Checkout -> après paiement tu seras redirigé et le téléchargement commencera.

Sécurité & améliorations:
- Pour une sécurité accrue, installe la librairie stripe-php via Composer et utilise les webhooks pour valider les paiements côté serveur.
- Limite le nombre de téléchargements par lien, ajoute un back-office, journalisation des ventes, facturation, envoi d'email, etc.
