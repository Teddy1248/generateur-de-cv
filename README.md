# Générateur de CV — version 4.1

Le formulaire, les cartes pastel, les boutons, la grande prévisualisation et les technologies d'origine sont conservés : PHP, CSS, JavaScript sans framework et Dompdf. Aucun nouveau paquet à installer.

## Modèles et couleurs

Le menu Modèle de CV change lorsque l'option ATS est activée ou désactivée. Le dernier modèle sélectionné dans chaque mode est mémorisé pendant la visite.

- 15 modèles visuels : Moderne, Classique, Sidebar, Épuré, Élégant, Professionnel, Compact, Académique, Essentiel, Signature, Studio, Horizon, Bicolore, Magazine, Corporate.
- 15 modèles en mode ATS : les 9 styles d'origine adaptés à une seule colonne, ainsi que ATS – Sobre, Exécutif, Chronologique, Minimal, Technique et Premium.
- 28 palettes pastel dans les deux modes : les 16 couleurs précédentes et Anthracite, Noir, Pétrole, Émeraude, Olive, Moutarde, Terracotta, Bordeaux, Cerise, Indigo, Ciel, Sable.

Les 21 styles distincts sont définis dans `config.php`, et les nouveaux styles sont partagés entre l'aperçu et le PDF dans `assets/css/modeles.css`. La version 4.1 adoucit les 28 palettes : les fonds, bandeaux et bordures sont pastel, y compris Bicolore. Chaque palette possède un ton de texte foncé pour assurer la lisibilité des titres sur fond pastel. Le design du formulaire et les fonctions d’export A4 restent identiques.

## Mode ATS (activé par défaut)

Le document ATS utilise une seule colonne, du véritable texte sélectionnable, une police classique, des rubriques conventionnelles et des coordonnées dans le corps du document. Aucune photo ni tableau de mise en page ne figure dans le PDF ATS. Les textes vides sont omis et les informations sont conservées dans l'ordre saisi.

Saisissez les expériences et formations de la plus récente à la plus ancienne. Indiquez le poste, l'entreprise, les missions, le diplôme et l'établissement. Reprenez les mots-clés pertinents de l'offre sans inventer d'informations. Un CV adapté à l'ATS ne garantit pas la réussite auprès de tous les logiciels.

## Une seule page A4

Le fichier `pdf.php` essaie jusqu'à trois densités de mise en page : standard, resserrée et compacte. Il diminue les espacements, les marges et, si nécessaire, la taille du texte, avec une limite de 9,5 points pour le corps du CV. Il vérifie le nombre de pages calculé par Dompdf et les limites de rendu des textes, images et lignes de tableau.

Si le rendu ne tient toujours pas sur une page, l'export renvoie un message explicite. Le formulaire reste ouvert avec toutes les saisies. Raccourcissez les descriptions ou sélectionnez un modèle plus compact et réessayez. Aucun contenu n'est volontairement tronqué ni masqué pour faire tenir le CV. L'aperçu reste indicatif : le moteur PDF décide de la densité finale.

Le champ Nom du fichier PDF permet de personnaliser le téléchargement (exemple : CV-Teddy-Sibu). L'extension .pdf est automatique. Le téléchargement conserve les accents, espaces, tirets, chiffres, traits de soulignement et parenthèses autorisés. Un champ vide donne cv.pdf.

## Photos jusqu'à 10 Mo

Le navigateur convertit les images qu'il sait lire en JPEG, au maximum 1 000 pixels sur le grand côté. Si nécessaire, `photo.php` tente une conversion côté serveur via Imagick ou GD. JPG, PNG, GIF, WebP, BMP, SVG, AVIF et d'autres formats sont possibles selon les décodeurs ; HEIC/HEIF, TIFF, JXL, JP2 ou PSD nécessitent des décodeurs compatibles. Les fichiers animés deviennent des images fixes. Une photo originale peut peser jusqu'à 10 Mo (10 × 1 024 × 1 024 octets) ; les petites photos restent acceptées.

Le JPEG préparé remplace le fichier original lors de l'export. Le mode ATS ne transmet ni la photo ni le JPEG. Les métadonnées sont retirées de la version préparée et aucune photo n'est stockée durablement par le site.

