# Be The Solution Academy - Elementor Template Instructions

Félicitations ! Vous trouverez dans ce package tous les éléments nécessaires pour recréer votre site web "Be The Solution Academy" sur WordPress avec Elementor.

Suivez attentivement les étapes ci-dessous pour une installation réussie.

## Contenu du Package

- **`/templates`**: Un dossier contenant tous les fichiers de template Elementor (`.json`) pour vos pages, archives, en-tête et pied de page.
- **`/content-setup`**: Un dossier avec les fichiers `cpt_setup.php` et `acf_fields.json` pour créer la structure de contenu personnalisée.
- **`/uploads`**: Un dossier contenant toutes les images de votre site original.
- **`instructions.md`**: Ce fichier.

---

## Étape 1 : Prérequis - Installation des Plugins

Avant de commencer, assurez-vous d'avoir un site WordPress fonctionnel. Ensuite, installez et activez les plugins suivants depuis votre tableau de bord WordPress (`Extensions > Ajouter`) :

1.  **Elementor**: Le constructeur de pages principal.
2.  **Custom Post Type UI (CPT UI)**: Pour créer les types de contenu personnalisés (gratuit).
3.  **Advanced Custom Fields (ACF)**: Pour créer les champs personnalisés pour votre contenu (la version gratuite est suffisante).

---

## Étape 2 : Créer la Structure de Contenu

Pour que votre contenu (Biblio, MOOC, Réseau) soit bien organisé, nous allons créer des "Types de Contenu Personnalisés" (Custom Post Types).

1.  **Activer CPT UI**: Une fois le plugin "Custom Post Type UI" activé, allez dans `CPT UI > Outils > Importer`.
2.  **Importer les CPTs**: Copiez le contenu du fichier `content-setup/cpt_setup.php` (la partie code, pas le fichier entier) et collez-le dans la zone de texte "Importer CPT". Cliquez sur "Importer".
    *   *Alternative*: Si vous préférez, vous pouvez utiliser un plugin comme "Code Snippets" pour ajouter le code PHP du fichier `cpt_setup.php` directement sur votre site. C'est une méthode plus robuste.
3.  **Vérification**: Vous devriez maintenant voir "Biblio", "Réseau", et "MOOC" dans le menu de gauche de votre tableau de bord WordPress.

---

## Étape 3 : Importer les Champs Personnalisés

Maintenant, nous allons ajouter les champs spécifiques à chaque type de contenu (par exemple, le prix d'un cours, l'auteur d'un livre).

1.  **Aller dans ACF**: Dans le menu de gauche, allez dans `Champs personnalisés > Outils`.
2.  **Importer le fichier JSON**: Trouvez la section "Importer des groupes de champs" et cliquez sur "Choisir un fichier". Sélectionnez le fichier `content-setup/acf_fields.json` de ce package.
3.  **Cliquez sur "Importer"**. Vous verrez un message de succès.

---

## Étape 4 : Téléverser les Images

1.  Allez dans `Médiathèque > Ajouter` dans votre tableau de bord WordPress.
2.  Ouvrez le dossier `/uploads` de ce package.
3.  Faites glisser et déposez toutes les images dans la zone de téléversement de la médiathèque WordPress.

---

## Étape 5 : Importer les Templates Elementor

1.  Allez dans `Templates > Kit d'import/export` dans le menu Elementor.
2.  Cliquez sur "Importer un Kit" et sélectionnez le fichier `.zip` complet que vous avez reçu. Elementor s'occupera d'importer tous les templates, les réglages du site, etc.
3.  Suivez les instructions à l'écran. Elementor vous guidera à travers le processus.

---

## Étape 6 : Vérifier l'En-tête et le Pied de Page

L'importation du kit devrait avoir configuré l'en-tête et le pied de page automatiquement. Pour vérifier :

1.  Allez dans `Templates > Theme Builder`.
2.  Vous devriez voir un "Header" et un "Footer". Assurez-vous que les "Conditions d'affichage" sont bien réglées sur "Entire Site".

---

## Étape 7 : Créer les Pages Principales

1.  Allez dans `Pages > Ajouter` pour créer les pages statiques :
    -   **Accueil**
    -   **À propos**
    -   **Contact**
2.  Pour chaque page, cliquez sur "Modifier avec Elementor".
3.  Dans l'éditeur Elementor, cliquez sur l'icône de dossier gris pour ouvrir la bibliothèque de templates.
4.  Allez dans l'onglet "Mes Templates" et insérez le template correspondant que vous avez importé (par exemple, "Homepage" pour la page Accueil).
5.  Enregistrez chaque page.
6.  Enfin, allez dans `Réglages > Lecture` et définissez la page "Accueil" comme votre "Page d'accueil".

---

## Étape 8 : Ajouter Votre Contenu

Votre site est maintenant prêt ! La dernière étape est d'ajouter votre contenu :

-   Allez dans **Biblio** pour ajouter de nouvelles ressources.
-   Allez dans **MOOC** pour ajouter de nouveaux cours.
-   Allez dans **Réseau** pour ajouter de nouveaux mentors.
-   Allez dans **Articles** pour écrire des actualités.

Remplissez les champs personnalisés que nous avons créés pour chaque type de contenu. Le design s'appliquera automatiquement grâce aux templates d'archive que nous avons mis en place.

---

C'est terminé ! Vous avez maintenant une version WordPress entièrement fonctionnelle et modifiable de votre site. Si vous avez des questions, n'hésitez pas.
