# Projet L3 — QRiosity

## 1. À propos

Application web permettant de gérer une exposition augmentée, développée avec le framework **CodeIgniter 4**.

- Lien : **https://obiwan.univ-brest.fr/~e21811674/**
- Serveur : obiwan.univ-brest.fr
- **MariaDB** : 11.8.6 – Base de données.
- **phpMyAdmin** : 5.2.2 – Administration des bases de données.
- **Apache** : Serveur web.
- **PHP** : 8.4.24 – Langage côté serveur.
- **Debian** : 13.8 (Trixie) – Système d'exploitation.


### 1.1 Descriptif des versions

**V1 – Sprint 1 (Front Office)** : Première version de l'application destinée aux utilisateurs, regroupant les fonctionnalités accessibles depuis l'interface publique.

**V2 – Sprint 2 (Back Office)** : Deuxième version de l'application destinée aux administrateurs et gestionnaires, permettant la gestion et l'administration de l'application.


## 2. Organisation du projet

La documentation et le suivi du projet sont centralisés sur GitLab :

- **Wiki** : documentation et informations relatives au projet.
- **Issues** : gestion des tâches et suivi des évolutions.
- **Board** : visualisation et suivi de l'avancement du projet.

## 3. Comptes de test

### 3.1. Comptes administrateur

| Adresse e-mail | Mot de passe |
|---|---|
| `gEstionnaire@qriosity.fr` | `A7cWm7y7vFzq//` |
| `gEstionnaire2@qriosity.fr` | `r9Kon4MWu9JP//` |
| `mariam@qriosity.fr` | `Mim-98#!` |

### 3.2. Comptes organisateur

| Adresse e-mail | Mot de passe |
|---|---|
| `organisAteur@qriosity.fr` | `DpKQaqHOd64t//` |
| `organisAteur2@qriosity.fr` | `6XhmXW44NkCr` |
| `antoine.kerbrat@qriosity.fr` | `Ant0ine#Qri2026!` |
| `claire.le.gall@qriosity.fr` | `Cl4ire#Brest2026!` |
| `julien.lemoine@qriosity.fr` | `Julien#Art2026!` |
| `marie.tanguy@qriosity.fr` | `Marie#Expo2026!` |
| `sophie.bouvet@qriosity.fr` | `S0phie#Galerie26!` |

## 4. QR codes à scanner

Deux types de QR codes sont disponibles pour tester l'application :

| Œuvre individuelle | Œuvre collective |
|:---:|:---:|
| <img src="ORcode_ovr_individuelle-1.png" width="120"> | <img src="QRcode_ovr_collective-1.png" width="120"> |


## 5. Tickets de test pour l'ajout de commentaires

Les tickets suivants permettent de tester les différentes situations liées à l'ajout de commentaires.

### 5.1. Tickets valides — Délai de visite respecté

Ces tickets respectent le délai de visite de **3 heures**.

| Matricule | Mot de passe | Heure de création |
|---|---|---|
| `bbY10T` | `7pBC5h8uX3aCnVa` | 15:00:00 |
| `5H54T4` | `wOcyUDhmQRz8DIs` | 15:30:00 |
| `aaw22f` | `CaWTrrHWmXnVekO` | 15:30:00 |
| `aaq16p` | `aGCUrmihkF9rHWm` | 15:40:00 |

### 5.2. Tickets valides — Délai de visite dépassé

Ces tickets sont valides, mais le délai de visite de 3 heures est dépassé.

| Matricule | Mot de passe |
|---|---|
| `aae04J` | `gnS0_EAQbiPY9Ao` |
| `bcp11i` | `tGLymZyIG7fTobD` |

### 5.3. Tickets invalides

| Matricule | Mot de passe |
|---|---|
| `AZERTY` | `AZERTY12_o45679` |
| `aab01o` | `yqj8pzsmjkyyYUs` |

### 5.4. Tickets inexistants

| Matricule | Mot de passe |
|---|---|
| `AaaAPL` | `ojhgfDRV_98123kj` |


## 6. Sauvegarde et déploiement du projet

### 6.1. Sur le serveur Obiwan