## Structure du code

- `index.php` : formulaire et aperçu.
- `config.php` : modèles visuels et ATS, modèles à deux colonnes, palettes.
- `assets/css/index.css` : design du site et styles d'aperçu existants.
- `assets/css/modeles.css` : styles communs des nouveaux modèles.
- `assets/js/script.js` : aperçu, couleurs, photos, ajout/retrait, téléchargement.
- `export.php` : validation des données et réponse HTTP.
- `cv.php` : contenu HTML et mise en page du CV.
- `pdf.php` : rendu A4 et contrôle de la pagination.
- `images.php`, `photo.php` : conversion des photos.
- `.user.ini`, `demarrer.sh` : limites PHP et lancement local.
- `vendor/`, `composer.json`, `composer.lock` : Dompdf et dépendances déjà fournies.

Le fichier historique `assets/script.js` n'est pas utilisé. Le script actif est `assets/js/script.js`.

## Lancer le site en local

PHP 8.1 ou ultérieur, DOM/XML et mbstring sont nécessaires. GD ou Imagick est recommandé pour les images. Depuis le dossier décompressé :

```bash
cd generateur-cv-o2switch-ready
bash demarrer.sh
```

Ouvrez http://localhost:8000. Pour arrêter : Ctrl + C.

Le script lance PHP avec upload_max_filesize=10M, post_max_size=16M et memory_limit=256M. En cas d'erreur POST supérieure à 8 Mo, utilisez ce script plutôt que php -S seul.

## Mise à jour sur o2switch

1. Sauvegarder la version en ligne.
2. Envoyer **le contenu** du dossier generateur-cv-o2switch-ready dans la racine du site ou sous-domaine.
3. Remplacer les fichiers correspondants, y compris les nouveaux fichiers pdf.php et assets/css/modeles.css. Ne pas oublier vendor/ et .user.ini (afficher les fichiers cachés).
4. Utiliser PHP 8.1 ou ultérieur avec les extensions indiquées ci-dessus. Aucune base de données nécessaire.
5. Contrôler que la configuration du serveur autorise les photos de 10 Mo.

## Vérification sur PHP avant mise en ligne

Cette version a fait l'objet de vérifications statiques et de simulations du DOM en JavaScript : les 30 choix mode/modèle, les 28 palettes pastel dans les deux modes, la mémorisation du modèle, la saisie et le retrait des blocs, le nom de fichier UTF-8, le rejet simulé d'un CV trop long, l'exclusion des photos du formulaire ATS. Contrôle des 28 nouvelles palettes de la version 4.1 : les tons des titres ont un contraste minimum de 5:1 sur leur fond pastel principal, les deux nuances claires et le blanc. La syntaxe JavaScript et Bash a été vérifiée.

Le moteur PHP et le navigateur Chromium exécutable ne sont pas disponibles dans l'environnement de création. Le rendu Dompdf réel, la syntaxe PHP exécutée, l'aspect visuel final et l'extraction de texte PDF doivent être contrôlés sur un serveur PHP. Aucun logiciel ATS propriétaire n'a été testé.

- Générer un CV ATS avec plusieurs expériences et formations, puis tester deux nouveaux styles et deux palettes.
- Vérifier le nombre de pages indiqué par le lecteur PDF, les accents et le texte sélectionnable. Copier le texte pour vérifier son ordre et la présence de toutes les informations.
- Désactiver le mode ATS et tester les modèles Studio, Bicolore ou Magazine avec photo.
- Saisir un texte très long : le téléchargement doit soit produire un PDF complet d'une page, soit afficher l'erreur de longueur, avec les saisies toujours présentes.
- Vérifier que le téléchargement conserve le nom personnalisé.

Optionnel, depuis un terminal équipé de pdfinfo et pdftotext (Poppler), après téléchargement :

```bash
pdfinfo CV.pdf
pdftotext CV.pdf -
```

La commande pdfinfo doit indiquer Pages: 1 et une taille A4. Le texte extrait doit reprendre les informations saisies dans leur ordre naturel pour un modèle ATS.
