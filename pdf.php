<?php
use Dompdf\Dompdf;
use Dompdf\FrameDecorator\Text;

// Essayer d'abord une présentation aérée, puis deux densités plus compactes.
// On vérifie le PDF effectivement rendu, pas seulement la quantité de caractères.
function genererPdfA4(string $html): ?Dompdf
{
    $densites = [
        ['marge' => 30, 'cote' => 34, 'css' => ''],
        ['marge' => 24, 'cote' => 29, 'css' => '
            body { font-size: 10pt; line-height: 1.18; }
            .cv .cv-entete { padding-top: 9pt; padding-bottom: 9pt; }
            .cv .cv-nom { font-size: 22pt; }
            .cv .section { margin-top: 7pt; }
            .cv .cv-rubrique { font-size: 11pt; margin-bottom: 3pt; padding-bottom: 2pt; }
            .cv .item { margin-bottom: 3pt; }
        '],
        ['marge' => 21, 'cote' => 25, 'css' => '
            body, .cv.modele-compact { font-size: 9.5pt; line-height: 1.13; }
            .cv .cv-entete { padding-top: 6pt; padding-bottom: 6pt; }
            .cv .cv-nom { font-size: 21pt; margin-bottom: 2pt; }
            .cv .cv-titre { font-size: 11pt; margin-bottom: 3pt; }
            .cv .cv-contact { font-size: 9.5pt; }
            .cv .section { margin-top: 5pt; }
            .cv .cv-rubrique { font-size: 10.5pt; margin-bottom: 2pt; padding-bottom: 1pt; }
            .cv .item { margin-bottom: 2pt; }
            .cv li { margin-bottom: 1pt; }
            .cv .cv-lateral { padding-top: 5pt; padding-bottom: 5pt; }
        '],
    ];

    foreach ($densites as $densite) {
        $marge = $densite['marge'];
        $cote = $densite['cote'];
        $css = "@page { margin: {$marge}pt {$cote}pt; }\n" . $densite['css'];
        $htmlAjuste = str_replace('</style>', $css . '</style>', $html);

        $pdf = new Dompdf();
        $pdf->set_option('isRemoteEnabled', false);
        $pdf->set_option('isFontSubsettingEnabled', true);
        $pdf->set_option('defaultFont', 'DejaVu Sans');
        $pdf->setPaper('A4', 'portrait');

        // Les lignes d'un tableau Dompdf ne se coupent pas toujours sur une page.
        // Vérifier aussi la position du texte et des images réellement dessinés.
        $deborde = false;
        $pdf->setCallbacks([
            ['event' => 'begin_frame', 'f' => function ($frame, $canvas, $fontMetrics) use (&$deborde, $marge, $cote) {
                if ($frame instanceof Text) {
                    if (trim($frame->get_text()) === '') return;
                    [$x, $y] = $frame->get_position();
                    $style = $frame->get_style();
                    $x += (float) $style->length_in_pt(
                        [$style->margin_left, $style->padding_left, $style->border_left_width],
                        $frame->get_containing_block('w')
                    );
                    $largeur = $fontMetrics->getTextWidth($frame->get_text(), $style->font_family, $style->font_size,
                        $frame->get_text_spacing() + $style->word_spacing, $style->letter_spacing);
                    $hauteur = $fontMetrics->getFontHeight($style->font_family, $style->font_size);
                } elseif (in_array($frame->get_node()->nodeName, ['img', 'tr'], true)) {
                    [$x, $y, $largeur, $hauteur] = $frame->get_border_box();
                } else {
                    return;
                }
                // Une petite tolérance évite les erreurs d'arrondi.
                if ($x < $cote - 2 || $y < $marge - 2
                    || $x + $largeur > $canvas->get_width() - $cote + 2
                    || $y + $hauteur > $canvas->get_height() - $marge + 2) {
                    $deborde = true;
                }
            }],
        ]);
        $pdf->loadHtml($htmlAjuste, 'UTF-8');
        $pdf->render();

        if ($pdf->getCanvas()->get_page_count() === 1 && !$deborde) {
            return $pdf;
        }
        unset($pdf);
        gc_collect_cycles();
    }

    // Aucun texte n'est tronqué, et aucune police ne descend sous 9,5 pt.
    return null;
}