Serveur : **obiwan.univ-brest.fr**

### 6.2 Commande LINUX 

1) Se placer dans le répertoire **public_html**
2) Créer le lien symbolique : ```ln -s V1 prod```
3) Chnager les droits d'accès : ```chmod -R g+w prod/ci/writable```  (-R récursif)
4) Supprimer un lien symbolique: ```rm prod```

### 6.3 SFTP 

- ouvrir l’explorateur de fichiers,
- faire la combinaison de touches **Ctrl+L** (ou onglet “Autres emplacements”),
- entrer l’adresse : **sftp://exxxxxxxx@obiwan.univ-brest.fr**
- puis dans la fenêtre qui suit, entrer son mot de passe ENT.


### 6.4 Sur GITLAB

#### 6.4.1 Préparation

- Via un terminal sous Linux, se connecter à son compte sur obiwan en **SSH**
- Se rendre dans le répertoire de développement « V1 » : ```cd V1```

#### 6.4.2 Sauvegarde

- Initialiser git dans ce répertoire : ```git init .```
- Renommer la branche master en main⇒ : ```git branch -m main```
- Vérifier le statut des fichiers dans le dépôt : git status
- Ajouter le répertoire ci à la traque : ```git add .```     OU      ```git add ci```
- Vérifier le statut des fichiers dans le dépôt : ```git status```
- Lier le dépôt à son auteur : 
        ```git config user.name "Nom Prénom"```
        ```git config user.email mon.mail@etudiant.univ-brest.fr```
- Créer la version pour sauvegarder l’état actuel des fichiers traqués : ```git commit -m "V1_0 de l’appli Web"```
- Créer une nouvelle branche, ici V1 : ```git branch V1_0```
- Se positionner dans la nouvelle branche V1 : ```git checkout V1_0```
- Créer le lien distant : ```git remote add gitlab **https://gitlab-depinfo.univ-brest.fr/exxxxxxxx/qriosity.git**```
- Envoyer le code sur le dépôt distant dans la branche V1 : ```git push gitlab V1_0```

#### 6.4.3 Mise à jour

- ```git status```
- Puis on ajoute le(s) fichier(s) modifié(s) au dépôt (ex. d’ajout du fichier Routes.php) : ```git add ci/app/Config/Routes.php```
- puis, ```git commit -m "Mise à jour fichier Routes"```
- ```git push gitlab V1```


## 7. Objets programmés de la base de données

| Nom | Type | Description |
|---|---|---|
| `liste_langues` | Fonction | Récupère les langues dans lesquelles une œuvre a été traduite. |
| `nombre_ticket` | Fonction | Compte le nombre de tickets associés à un visiteur. |
| `get_matricule` | Fonction | Génère aléatoirement un matricule de 6 caractères. |
| `get_mdp` | Fonction | Génère aléatoirement un mot de passe de 15 caractères. |
| `ticket_valide` | Fonction | Vérifie si un ticket dépasse le délai de validité de 3 heures. |
| `afficher_oeuvres` | Procédure | Affiche les œuvres avec leurs informations, leurs exposants et leurs langues. |
| `add_ticket` | Procédure | Crée un ticket avec un matricule et un mot de passe générés automatiquement. |
| `modifier_etat` | Procédure | Active ou désactive un profil selon son état actuel. |
| `enter_commentaire` | Procédure | Enregistre un commentaire dans le livre d'or après vérification du ticket et du délai autorisé. |
| `ajout_ticket` | Trigger | Vérifie l'unicité du matricule et du mot de passe lors de l'insertion d'un ticket. |
| `active_ticket` | Trigger | Active automatiquement un ticket lors de son insertion. |
| `LIEN_EXPOSANTS` | Vue | Affiche les exposants associés à chaque œuvre avec leurs informations. |
| `DONNEES_VISITEURS` | Vue | Regroupe les informations des tickets, des visiteurs et de leurs commentaires. |


## 8. Amélioration(s)

Finalisation du Back Office (V2) avec l'intégration des fonctionnalités CRUD (ajout, consultation, modification et suppression des données).
