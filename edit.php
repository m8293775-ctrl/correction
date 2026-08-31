<!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Modifier la feuille | Feuille de Route</title>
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
				<a href="dashboard.php">Mes feuilles</a>
				<a class="button button-small button-primary" href="create.php">Nouvelle feuille</a>
			</nav>
		</div>
	</header>

	<main class="container page-shell form-shell">
		<div class="page-heading compact-heading">
			<div>
				<a class="back-link" href="dashboard.php">← Retour à mes feuilles</a>
				<p class="eyebrow">Modification</p>
				<h1>Film documentaire</h1>
				<p class="lead">Mettez à jour les informations de cette feuille de route.</p>
			</div>
			<span class="badge badge-published heading-status">Publiée</span>
		</div>

		<form class="route-form" action="#" method="post">
			<fieldset>
				<legend><span class="section-number">01</span> Informations du tournage</legend>
				<div class="field-grid">
					<div class="field field-wide">
						<label for="shoot-name">Nom du tournage</label>
						<input id="shoot-name" name="shoot_name" type="text" value="Film documentaire" required>
					</div>
					<div class="field">
						<label for="shoot-date">Date</label>
						<input id="shoot-date" name="shoot_date" type="date" value="2026-08-22" required>
					</div>
				</div>
			</fieldset>
			<fieldset>
				<legend><span class="section-number">02</span> Horaires</legend>
				<div class="field-grid three-columns">
					<div class="field">
						<label for="meeting-time">Heure de rendez-vous</label>
						<input id="meeting-time" name="meeting_time" type="time" value="05:30" required>
					</div>
					<div class="field">
						<label for="start-time">Début du tournage</label>
						<input id="start-time" name="start_time" type="time" value="06:30">
					</div>
					<div class="field">
						<label for="end-time">Fin du tournage</label>
						<input id="end-time" name="end_time" type="time" value="18:00">
					</div>
				</div>
			</fieldset>
			<fieldset>
				<legend><span class="section-number">03</span> Lieu</legend>
				<div class="field-grid">
					<div class="field">
						<label for="place-name">Nom du lieu</label>
						<input id="place-name" name="place_name" type="text" value="Plateau">
					</div>
					<div class="field">
						<label for="address">Adresse</label>
						<input id="address" name="address" type="text" value="Cotonou, Bénin">
					</div>
				</div>
			</fieldset>
			<fieldset>
				<legend><span class="section-number">04</span> Météo</legend>
				<div class="field-grid">
					<div class="field">
						<label for="weather">Conditions météo</label>
						<input id="weather" name="weather" type="text" value="Ensoleillé">
					</div>
					<div class="field">
						<label for="temperature">Température</label>
						<div class="input-suffix">
							<input id="temperature" name="temperature" type="number" value="24">
							<span>°C</span>
						</div>
					</div>
				</div>
			</fieldset>
			<fieldset>
				<legend><span class="section-number">05</span> Contact</legend>
				<div class="field-grid">
					<div class="field">
						<label for="contact-name">Nom du contact</label>
						<input id="contact-name" name="contact_name" type="text" value="Jean Dupont">
					</div>
					<div class="field">
						<label for="phone">Numéro de téléphone</label>
						<input id="phone" name="phone" type="tel" value="+229 97 00 00 00">
					</div>
				</div>
			</fieldset>
			<fieldset>
				<legend><span class="section-number">06</span> Consignes</legend>
				<div class="field">
					<label for="instructions">Informations importantes pour l'équipe</label>
					<textarea id="instructions" name="instructions" rows="6">Rendez-vous directement devant l'entrée principale.

Prévoir le matériel indiqué dans la feuille de route.</textarea>
				</div>
			</fieldset>

			<div class="form-actions">
				<button class="button button-danger" type="button">Supprimer</button>
				<span class="form-actions-right">
					<button class="button button-secondary" type="button">Enregistrer comme brouillon</button>
					<button class="button button-primary" type="submit">Mettre à jour <span aria-hidden="true">→</span></button>
				</span>
			</div>
		</form>
	</main>

	<footer class="site-footer">
		<div class="container">
			<span>Feuille de Route</span>
			<span>Prototype d'interface</span>
		</div>
	</footer>
</body>
</html>
