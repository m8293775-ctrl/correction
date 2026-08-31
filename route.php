<?php
require 'config/database.php';

$token = trim($_GET['token'] ?? '');
$route = null;

if ($token !== '') {
	$request = $pdo->prepare("SELECT * FROM routes WHERE public_token = :token AND status = 'published'");
	$request->execute(['token' => $token]);
	$route = $request->fetch();
}

function securiser($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function date_francaise($date)
{
	return date('d/m/Y', strtotime($date));
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title><?= $route ? securiser($route['title']) : 'Feuille introuvable' ?> | Feuille de Route</title>
	<link rel="stylesheet" href="css/style.css">
</head>
<body class="public-page">
	<header class="site-header public-header">
		<div class="container header-inner">
			<a class="brand" href="index.php">
				<span class="brand-mark">FR</span>
				<span>Feuille de Route</span>
			</a>
			<span class="shared-label">Feuille partagée</span>
		</div>
	</header>
<main class="public-route container">
<?php if (!$route): ?>
<section class="info-card not-found">
	<span class="empty-icon">?</span>
	<p class="eyebrow">Accès impossible</p>
	<h1>Feuille de route introuvable</h1>
	<p>Ce lien est invalide ou cette feuille n'est pas encore publiée.</p>
	<a class="button button-primary" href="index.php">Retour à l'accueil</a>
</section>
<?php else: ?>
<div class="public-intro">
	<p class="eyebrow">Feuille de route</p>
	<p class="public-date"><?= securiser(date_francaise($route['shoot_date'])) ?></p>
	<h1><?= securiser($route['title']) ?></h1>
	<p class="public-location">Tournage du lendemain · <?= securiser($route['location']) ?></p>
</div>
<section class="meeting-card">
	<p class="card-kicker">Heure de rendez-vous</p>
	<div class="meeting-time"><?= securiser(substr($route['meeting_time'], 0, 5)) ?></div>
	<?php if ($route['start_time']): ?>
		<p>Début du tournage : <strong><?= securiser(substr($route['start_time'], 0, 5)) ?></strong></p>
	<?php endif; ?>
</section>
<div class="public-grid">
	<section class="info-card">
		<div class="info-heading"><span class="info-icon">⌖</span><h2>Lieu</h2></div>
		<h3><?= securiser($route['location']) ?></h3>
		<p><?= securiser($route['address']) ?></p>
	</section>
	<section class="info-card weather-card">
		<div class="info-heading"><span class="info-icon">☼</span><h2>Météo</h2></div>
		<div class="weather-reading"><strong><?= securiser($route['temperature']) ?>°</strong><span><?= securiser($route['weather']) ?></span></div>
	</section>
	<section class="info-card">
		<div class="info-heading"><span class="info-icon">☎</span><h2>Contact</h2></div>
		<h3><?= securiser($route['contact_name']) ?></h3>
		<p>Contact du tournage</p>
		<?php if ($route['contact_phone']): ?>
			<a class="button button-primary button-full" href="tel:<?= securiser($route['contact_phone']) ?>">Appeler le contact <span aria-hidden="true">↗</span></a>
		<?php endif; ?>
	</section>
</div>
<?php if ($route['notes']): ?>
	<section class="instructions-card">
		<div class="info-heading"><span class="info-icon warning-icon">!</span><h2>Consignes</h2></div>
		<p><?= nl2br(securiser($route['notes'])) ?></p>
	</section>
<?php endif; ?>
<?php endif; ?>
</main>
<footer class="site-footer">
	<div class="container">
		<span>Feuille de Route</span>
		<span>Bonne journée de tournage</span>
	</div>
</footer>
</body>
</html>
