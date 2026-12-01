<!-- readme-explicatif-fr -->

# Theme Export JLG · Emporter un thème et ses compositions

Exporter le thème actif d’un site WordPress et sauvegarder certaines compositions de blocs pour préparer une migration ou un site de test.

*Version documentée sur la branche `main`, révision `f62d8782`.*

![Centre de contrôle des exports sur un site WordPress de démonstration.](docs/readme/01-apercu.webp)

*Centre de contrôle des exports sur un site WordPress de démonstration.* [Source](https://github.com/JLG-WOCFR-DEV/Theme-export-JLG/blob/f62d8782e064493eb6a25de2124c9805e5a2fe6f/theme-export-jlg/theme-export-jlg.php)

## L’idée centrale

L’archive du thème et l’export des compositions répondent à deux formats. L’interface autorise une sélection et la couche PHP valide puis construit le contenu à télécharger.

## Suivre le code

- [`theme-export-jlg/theme-export-jlg.php`](https://github.com/JLG-WOCFR-DEV/Theme-export-JLG/blob/f62d8782e064493eb6a25de2124c9805e5a2fe6f/theme-export-jlg/theme-export-jlg.php)
- [`theme-export-jlg/includes/class-tejlg-export.php`](https://github.com/JLG-WOCFR-DEV/Theme-export-JLG/blob/f62d8782e064493eb6a25de2124c9805e5a2fe6f/theme-export-jlg/includes/class-tejlg-export.php)
- [`theme-export-jlg/includes/class-tejlg-import.php`](https://github.com/JLG-WOCFR-DEV/Theme-export-JLG/blob/f62d8782e064493eb6a25de2124c9805e5a2fe6f/theme-export-jlg/includes/class-tejlg-import.php)
- [`theme-export-jlg/includes/class-tejlg-theme-tools.php`](https://github.com/JLG-WOCFR-DEV/Theme-export-JLG/blob/f62d8782e064493eb6a25de2124c9805e5a2fe6f/theme-export-jlg/includes/class-tejlg-theme-tools.php)

## Stack technique

WordPress, PHP, ZipArchive, stockage `wp_block`, WP-CLI et tests JavaScript/PHP.

## Essayer

Dans un environnement de test, sélectionner une seule composition, inspecter l’export puis l’importer dans une installation témoin.

Installer ou copier le dossier du plugin sur un site WordPress de test, puis activer l’extension dans l’administration.

## Pour aller plus loin

- [Guide d’origine](README-GUIDE.md)
- [Tutoriel Nodevember de yapitw, modèle éditorial](https://github.com/yapitw/nodevember/blob/main/2026/day02-furniture-v3-corner/tutorial/README.md)
