<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Feuille de Route | Préparer un tournage</title>
	<link rel="stylesheet" href="css/style.css">
</head>
<body>
	<header class="site-header">
		<div class="container header-inner">
			<a class="brand" href="index.php" aria-label="Accueil Feuille de Route">
				<span class="brand-mark">FR</span>
				<span>Feuille de Route</span>
			</a>
			<nav class="main-nav" aria-label="Navigation principale">
				<a href="dashboard.php">Mes feuilles</a>
				<a class="button button-small button-primary" href="create.php">Nouvelle feuille</a>
			</nav>
		</div>
	</header>

	<main>
		<section class="cinema-hero">
			<div class="cinema-slides" aria-label="Films et événements à l'affiche">
				<article class="cinema-slide slide-active">
					<img src="assets/images/Fifa1.jpg" alt="Affiche du film Sur les traces de Ville Cruelle">
					<div class="slide-shade"></div>
					<div class="slide-content container"><p class="eyebrow">Allons au cinéma</p><h1>Les histoires qui restent<br><em>commencent ici.</em></h1><p>Découvrez les films, les voix et les regards qui font vivre notre cinéma.</p><a class="button button-light" href="create.php">Créer une feuille de route <span aria-hidden="true">→</span></a></div>
				</article>
				<article class="cinema-slide">
					<img src="assets/images/fifa2.jfif" alt="Logo du festival Allons au cinéma">
					<div class="slide-shade"></div>
					<div class="slide-content container"><p class="eyebrow">Une passion en partage</p><h1>Le cinéma nous<br><em>rassemble.</em></h1><p>Préparez chaque journée de tournage avec clarté et sérénité.</p><a class="button button-light" href="dashboard.php">Voir mes feuilles <span aria-hidden="true">→</span></a></div>
				</article>
				<article class="cinema-slide">
					<img src="assets/images/fifa3.jfif" alt="Affiche d'un festival international de films">
					<div class="slide-shade"></div>
					<div class="slide-content container"><p class="eyebrow">Chaque détail compte</p><h1>Du premier appel<br><em>au clap final.</em></h1><p>Une feuille de route simple pour des équipes toujours au bon endroit.</p><a class="button button-light" href="create.php">Commencer <span aria-hidden="true">→</span></a></div>
				</article>
			</div>
			<div class="cinema-controls container" aria-label="Défilement automatique"><div class="slide-counter"><strong>01</strong><span>/ 03</span></div><div class="slide-dots"><span class="slide-dot active"></span><span class="slide-dot"></span><span class="slide-dot"></span></div></div>
		</section>

		<section class="value-strip">
			<div class="container value-grid">
				<div><span class="value-number">01</span><strong>Préparez</strong><p>Les informations essentielles du lendemain.</p></div>
				<div><span class="value-number">02</span><strong>Publiez</strong><p>Une feuille lisible en quelques secondes.</p></div>
				<div><span class="value-number">03</span><strong>Partagez</strong><p>Un lien unique avec toute l'équipe.</p></div>
			</div>
		</section>
	</main>

	<footer class="site-footer"><div class="container"><span>Feuille de Route</span><span>Prototype d'interface</span></div></footer>
</body>
</html>
