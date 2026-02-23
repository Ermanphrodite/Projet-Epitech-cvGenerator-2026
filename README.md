# Générateur de CV
---

Pour utiliser le générateur vous allez avoir besoin d'installer et de vérifier plusieurs prérequis dans cet ordre précis.

## 1. Vérification des prérequis système

Ouvrez un terminal et exécutez les commandes suivantes. Si une version s'affiche, c'est bon. Sinon, installez le logiciel.

* **Git**
* `git --version`


* **PHP**
* `php --version`


* **Composer**
* `composer --version`



## 2. Installation du projet

**1. Créer le dossier**
Ouvrez votre terminal à l'endroit souhaité et lancez :

```
mkdir generateur-cv
cd generateur-cv
```

**2. Initier Composer dans ce dossier**
Génère le fichier `composer.json` de base :

```
composer init --no-interaction
```

**3. Installer Dompdf**
Télécharge la librairie et crée le dossier `vendor` :

```
composer require dompdf/dompdf
```

*Vérification de l'installation :*

```
composer show dompdf/dompdf
```

**4. Importer les fichiers**

* Télécharger l'archive `.zip` du répertoire Github.
* Extraire **tous** les fichiers directement dans le dossier `generateur-cv` (à côté du dossier `vendor`).
---

## 3. Lancer le générateur
Dans le dossier `generateur-cv`, lancez :
```
php -S localhost:8000
```

*(Ensuite, ouvrez `http://localhost:8000` dans votre navigateur, et voilà).*
---