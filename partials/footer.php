<?php
/* Pied de page commun (repris de l'ancien site de Théo). $surAccueil = true sur index.php (ancres sans rechargement). */
$ancre = !empty($surAccueil) ? '' : 'index.php';
$reseaux = [
    'instagram' => ['Instagram', '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>'],
    'tiktok'    => ['TikTok', '<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.4 2.6 2.2 4.4 5 4.6"/>'],
    'linkedin'  => ['LinkedIn', '<rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 10v7M8 7v.01M12 17v-4a2 2 0 0 1 4 0v4M12 10v7"/>'],
    'facebook'  => ['Facebook', '<circle cx="12" cy="12" r="9"/><path d="M15 8h-1.5A1.5 1.5 0 0 0 12 9.5V21M9.5 13H15"/>'],
    'youtube'   => ['YouTube', '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="M10.5 9.5v5l4-2.5z" fill="currentColor"/>'],
];
$univFoot = ['photo' => 'Photographe', 'video' => 'Vidéaste', 'reseaux-sociaux' => 'Réseaux sociaux', 'entreprise' => 'Entreprise', 'mariage' => 'Mariage', 'portrait' => 'Portrait'];
?>
<div class="sf-main">
  <div class="sf-brand">
    <a class="sf-logo" href="index.php" aria-label="Accueil TF Production"><?php $logoSize = 64; $logoT = ''; $logoF = ''; include __DIR__ . '/logo.php'; ?><span>TF Production</span></a>
    <p class="sf-pitch">Photo, vidéo et réseaux sociaux pour les entreprises et les particuliers. Une expérience simple et soignée, du premier échange à la livraison.</p>
    <div class="sf-ctas">
      <a class="btn btn-sm" href="<?= $ancre ?>#contact">Écrire un message</a>
      <a class="sf-ghost" href="<?= $ancre ?>#offres">Voir les tarifs</a>
    </div>
    <p class="eyebrow sf-h">Suivre</p>
    <ul class="sf-social">
<?php foreach ($reseaux as $k => [$nom, $svg]): if (empty($site[$k])) continue; ?>
      <li><a href="<?= e($site[$k]) ?>" target="_blank" rel="noopener" data-no-tx><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><?= $svg ?></svg><?= $nom ?></a></li>
<?php endforeach; ?>
    </ul>
  </div>
  <nav class="sf-col" aria-label="Navigation du pied de page">
    <p class="eyebrow sf-h">Navigation</p>
    <a href="index.php">Accueil</a>
    <a href="<?= $ancre ?>#offres">Offres</a>
    <a href="portfolio.php">Portfolio</a>
    <a href="carte-cadeau.php">Carte cadeau</a>
    <a href="<?= $ancre ?>#contact">Contact</a>
  </nav>
  <div class="sf-col">
    <p class="eyebrow sf-h">Univers</p>
<?php foreach ($univFoot as $u => $nom): ?>
    <a href="<?= $u ?>"><?= $nom ?></a>
<?php endforeach; ?>
    <p class="eyebrow sf-h sf-pro">Espace pro</p>
    <a href="admin.php" data-no-tx rel="nofollow">Connexion admin</a>
    <small>Réservé à la gestion des projets.</small>
  </div>
  <div class="sf-card">
    <p class="eyebrow">Prochain pas</p>
    <p>Une date, un lieu, une idée : décrivez votre projet en quelques lignes, réponse sous 24 h.</p>
    <a class="btn btn-sm" href="<?= $ancre ?>#contact">Demander un devis <span aria-hidden="true">→</span></a>
  </div>
</div>
<div class="sf-bar">
  <span>© <?= date('Y') ?> TF Production · Photographe &amp; vidéaste</span>
  <span><a href="mentions-legales.php">Mentions légales</a><i aria-hidden="true">|</i>Tous droits réservés</span>
</div>
