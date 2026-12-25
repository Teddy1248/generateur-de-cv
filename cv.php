<?php
// Ce gabarit reçoit les données préparées dans export.php.
function e(string $valeur): string
{
    return htmlspecialchars($valeur, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function afficherListe(array $elements, bool $colonneUnique): string
{
    // Sur une colonne, les éléments courts se suivent pour économiser de la place.
    if ($colonneUnique) {
        return '<p>' . implode(' ; ', array_map(function ($element) {
            return nl2br(e($element));
        }, $elements)) . '</p>';
    }
    $html = '<ul>';
    foreach ($elements as $element) {
        $html .= '<li>' . nl2br(e($element)) . '</li>';
    }
    return $html . '</ul>';
}

function afficherParcours(array $elements, string $champTexte): string
{
    $html = '';
    foreach ($elements as $element) {
        $dates = implode(' - ', array_filter([$element['debut'], $element['fin']], function ($date) {
            return $date !== '';
        }));
        $texte = $element[$champTexte];
        // Date et intitulé sur la même ligne lorsque leur longueur le permet.
        $html .= '<p class="item">';
        if ($dates !== '') {
            $html .= '<strong class="cv-date">' . e($dates) . '</strong>';
            if ($texte !== '') $html .= ' — ';
        }
        $html .= nl2br(e($texte)) . '</p>';
    }
    return $html;
}

function rubrique(string $titre, string $contenu): string
{
    return '<div class="section"><h2 class="cv-rubrique">' . e($titre) . '</h2>' . $contenu . '</div>';
}

$nomComplet = trim($prenom . ' ' . $nom);
$colonneUnique = $ats || !in_array($modele, $modelesDeuxColonnes, true);
$profilHtml = $description !== '' ? rubrique('Profil', '<p>' . nl2br(e($description)) . '</p>') : '';
$experiencesHtml = $experiences ? rubrique('Expériences professionnelles', afficherParcours($experiences, 'texte')) : '';
$formationsHtml = $formations ? rubrique('Formations', afficherParcours($formations, 'titre')) : '';
$competencesHtml = $competences ? rubrique('Compétences', afficherListe($competences, $colonneUnique)) : '';
$languesHtml = $langues ? rubrique('Langues', afficherListe($langues, $colonneUnique)) : '';
$interetsHtml = $centresInteret ? rubrique('Centres d’intérêt', afficherListe($centresInteret, $colonneUnique)) : '';

// Les mêmes styles de modèles sont utilisés dans l'aperçu et le PDF.
// Les variables CSS sont remplacées par leurs valeurs pour ce moteur PDF.
$stylesModeles = strtr(file_get_contents(__DIR__ . '/assets/css/modeles.css'), [
    'var(--couleur-cv)' => $palette[1],
    'var(--couleur-cv-clair)' => $palette[2],
    'var(--couleur-cv-milieu)' => $palette[3],
    'var(--couleur-cv-texte)' => $palette[4],
]);

$contacts = [];
foreach ([$adresse, $numero, $email, $age !== '' ? 'Âge : ' . $age . ' ans' : ''] as $contact) {
    if ($contact !== '') $contacts[] = e($contact);
}

// Respecter les proportions de la photo au lieu de l'étirer.
$largeurPhoto = 0;
$hauteurPhoto = 0;
if (!$ats && $photoData !== '') {
    $dimensions = getimagesizefromstring(base64_decode(substr($photoData, strpos($photoData, ',') + 1)));
    if ($dimensions) {
        $ratio = 66 / max($dimensions[0], $dimensions[1]);
        $largeurPhoto = round($dimensions[0] * $ratio, 2);
        $hauteurPhoto = round($dimensions[1] * $ratio, 2);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= e(trim($nomComplet . ' - ' . $titre, ' -')) ?></title>
    <style>
        @page { margin: 30pt 34pt; }
        body { margin: 0; font-family: DejaVu Sans, sans-serif; color: #243347; font-size: 10.5pt; line-height: 1.24; }
        h1, h2, p { margin: 0; }
        p, h1, h2, li { word-wrap: break-word; overflow-wrap: break-word; }
        .cv-entete { padding: 14pt; border-radius: 10pt; background: <?= e($couleur) ?>; color: #172033; }
        .cv-nom { margin-bottom: 4pt; font-size: 24pt; line-height: 1.12; }
        .cv-titre { margin-bottom: 5pt; font-size: 12pt; font-weight: bold; }
        .cv-contact { font-size: 10pt; }
        .photo { float: right; margin: 0 0 5pt 10pt; }
        .section { margin-top: 10pt; }
        .cv-rubrique { margin-bottom: 4pt; padding-bottom: 3pt; border-bottom: 1pt solid <?= e($couleur) ?>; color: <?= e($couleurTexte) ?>; font-size: 12pt; page-break-after: avoid; }
        .item { margin-bottom: 4pt; }
        .item:last-child { margin-bottom: 0; }
        .cv-date { font-weight: bold; color: #172033; }
        ul { margin: 0; padding-left: 13pt; }
        li { margin-bottom: 2pt; }
        .main-table { width: 100%; border-collapse: collapse; table-layout: fixed; margin-top: 5pt; }
        .cv-lateral { width: 30%; padding: 0 10pt 0 0; vertical-align: top; }
        .cv-principal { width: 65%; vertical-align: top; padding-left: 10pt; }
        .modele-classique .cv-entete { border: 2pt solid <?= e($couleur) ?>; background: white; }
        .modele-sidebar .cv-entete { border-radius: 10pt 10pt 0 0; }
        .modele-sidebar .cv-lateral { padding: 10pt; background: <?= e($couleurClaire) ?>; }
        .modele-epure .cv-entete { padding: 4pt 0 10pt; border-radius: 0; border-bottom: 3pt solid <?= e($couleur) ?>; background: white; }
        .modele-epure .cv-rubrique { border: 0; }
        .modele-elegant .cv-entete { border-left: 5pt solid <?= e($couleur) ?>; border-radius: 0; background: <?= e($couleurClaire) ?>; }
        .modele-elegant .cv-nom { font-family: DejaVu Serif, serif; }
        .modele-professionnel .cv-entete { border-radius: 0; border-top: 5pt solid <?= e($couleur) ?>; background: <?= e($couleurClaire) ?>; }
        .modele-professionnel .cv-rubrique { padding: 3pt 6pt; border: 0; background: <?= e($couleurClaire) ?>; }
        .modele-compact { line-height: 1.18; }
        .modele-compact .cv-entete { padding: 8pt 10pt; }
        .modele-compact .section { margin-top: 7pt; }
        .modele-compact .item { margin-bottom: 2pt; }
        .modele-academique .cv-entete { padding: 4pt 0 10pt; border-radius: 0; border-bottom: 2pt solid <?= e($couleur) ?>; background: white; }
        .modele-academique .cv-nom { font-family: DejaVu Serif, serif; }
        .modele-academique .cv-rubrique { border-bottom: 2pt solid <?= e($couleur) ?>; }
        .modele-essentiel .cv-entete { padding: 4pt 0 10pt 12pt; border-radius: 0; border-left: 4pt solid <?= e($couleur) ?>; background: white; }
        .modele-essentiel .cv-rubrique { padding-left: 7pt; border: 0; border-left: 3pt solid <?= e($couleur) ?>; }
        <?= $stylesModeles ?>
    </style>
</head>
<body>
    <div class="cv modele-<?= e($modele) ?>">
        <?php if ($nomComplet !== '' || $titre !== '' || $contacts || $largeurPhoto > 0): ?>
            <div class="cv-entete">
                <?php if ($largeurPhoto > 0): ?>
                    <img src="<?= e($photoData) ?>" class="photo" alt="Photo de profil" style="width: <?= $largeurPhoto ?>pt; height: <?= $hauteurPhoto ?>pt;">
                <?php endif; ?>
                <?php if ($nomComplet !== ''): ?><h1 class="cv-nom"><?= e($nomComplet) ?></h1><?php endif; ?>
                <?php if ($titre !== ''): ?><p class="cv-titre"><?= e($titre) ?></p><?php endif; ?>
                <?php if ($contacts): ?><p class="cv-contact"><?= implode(' · ', $contacts) ?></p><?php endif; ?>
                <?php if ($largeurPhoto > 0): ?><div style="clear: both;"></div><?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($colonneUnique): ?>
            <?= $profilHtml . $experiencesHtml . $formationsHtml . $competencesHtml . $languesHtml . $interetsHtml ?>
        <?php elseif (!$competencesHtml && !$languesHtml && !$interetsHtml): ?>
            <?= $profilHtml . $experiencesHtml . $formationsHtml ?>
        <?php elseif (!$profilHtml && !$experiencesHtml && !$formationsHtml): ?>
            <?= $competencesHtml . $languesHtml . $interetsHtml ?>
        <?php else: ?>
            <?= $modele !== 'sidebar' ? $profilHtml : '' ?>
            <table class="main-table">
                <tr>
                    <td class="cv-lateral"><?= $competencesHtml . $languesHtml . $interetsHtml ?></td>
                    <td class="cv-principal"><?= ($modele === 'sidebar' ? $profilHtml : '') . $experiencesHtml . $formationsHtml ?></td>
                </tr>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
