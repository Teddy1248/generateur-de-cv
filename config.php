<?php
// Les modèles et palettes sont partagés par le formulaire et l'export PDF.
$modeles = [
    'moderne' => 'Moderne',
    'classique' => 'Classique',
    'sidebar' => 'Sidebar',
    'epure' => 'Épuré',
    'elegant' => 'Élégant',
    'professionnel' => 'Professionnel',
    'compact' => 'Compact',
    'academique' => 'Académique',
    'essentiel' => 'Essentiel',
    'signature' => 'Signature',
    'studio' => 'Studio',
    'horizon' => 'Horizon',
    'bicolore' => 'Bicolore',
    'magazine' => 'Magazine',
    'corporate' => 'Corporate',
];

// Les modèles ATS sont tous linéaires. Les neuf styles précédents restent disponibles.
$modelesATS = array_slice($modeles, 0, 9, true) + [
    'ats-sobre' => 'ATS – Sobre',
    'ats-executif' => 'ATS – Exécutif',
    'ats-chronologique' => 'ATS – Chronologique',
    'ats-minimal' => 'ATS – Minimal',
    'ats-technique' => 'ATS – Technique',
    'ats-premium' => 'ATS – Premium',
];

// Modèles visuels à deux colonnes (jamais utilisés en ATS).
$modelesDeuxColonnes = ['moderne', 'classique', 'sidebar', 'studio', 'bicolore', 'magazine'];

// libellé, couleur pastel, fond clair, ton intermédiaire, texte contrasté.
$palettes = [
    'bleu' => ['Bleu', '#b9ddf7', '#e8f4fc', '#cfe8fa', '#125895'],
    'rouge' => ['Rouge', '#f5c0c5', '#fceaec', '#f8d4d8', '#902d42'],
    'orange' => ['Orange', '#fad4ad', '#fdf1e4', '#fce2c7', '#8a451c'],
    'rose' => ['Rose', '#f5c5df', '#fcecf4', '#f8d8e9', '#813c66'],
    'jaune' => ['Jaune', '#f8e7a8', '#fdf7e2', '#faefc4', '#725710'],
    'vert' => ['Vert', '#c3e8c3', '#ebf7eb', '#d6efd6', '#20623f'],
    'violet' => ['Violet', '#dfc8f2', '#f4edfb', '#e9daf6', '#5e3e90'],
    'lavande' => ['Lavande', '#d7d6f4', '#f2f1fb', '#e4e3f8', '#4d4f91'],
    'prune' => ['Prune', '#e3c5d8', '#f6ecf2', '#ecd8e4', '#793961'],
    'corail' => ['Corail', '#f7c9b9', '#fcede8', '#fadacf', '#873d2a'],
    'turquoise' => ['Turquoise', '#b6e3e1', '#e7f6f5', '#cdeceb', '#1b6260'],
    'menthe' => ['Menthe', '#c8eddf', '#edf9f4', '#daf3e9', '#2e654c'],
    'sauge' => ['Sauge', '#d1dfc3', '#f0f4eb', '#e0e9d6', '#4a5f3c'],
    'beige' => ['Beige', '#e9d8c0', '#f8f2ea', '#f0e4d4', '#715334'],
    'marine' => ['Marine', '#c1cfe5', '#ebeff6', '#d5deed', '#304e78'],
    'ardoise' => ['Ardoise', '#d1dce7', '#f0f3f7', '#e0e7ef', '#435269'],
    'anthracite' => ['Anthracite', '#d3d7dd', '#f0f2f4', '#e1e4e8', '#303744'],
    'noir' => ['Noir', '#e2e2e2', '#f5f5f5', '#ebebeb', '#202020'],
    'petrole' => ['Pétrole', '#b9d5db', '#e8f1f3', '#cfe2e7', '#164f60'],
    'emeraude' => ['Émeraude', '#b8e3cd', '#e8f6ee', '#cfecdd', '#176044'],
    'olive' => ['Olive', '#dbdfb5', '#f3f4e7', '#e7e9cd', '#505825'],
    'moutarde' => ['Moutarde', '#eedda8', '#f9f4e2', '#f3e8c4', '#6e4d0b'],
    'terracotta' => ['Terracotta', '#e8c6b9', '#f7ece8', '#efd8cf', '#803b2a'],
    'bordeaux' => ['Bordeaux', '#e6c0cb', '#f7eaee', '#eed4dc', '#762a40'],
    'cerise' => ['Cerise', '#f3bbcd', '#fbe9ee', '#f7d1dd', '#8a2649'],
    'indigo' => ['Indigo', '#c8c8e8', '#ededf7', '#dadaef', '#41447e'],
    'ciel' => ['Ciel', '#c4e8f7', '#ecf7fc', '#d7effa', '#265e7d'],
    'sable' => ['Sable', '#e9dfc9', '#f8f4ed', '#f0e9da', '#68563f'],
];
