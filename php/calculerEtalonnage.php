<?php

/**
 * Recalcule la table ConcoursEtalonnage à partir de Note, EcoleConcours, Ecole et Attractivite.
 * À relancer après chaque mise à jour des statistiques ou du niveau moyen DAUR :
 *
 *   php php/calculerEtalonnage.php
 *
 * Voir php/etalonnage.php pour la méthode.
 */

if (PHP_SAPI !== 'cli') {
	http_response_code(404);
	exit;
}

include __DIR__ . "/fonctionConcours.php";
include __DIR__ . "/etalonnage.php";

try {
	$db = openDatabase();
	$resultat = enregistrerEtalonnage($db);
} catch (Throwable $e) {
	fwrite(STDERR, "Échec, la table ConcoursEtalonnage n'a pas été modifiée : " . $e->getMessage() . "\n"
		. "(vérifie que ce PHP en ligne de commande a l'extension pdo_mysql et accède à la même base que le site)\n");
	exit(1);
}

printf("Pente : %.4f ; dispersion résiduelle : %.3f (échelle logit)\n", $resultat['pente'], $resultat['sigma']);
$etalonnes = 0;
foreach ($resultat['groupes'] as $groupe) {
	if ($groupe['Decalage'] !== null) $etalonnes++;
}
printf("%d concours/filières, dont %d étalonnés.\n", count($resultat['groupes']), $etalonnes);
