<?php ob_start(); ?>
<h1>Saisie d’une tournée</h1>
<?php if (!empty($errors)): ?>
    <div style="color:#b00020">
        <strong>Veuillez corriger les erreurs suivantes :</strong>
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>
<?php if (!empty($success)): ?>
    <p style="color:#167d32"><strong><?= htmlspecialchars($success) ?></strong></p>
<?php endif; ?>
<form method="post" action="/tournees/nouvelle">
    <p>
        <label for="date_heure_debut">Date et heure de début *</label><br>
        <input id="date_heure_debut" name="date_heure_debut" type="datetime-local" required
               value="<?= htmlspecialchars($old['date_heure_debut'] ?? '') ?>">
    </p>

    <p>
        <label for="date_heure_fin">Date et heure de fin *</label><br>
        <input id="date_heure_fin" name="date_heure_fin" type="datetime-local" required
               value="<?= htmlspecialchars($old['date_heure_fin'] ?? '') ?>">
    </p>
    <p>
        <label for="recette">Montant de la recette (Ar) *</label><br>
        <input id="recette" name="recette" type="number" min="0" step="0.01" required
               value="<?= htmlspecialchars($old['recette'] ?? '') ?>">
    </p>

    <p>
        <label for="montant_carburant">Montant du carburant (Ar) *</label><br>
        <input id="montant_carburant" name="montant_carburant" type="number" min="0" step="0.01" required
               value="<?= htmlspecialchars($old['montant_carburant'] ?? '') ?>">
    </p>

    <p>
        <label for="moto_id">Moto *</label><br>
        <select id="moto_id" name="moto_id" required>
            <option value="">-- Choisir une moto --</option>
            <?php foreach ($motos as $moto): ?>
                <option value="<?= (int) $moto['id'] ?>"
                    <?= (isset($old['moto_id']) && (int) $old['moto_id'] === (int) $moto['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($moto['immatriculation'] . ' - ' . $moto['modele']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="livreur_id">Livreur *</label><br>
        <select id="livreur_id" name="livreur_id" required>
            <option value="">-- Choisir un livreur --</option>
            <?php foreach ($livreurs as $livreur): ?>
                <option value="<?= (int) $livreur['id'] ?>"
                    <?= (isset($old['livreur_id']) && (int) $old['livreur_id'] === (int) $livreur['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($livreur['nom']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p>
        <label for="trajet_id">Dépôt → zone de livraison *</label><br>
        <select id="trajet_id" name="trajet_id" required>
            <option value="">-- Choisir un trajet --</option>
            <?php foreach ($trajets as $trajet): ?>
                <option value="<?= (int) $trajet['id'] ?>"
                    <?= (isset($old['trajet_id']) && (int) $old['trajet_id'] === (int) $trajet['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($trajet['depot'] . ' → ' . $trajet['zone'] . ' (' . $trajet['distance_km'] . ' km)') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <button type="submit">Enregistrer la tournée</button>
</form>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
