<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<title>Étudiants</title>
<style>
body{font-family:system-ui,sans-serif;max-width:900px;margin:2rem auto;padding:0 1rem;color:#222}
nav{margin-bottom:1.5rem;padding:.75rem;background:#eef1ff}nav a{margin-right:1rem;color:#222E76}
table{width:100%;border-collapse:collapse}th,td{padding:.5rem;border:1px solid #ddd;text-align:left}
th{background:#222E76;color:#fff}a{color:#222E76}dt{font-weight:bold;margin-top:.8rem}
</style>
</head>
<body>
<nav>
  <a href="/">Saisie tournée</a>
  <a href="/rapport/journalier">Liste journalière</a>
  <a href="/rapport/benefice-moto">Bénéfice par moto</a>
  <a href="/rapport/benefice-jour">Bénéfice par jour</a>
  <a href="/rapport/rentables">Tournées rentables</a>
</nav>
<?php if (!empty($_SESSION['user'])): ?>
<p style="text-align:right">Connecté : <?= htmlspecialchars($_SESSION['user']) ?> — <a href="/logout">Déconnexion</a></p>
<?php endif; ?>
<?= $content ?></body>
</html>
