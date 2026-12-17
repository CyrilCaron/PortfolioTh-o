<?php
/*
 * Carte cadeau : le client choisit le montant, la carte vaut pour n'importe quelle prestation.
 * Paiement par lien Stripe ($cadeau['stripe'] dans partials/data.php). Mise en avant Noël via $noel.
 */
require __DIR__ . '/partials/data.php';
$pageTitle = 'Carte cadeau photo et vidéo · ' . $site['nom'];
$pageDesc = 'Offrez une carte cadeau TF Production : vous choisissez le montant, la personne choisit sa prestation (photo, vidéo, portrait, mariage, réseaux sociaux).';
$bodyClass = 'page-simple page-cadeau';
$heroImg = 'p7';
$current = 'cadeau';
$lienAchat = $cadeau['stripe'] ?: 'index.php?formule=Carte+cadeau#contact';
include __DIR__ . '/partials/head.php';
?>

<div class="bg" aria-hidden="true">
  <img src="<?= img($heroImg) ?>" srcset="<?= srcset($heroImg) ?>" sizes="100vw" alt="" class="on" fetchpriority="high">
  <div class="bg-shade"></div>
</div>

<?php include __DIR__ . '/partials/header.php'; ?>

<main class="pf">
  <section class="gc-hero">
    <div class="pf-head gc-intro">
      <a class="link pf-back" href="index.php"><span aria-hidden="true">←</span> Retour à l'accueil</a>
      <p class="eyebrow"><?= $noel ? 'Idée cadeau de Noël' : 'Idée cadeau' ?></p>
      <h1 class="title">Offrez un <em>souvenir</em>, pas un objet</h1>
      <p class="lead">Vous choisissez le montant. La personne qui la reçoit choisit sa prestation : portrait, photos de famille, mariage, vidéo, reels pour son entreprise… La carte vaut pour <strong>n'importe quelle prestation TF Production</strong>.</p>
      <div class="gc-actions">
        <a class="btn" href="<?= e($lienAchat) ?>"<?= $cadeau['stripe'] ? ' data-no-tx rel="noopener"' : '' ?>>Offrir une carte cadeau <span aria-hidden="true">→</span></a>
        <span class="gc-note">Paiement sécurisé · dès <?= e($cadeau['min']) ?></span>
      </div>
    </div>

    <!-- La carte à la une : modèle Noël pendant les fêtes, sinon Classique -->
<?php $une = $noel ? 'noel' : 'classique'; ?>
    <div class="gc-card" aria-hidden="true">
      <div class="gc-card-in"><img src="assets/img/cartes/<?= $une ?>.webp" alt="" width="900" height="568" fetchpriority="high"></div>
    </div>
  </section>

  <section class="pf-head gc-models" aria-labelledby="gc-models-t">
    <p class="eyebrow"><?= count($cadeau['modeles']) ?> modèles</p>
    <h2 class="title" id="gc-models-t">Une carte pour <em>chaque occasion</em></h2>
    <p class="lead">Choisissez le modèle qui va avec l'occasion et indiquez-le au moment du paiement. Il sera imprimé sur la carte, avec votre message.</p>
    <div class="gc-grid">
<?php foreach ($cadeau['modeles'] as $f => $nom): ?>
      <figure class="gc-model">
        <div class="gc-card"><div class="gc-card-in"><img src="assets/img/cartes/<?= $f ?>-s.webp" srcset="assets/img/cartes/<?= $f ?>-s.webp 520w, assets/img/cartes/<?= $f ?>.webp 900w" sizes="(max-width:760px) 92vw, (max-width:1100px) 45vw, 30vw" alt="Carte cadeau TF Production, modèle <?= e($nom) ?>" width="520" height="328" loading="lazy" decoding="async"></div></div>
        <figcaption><?= e($nom) ?></figcaption>
      </figure>
<?php endforeach; ?>
    </div>
  </section>

  <section class="pf-head gc-steps" aria-labelledby="gc-steps-t">
    <p class="eyebrow">Comment ça marche</p>
    <h2 class="title" id="gc-steps-t">Offert en <em>4 étapes</em></h2>
    <ol>
      <li><strong>Vous choisissez le montant</strong><span>À partir de <?= e($cadeau['min']) ?>, sans plafond.</span></li>
      <li><strong>Vous payez en ligne</strong><span>Paiement sécurisé par carte bancaire.</span></li>
      <li><strong>Vous recevez la carte</strong><span>Par e-mail sous 24 h, prête à imprimer ou à transférer.</span></li>
      <li><strong>La personne choisit</strong><span>Elle me contacte, on fixe la prestation et la date ensemble.</span></li>
    </ol>
  </section>

<?php
$faq = [
    ['Sur quelles prestations est-elle valable ?', 'Toutes : séance photo, portrait, famille, mariage, événement, vidéo, reels, gestion des réseaux sociaux. C\'est la personne qui reçoit la carte qui choisit.'],
    ['Et si la prestation coûte plus que la carte ?', 'La carte est déduite du prix, la personne règle simplement la différence. Si elle coûte moins, le reste peut servir pour une prochaine prestation.'],
    ['Combien de temps est-elle valable ?', ucfirst($cadeau['validite']) . ' à partir de la date d\'achat.'],
    ['Je peux choisir le modèle et ajouter un message ?', 'Oui : indiquez le modèle (Noël, anniversaire, naissance…) et votre message au moment du paiement, ils seront imprimés sur la carte.'],
];
?>
  <section class="pf-head gc-faq" aria-labelledby="gc-faq-t">
    <div class="gc-faq-side">
      <p class="eyebrow">Questions fréquentes</p>
      <h2 class="title" id="gc-faq-t">Tout ce qu'il faut <em>savoir</em></h2>
      <p>Une autre question ? <a class="link" href="index.php#contact">Écrivez-moi <span aria-hidden="true">→</span></a></p>
    </div>
    <div class="gc-faq-list">
<?php foreach ($faq as $i => [$q, $r]): ?>
      <details<?= $i === 0 ? ' open' : '' ?>><summary><?= e($q) ?></summary><p><?= e($r) ?></p></details>
<?php endforeach; ?>
    </div>
  </section>

  <section class="pf-cta">
    <p class="eyebrow"><?= $noel ? 'Encore une idée pour le sapin ?' : 'Un cadeau qui se garde' ?></p>
    <h2 class="title">Un beau moment, <em>en images</em></h2>
    <a class="btn" href="<?= e($lienAchat) ?>"<?= $cadeau['stripe'] ? ' data-no-tx rel="noopener"' : '' ?>>Offrir une carte cadeau <span aria-hidden="true">→</span></a>
  </section>

  <footer class="site-foot">
<?php include __DIR__ . '/partials/footer.php'; ?>
  </footer>
</main>

<?php include __DIR__ . '/partials/foot.php'; ?>
