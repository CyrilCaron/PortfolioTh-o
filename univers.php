<?php
/*
 * Page d'un univers (/mariage, /video…) : même site, contenu ciblé pour Google et pour le visiteur.
 * Les textes et offres sont dans partials/univers.php.
 */
require __DIR__ . '/partials/data.php';
require __DIR__ . '/partials/univers.php';
$uid = (string) ($_GET['u'] ?? '');
if (!isset($univers[$uid])) { http_response_code(404); $uid = 'photo'; }
$u = $univers[$uid];

// Offres : propres à l'univers, ou reprises de l'accueil
$offres = match ($u['offres']) {
    'formules'   => array_map(fn($f) => [$f[0], $f[1], $f[2], $f[3]], $formules),
    'abonnement' => [['Réseaux sociaux', $abonnement[0], [$abonnement[1], $abonnement[2], 'Sans engagement'], true]],
    default      => array_map(fn($o) => [$o[0], $o[1], $o[2], false], $u['offres']),
};
// Projets de l'univers
$filtre = $u['projets'];
$liste = array_values(array_filter($projets, fn($p) =>
    (!isset($filtre['type']) || $p[7] === $filtre['type']) &&
    (!isset($filtre['categories']) || in_array($p[1], $filtre['categories'], true))));
// Vitrine vidéo (page /video) : projets vidéo publiés qui ont un aperçu (champ « apercu » du JSON)
$vitrine = array_values(array_filter($fiches, fn($j) => ($j['type'] ?? '') === 'video' && (!empty($j['apercu']) || !empty($j['youtube']))));
$vitrineCats = array_values(array_unique(array_column($vitrine, 'categorie')));
$devis = 'index.php?formule=' . rawurlencode($u['formule']) . '#contact';

$pageTitle = $u['titre'] . ' · ' . $site['nom'];
$pageDesc = $u['google'];
$bodyClass = 'page-simple page-univers' . (!empty($u['video']) ? ' has-reel at-reel' : '');
$heroImg = $u['fond'];
$current = 'univers';
include __DIR__ . '/partials/head.php';
?>

<div class="bg" aria-hidden="true">
  <img src="<?= img($heroImg) ?>" srcset="<?= srcset($heroImg) ?>" sizes="100vw" alt="" class="on" fetchpriority="high">
<?php if (!empty($u['video'])): // vidéo à la une (muette, bouton son) + aperçu de chaque projet vidéo, chargé au survol ?>
  <video class="bg-video on-start" data-v="une" autoplay muted loop playsinline preload="auto" poster="<?= img($heroImg, 'm') ?>">
    <source src="assets/video/<?= e($u['video']) ?>-m.mp4" type="video/mp4" media="(max-width:760px)">
    <source src="assets/video/<?= e($u['video']) ?>.mp4" type="video/mp4">
  </video>
<?php foreach ($vitrine as $v): if (!empty($v['apercu'])): ?>
  <video class="bg-video" data-v="<?= e($v['slug']) ?>" data-src="<?= e($v['apercu']) ?>" muted loop playsinline preload="none"></video>
<?php else: // vidéo YouTube : lecteur muet créé au survol ?>
  <div class="bg-video bg-yt" data-v="<?= e($v['slug']) ?>" data-yt="<?= e($v['youtube']) ?>"></div>
<?php endif; endforeach; ?>
<?php endif; ?>
  <div class="bg-shade"></div>
</div>

<?php include __DIR__ . '/partials/header.php'; ?>

<?php if (!empty($u['video'])): // 1er écran : la vidéo à la une seule, plein écran ?>
<section class="un-reel" data-snap aria-label="Vidéo à la une">
  <div class="un-reel-foot">
    <div class="un-reel-cap">
      <p class="eyebrow" data-cap-k><?= e($u['video_titre'] ?? 'À la une') ?></p>
      <p class="un-reel-t"><?= e($u['menu']) ?> <em>· TF Production</em></p>
    </div>
    <div class="un-reel-ctl">
      <button type="button" class="un-sound" aria-pressed="false"><svg class="un-sound-ico" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path d="M4 9h4l5-4v14l-5-4H4z" fill="currentColor"/><path class="w" d="M16 9a4 4 0 0 1 0 6M18.5 6.5a7.5 7.5 0 0 1 0 11" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg><span class="un-sound-l">Activer le son</span></button>
      <a class="un-down" href="<?= $vitrine ? '#videos' : '#contenu' ?>" aria-label="Voir la suite">↓</a>
    </div>
  </div>
</section>
<?php if ($vitrine): // 2e écran : les projets vidéo, qui prennent le fond au survol ?>
<section class="un-show" id="videos" data-snap aria-label="Projets vidéo">
  <div class="sc">
<?php if (count($vitrineCats) > 1): ?>
    <ul class="sc-filters" role="list">
      <li><button type="button" class="on" data-f="*">Tous</button></li>
<?php foreach ($vitrineCats as $c): ?>
      <li><button type="button" data-f="<?= e($c) ?>"><?= e($c) ?></button></li>
<?php endforeach; ?>
    </ul>
<?php endif; ?>
    <div class="sc-grid">
