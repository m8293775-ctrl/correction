<?php
require 'config/database.php';

$request = $pdo->query('SELECT * FROM routes ORDER BY shoot_date ASC, meeting_time ASC');
$routes = $request->fetchAll();

function securiser($value)
{
	return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function date_francaise($date)
{
	return date('d/m/Y', strtotime($date));
}

function lien_public($token)
{
	return 'http://localhost/Callsheet/route.php?token=' . urlencode($token);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Mes feuilles | Feuille de Route</title>
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<header class="site-header">
		<div class="container header-inner">
			<a class="brand" href="index.php">
				<span class="brand-mark">FR</span>
				<span>Feuille de Route</span>
			</a>
			<nav class="main-nav" aria-label="Navigation principale">
				<a class="nav-active" href="dashboard.php">Mes feuilles</a>
				<a class="button button-small button-primary" href="create.php">Nouvelle feuille</a>
			</nav>
		</div>
	</header>
	<main class="container page-shell">
		<div class="page-heading">
			<div>
				<p class="eyebrow">Espace de gestion</p>
				<h1>Mes feuilles de route</h1>
				<p class="lead">Gérez les informations de vos prochains tournages.</p>
			</div>
			<a class="button button-primary desktop-action" href="create.php">
				<span aria-hidden="true">+</span> Nouvelle feuille
			</a>
		</div>
		<div class="mobile-action">
			<a class="button button-primary button-full" href="create.php">
				<span aria-hidden="true">+</span> Nouvelle feuille de route
			</a>
		</div>
		<section class="route-list" aria-label="Liste des feuilles de route">
			<?php if (empty($routes)): ?>
				<article class="route-card route-card-empty empty-state">
					<span class="empty-icon">🎬</span>
					<h2>Aucune feuille de route</h2>
					<p>Vous n'avez pas encore créé de feuille de route.</p>
					<a class="button button-primary" href="create.php">
						+ Créer une nouvelle feuille de route
					</a>
				</article>
			<?php else: ?>
				<?php foreach ($routes as $route): ?>
					<article class="route-card">
						<div class="route-card-top">
							<span class="badge <?= $route['status'] === 'published' ? 'badge-published' : 'badge-draft' ?>">
								<?= $route['status'] === 'published' ? 'Publiée' : 'Brouillon' ?>
							</span>
							<span class="route-card-menu" aria-hidden="true">•••</span>
						</div>
						<p class="route-date"><?= securiser(date_francaise($route['shoot_date'])) ?></p>
						<h2><?= securiser($route['title']) ?></h2>
						<div class="route-details">
							<span>◷ <strong><?= securiser(substr($route['meeting_time'], 0, 5)) ?></strong></span>
							<span>⌖ <strong><?= securiser($route['location']) ?></strong></span>
						</div>
						<div class="card-actions">
							<?php if ($route['status'] === 'published'): ?>
								<a class="button button-secondary" href="route.php?token=<?= urlencode($route['public_token']) ?>">Voir la feuille</a>
							<?php endif; ?>
							<a class="button button-quiet" href="edit.php?id=<?= (int) $route['id'] ?>">Modifier</a>
						</div>
						<?php if ($route['status'] === 'published'): ?>
							<div class="share-link">
								<label for="link-<?= (int) $route['id'] ?>">Lien à partager</label>
								<div class="share-link-row">
									<input id="link-<?= (int) $route['id'] ?>" type="text" value="<?= securiser(lien_public($route['public_token'])) ?>" readonly>
								</div>
							</div>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</section>
	</main>
	<footer class="site-footer">
		<div class="container">
			<span>Feuille de Route</span>
			<span>Prototype d'interface</span>
		</div>
	</footer>
</body></html>
