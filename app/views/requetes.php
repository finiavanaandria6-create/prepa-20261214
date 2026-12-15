<?php ob_start(); ?>
<h1><?= htmlspecialchars($titre) ?></h1>
<?php if (empty($lignes)): ?>
    <p>Aucune donnée disponible.</p>
<?php else: ?>
    <table>
        <thead>
            <tr>
                <?php foreach (array_keys($lignes[0]) as $colonne): ?>
                    <th><?= htmlspecialchars($colonne) ?></th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($lignes as $ligne): ?>
                <tr>
                    <?php foreach ($ligne as $valeur): ?>
                        <td><?= htmlspecialchars((string) $valeur) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>
<p><a href="/">Retour au formulaire</a></p>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';