<?php foreach ($vitrine as $v): ?>
      <a class="sc-tile" href="<?= lien_projet($v['slug']) ?>" data-v="<?= e($v['slug']) ?>" data-cat="<?= e($v['categorie']) ?>">
        <span class="sc-t"><?= e($v['titre']) ?></span>
        <img src="<?= img($v['couverture'], 's') ?>" alt="" width="520" height="293" loading="lazy" decoding="async">
        <span class="sc-c"><?= e(implode(' · ', array_filter([$v['categorie'], $v['annee']]))) ?></span>
      </a>
<?php endforeach; ?>
    </div>
  </div>
  <a class="un-down un-show-down" href="#contenu" aria-label="Voir la suite">↓</a>
</section>
<?php endif; ?>
<?php endif; ?>

<main class="pf" id="contenu">
  <div class="un-hero" data-snap>
  <section class="pf-head un-head">
    <a class="link pf-back" href="index.php"><span aria-hidden="true">←</span> TF Production</a>
    <p class="eyebrow"><?= e($u['menu']) ?> · Bruay-la-Buissière + 40 km</p>
    <h1 class="title"><?= $u['h1'] /* contient <em>, texte saisi dans le code */ ?></h1>
    <p class="lead"><?= e($u['lead']) ?></p>
    <div class="gc-actions">
      <a class="btn" href="<?= e($devis) ?>">Demander un devis <span aria-hidden="true">↘</span></a>
<?php if ($liste): ?>
      <a class="link" href="#projets">Voir les réalisations <span aria-hidden="true">↓</span></a>
<?php endif; ?>
    </div>
  </section>

  </div>

  <section class="un-snap" data-snap aria-labelledby="un-presta-t">
    <header class="un-sec">
      <p class="eyebrow">Prestations</p>
      <h2 class="title" id="un-presta-t">Ce que je <em>réalise</em> pour vous</h2>
    </header>
    <div class="cols un-cols">
<?php foreach ($u['points'] as [$t, $d]): ?>
      <article class="col"><h3><?= e($t) ?></h3><p><?= e($d) ?></p></article>
<?php endforeach; ?>
    </div>
  </section>

  <section class="un-offres un-snap" data-snap>
    <header class="un-sec">
      <p class="eyebrow">Offres</p>
      <h2 class="title">Des formules <em>claires</em></h2>
      <p class="lead">Une fourchette pour vous situer, un devis gratuit pour être précis.</p>
    </header>
    <div class="offers un-offers" style="--n:<?= count($offres) + 1 ?>">
<?php foreach ($offres as [$nom, $prix, $details, $vedette]): ?>
      <article class="offer<?= $vedette ? ' offer-star' : '' ?>">
        <h3><?= e($nom) ?></h3>
        <p class="price"><?= e($prix) ?></p>
        <ul><?php foreach ($details as $d): ?><li><?= e($d) ?></li><?php endforeach; ?></ul>
        <a class="link" href="<?= e($devis) ?>">Demander un devis <span aria-hidden="true">↘</span></a>
      </article>
<?php endforeach; ?>
      <article class="offer offer-gift">
        <?php if ($noel): ?><span class="badge">Idée cadeau de Noël</span><?php endif; ?>
        <h3>Carte cadeau</h3>
        <p class="price">Libre</p>
        <ul><li>Vous choisissez le montant</li><li>Valable sur toutes les prestations</li></ul>
        <a class="link" href="carte-cadeau.php">Offrir <span aria-hidden="true">→</span></a>
      </article>
    </div>
  </section>

<?php if ($liste): ?>
  <section id="projets" class="un-projets un-snap" data-snap>
    <header class="un-sec">
      <p class="eyebrow">Réalisations</p>
      <h2 class="title">Quelques <em>projets</em></h2>
    </header>
    <div class="un-grid">
<?php foreach ($liste as [$t, $c, $p, $y, $f, , $slug, $type]): ?>
      <a class="pf-item in<?= $type === 'video' ? ' is-video' : '' ?>" href="<?= lien_projet($slug) ?>">
        <img src="<?= img($p, 'm') ?>" srcset="<?= img($p, 's') ?> 520w, <?= img($p, 'm') ?> 1000w" sizes="(max-width:760px) 92vw, (max-width:1100px) 46vw, 31vw" alt="<?= e($t) ?>" loading="lazy" decoding="async">
        <?php if ($type === 'video'): ?><span class="play" aria-hidden="true"></span><?php endif; ?>
        <span class="pf-cap"><strong><?= e($t) ?></strong><span><?= e(implode(' · ', array_filter([$c, $y]))) ?></span><em>Voir le projet →</em></span>
      </a>
<?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>

  <div class="un-snap un-fin" data-snap>
  <section class="pf-cta">
    <p class="eyebrow">Un projet en tête ?</p>
    <h2 class="title">Parlons-en, <em>sans engagement</em></h2>
    <a class="btn" href="<?= e($devis) ?>">Demander un devis <span aria-hidden="true">→</span></a>
  </section>

  <nav class="un-autres" aria-label="Les autres univers">
    <span>Aussi :</span>
<?php foreach ($univers as $k => $v): if ($k === $uid) continue; ?>
    <a href="<?= lien_univers($k) ?>"><?= e($v['menu']) ?></a>
<?php endforeach; ?>
    <a href="carte-cadeau.php">Carte cadeau</a>
  </nav>
  </div>

</main>

<footer class="site-foot" data-snap>
<?php include __DIR__ . '/partials/footer.php'; ?>
</footer>

<?php include __DIR__ . '/partials/foot.php'; ?>
