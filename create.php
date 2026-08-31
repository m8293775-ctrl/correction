<?php
require 'config/database.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$title = trim($_POST['shoot_name'] ?? '');
	$shoot_date = $_POST['shoot_date'] ?? '';
	$meeting_time = $_POST['meeting_time'] ?? '';
	$location = trim($_POST['place_name'] ?? '');
	$status = $_POST['status'] ?? 'draft';
	$start_time = $_POST['start_time'] ?? null;
	$end_time = $_POST['end_time'] ?? null;
	$address = trim($_POST['address'] ?? '');
	$weather = trim($_POST['weather'] ?? '');
	$temperature = $_POST['temperature'] ?? null;
	$contact_name = trim($_POST['contact_name'] ?? '');
	$contact_phone = trim($_POST['phone'] ?? '');
	$notes = trim($_POST['instructions'] ?? '');

	if ($title === '' || $shoot_date === '' || $meeting_time === '' || $location === '') {
			$error_message = 'Remplis le nom, la date, l’heure et le lieu.';
	} elseif (!in_array($status, ['draft', 'published'], true)) {
		$error_message = 'Le statut est invalide.';
	} else {
		$public_token = bin2hex(random_bytes(16));
		$sql = 'INSERT INTO routes
			(title, shoot_date, meeting_time, start_time, end_time, location, address, weather, temperature, contact_name, contact_phone, notes, status, public_token)
			VALUES
			(:title, :shoot_date, :meeting_time, :start_time, :end_time, :location, :address, :weather, :temperature, :contact_name, :contact_phone, :notes, :status, :public_token)';
		$request = $pdo->prepare($sql);
		$request->execute([
			'title' => $title,
			'shoot_date' => $shoot_date,
			'meeting_time' => $meeting_time,
			'start_time' => $start_time ?: null,
			'end_time' => $end_time ?: null,
			'location' => $location,
			'address' => $address ?: null,
			'weather' => $weather ?: null,
			'temperature' => $temperature ?: null,
			'contact_name' => $contact_name ?: null,
			'contact_phone' => $contact_phone ?: null,
			'notes' => $notes ?: null,
			'status' => $status,
			'public_token' => $public_token
		]);

		header('Location: dashboard.php');
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Nouvelle feuille | Feuille de Route</title><link rel="stylesheet" href="css/style.css"></head>
<body><header class="site-header"><div class="container header-inner"><a class="brand" href="index.php"><span class="brand-mark">FR</span><span>Feuille de Route</span></a><nav class="main-nav" aria-label="Navigation principale"><a href="dashboard.php">Mes feuilles</a><a class="button button-small button-primary" href="create.php">Nouvelle feuille</a></nav></div></header>
<main class="container page-shell form-shell"><div class="page-heading compact-heading"><div><a class="back-link" href="dashboard.php">← Retour à mes feuilles</a><p class="eyebrow">Nouvelle feuille</p><h1>Préparer le tournage</h1><p class="lead">Rassemblez les informations dont l'équipe aura besoin demain.</p></div></div>
<?php if ($error_message !== ''): ?><p class="form-error" role="alert"><?= htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?><form class="route-form" action="create.php" method="post">
<fieldset>
	<legend><span class="section-number">01</span> Informations du tournage</legend>
	<div class="field-grid">
		<div class="field field-wide">
			<label for="shoot-name">Nom du tournage</label>
			<input id="shoot-name" name="shoot_name" type="text" placeholder="Ex. Film documentaire" required>
		</div>
		<div class="field">
			<label for="shoot-date">Date</label>
			<input id="shoot-date" name="shoot_date" type="date" required>
		</div>
	</div>
</fieldset>
<fieldset>
	<legend><span class="section-number">02</span> Horaires</legend>
	<div class="field-grid three-columns">
		<div class="field">
			<label for="meeting-time">Heure de rendez-vous</label>
			<input id="meeting-time" name="meeting_time" type="time" required>
		</div>
		<div class="field">
			<label for="start-time">Début du tournage</label>
			<input id="start-time" name="start_time" type="time">
		</div>
		<div class="field">
			<label for="end-time">Fin du tournage</label>
			<input id="end-time" name="end_time" type="time">
		</div>
	</div>
</fieldset>
<fieldset>
	<legend><span class="section-number">03</span> Lieu</legend>
	<div class="field-grid">
		<div class="field">
			<label for="place-name">Nom du lieu</label>
			<input id="place-name" name="place_name" type="text" placeholder="Ex. Plateau" required>
		</div>
		<div class="field">
			<label for="address">Adresse</label>
			<input id="address" name="address" type="text" placeholder="Ex. Cotonou, Bénin">
		</div>
	</div>
</fieldset>
<fieldset>
	<legend><span class="section-number">04</span> Météo</legend>
	<div class="field-grid">
		<div class="field">
			<label for="weather">Conditions météo</label>
			<input id="weather" name="weather" type="text" placeholder="Ex. Ensoleillé">
		</div>
		<div class="field">
			<label for="temperature">Température</label>
			<div class="input-suffix">
				<input id="temperature" name="temperature" type="number" placeholder="24">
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
			<input id="contact-name" name="contact_name" type="text" placeholder="Ex. Jean Dupont">
		</div>
		<div class="field">
			<label for="phone">Numéro de téléphone</label>
			<input id="phone" name="phone" type="tel" placeholder="Ex. +229 00 00 00 00">
		</div>
	</div>
</fieldset>
<fieldset>
	<legend><span class="section-number">06</span> Consignes</legend>
	<div class="field">
		<label for="instructions">Informations importantes pour l'équipe</label>
		<textarea id="instructions" name="instructions" rows="6" placeholder="Ex. Rendez-vous devant l'entrée principale..."></textarea>
	</div>
</fieldset>
<div class="form-actions"><button class="button button-secondary" type="submit" name="status" value="draft">Enregistrer comme brouillon</button><button class="button button-primary" type="submit" name="status" value="published">Publier la feuille de route <span aria-hidden="true">→</span></button></div>
</form></main><footer class="site-footer"><div class="container"><span>Feuille de Route</span><span>Prototype d'interface</span></div></footer></body></html>
