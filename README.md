# 💬 Application de Chat Instantané — PHP MVC POO

Ce projet est une application de **messagerie instantanée** développée en **PHP**, en respectant une architecture **MVC** moderne et une logique **orientée objet**.  
Les utilisateurs peuvent s’inscrire, se connecter, envoyer des messages en temps réel (via AJAX), et discuter entre eux dans une interface simple et fluide.

---

## 🚀 Stack utilisée

- **PHP 8+**
- **Architecture MVC simple**
- **Programmation Orientée Objet (POO)**
- **PDO** (connexion sécurisée à la base de données)
- **MySQL / PhpMyAdmin**
- **AJAX (Fetch API)** pour l’actualisation instantanée du chat
- **HTML / CSS / JavaScript**

---

## 🧭 Fonctionnalités principales

### 🔐 Gestion utilisateur
- Inscription  
- Connexion  
- Déconnexion  
- Session sécurisée   

### 💬 Messagerie instantanée
- Envoi de messages en temps réel  
- Rafraîchissement automatique toutes les 500 ms  
- Affichage instantané du message envoyé  
- Différenciation visuelle entre :
  - **vos messages**
  - **les messages des autres utilisateurs**
- Historique complet des messages  
- Protection contre les messages vides  

### 🧱 Architecture MVC propre
- **Models** : gestion des utilisateurs et des messages  
- **Controllers** : logique métier (authentification, chat, logout)  
- **Views** : affichage HTML  
- **Fichiers publics** : endpoints AJAX, assets JS/CSS  

---

## 👤 Comptes de démonstration

Pour tester rapidement l’application :

### 🔸 Utilisateur 1
- Email : `test@test.com`  
- Mot de passe : `123`

### 🔸 Utilisateur 2
- Email : `dave@lopper.com`  
- Mot de passe : `456`

### 🔸 Utilisateur 3
- Email : `penelope@solete.com`  
- Mot de passe : `789`

![Comptes utilisateurs crées en base de données](./public/images/creation_compte_bdd.png)

![Messages enregistrés en base de données directement aprés l'échange entre utilisateurs](./public/images/messages_bdd.png)

> ⚠️ Les mots de passe sont hashés en base de données.  
> Ces comptes servent uniquement à tester la discussion entre deux ou trois utilisateurs.

---

## 📌 Fonctionnement du chat

1. L’utilisateur se connecte  
2. Il accède à la page du chat  
3. Le JavaScript :
   - récupère les messages via `messages.php`
   - met à jour la boîte de dialogue toutes les 500 ms  
4. Lorsqu’un message est envoyé :
   - il est enregistré en base via le `ChatController`
   - la page se recharge
   - le JS recharge immédiatement les messages  
5. Le chat fonctionne en **instantané**, sans WebSocket

---

## 🔧 Axes d'amélioration

- Ajouter un système de **WebSockets** pour un vrai temps réel sans rafraîchissement  
- Ajouter les **avatars utilisateurs**  
- Ajouter l’indicateur “**X est en train d’écrire…**”  
- Ajouter les **messages privés** (DM)  
- Ajouter les **statuts en ligne / hors ligne**    
- Améliorer le design (bulles type Messenger, thèmes, animations)  
- Ajouter la possibilité de **supprimer ses messages**  
- Ajouter un système de **notifications**
- Lors de l'inscription, pouvoir vérifier si les mots de passe sont identiques


