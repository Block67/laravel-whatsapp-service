# 📱 WhatsApp Multi-Session API

API REST complète pour gérer plusieurs sessions WhatsApp avec Laravel 10 et Node.js.

---

## 🚀 Installation

### Prérequis
- PHP 8.1+
- Composer
- Node.js 16+
- MySQL/PostgreSQL
- Git

### 1. Installation Laravel

```bash
# Cloner ou créer le projet Laravel
composer create-project laravel/laravel:^10.0 whatsapp-api
cd whatsapp-api

# Installer les dépendances
composer install

# Copier .env
cp .env.example .env

# Générer la clé
php artisan key:generate

# Configurer la base de données dans .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=whatsapp_api
DB_USERNAME=root
DB_PASSWORD=

# Ajouter l'URL du serveur Node.js
NODE_WHATSAPP_URL=http://localhost:3000

# Créer la base de données
mysql -u root -p -e "CREATE DATABASE whatsapp_api"

# Lancer les migrations
php artisan migrate
```

### 2. Installation Serveur Node.js

```bash
# Créer le dossier nodejs-whatsapp à la racine du projet
mkdir nodejs-whatsapp
cd nodejs-whatsapp

# Initialiser package.json avec type: module
npm init -y

# Installer les dépendances Baileys
npm install @whiskeysockets/baileys@^6.4.1
npm install axios@^0.27.2 chalk@^5.0.1 connect-flash@^0.1.1
npm install express@^4.18.1 express-session@^1.17.3 socket.io@^4.5.1
npm install qrcode@^1.5.3 pino@^8.11.0 cors@^2.8.5

# Installer nodemon pour le dev
npm install --save-dev nodemon

# Créer la structure
mkdir routes controllers
```

**Important :** Modifiez le `package.json` pour ajouter `"type": "module"`

### 3. Démarrage des Serveurs

**Terminal 1 - Laravel:**
```bash
php artisan serve
# API Laravel sur http://localhost:8000
```

**Terminal 2 - Node.js:**
```bash
cd nodejs-whatsapp
npm start
# Serveur WhatsApp sur http://localhost:3000
```

---

## 📋 Plans et Limites

| Plan | Sessions Max | Messages/Jour | Prix |
|------|-------------|---------------|------|
| **Basic** | 1 | 500 | Gratuit |
| **Pro** | 5 | 5,000 | 29€/mois |
| **Entreprise** | 20 | 50,000 | 99€/mois |

---

## 🔑 Authentification

### Inscription
```http
POST /api/auth/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "plan": "basic"
}
```

**Réponse:**
```json
{
  "message": "Utilisateur créé avec succès",
  "user": {...},
  "api_key": "wa_abcd1234...",
  "subscription": {...}
}
```

### Récupérer l'API Key
```http
POST /api/auth/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Réponse:**
```json
{
  "api_key": "wa_abcd1234...",
  "subscription": {...}
}
```

---

## 🔥 Avantages de Baileys vs WhatsApp-Web.js

### Pourquoi Baileys ?

✅ **Plus stable** : Moins de disconnections
✅ **Plus rapide** : Pas besoin de Chrome/Puppeteer
✅ **Moins de ressources** : Utilise moins de RAM
✅ **Multi-device natif** : Support officiel WhatsApp Multi-Device
✅ **Auto-reconnexion** : Gère automatiquement les reconnexions
✅ **WebSocket natif** : Communication directe avec WhatsApp
✅ **Production-ready** : Utilisé par des milliers d'entreprises

### Fonctionnalités Baileys

- ✅ Authentification multi-fichiers (plus sécurisé)
- ✅ Store en mémoire pour les messages
- ✅ Support complet des médias (images, vidéos, audio, documents)
- ✅ Envoi de contacts et localisation
- ✅ Gestion des groupes
- ✅ Lecture des messages entrants
- ✅ Socket.io pour événements temps réel
- ✅ Retry automatique en cas d'échec

---

## 🔄 Nouveautés avec Socket.io

Le serveur Node.js émet maintenant des événements en temps réel :

```javascript
// Écouter le QR code en temps réel
socket.on('qr-session_xyz123', (data) => {
  console.log('Nouveau QR:', data.qr);
  // Afficher le QR
});

// Écouter la connexion
socket.on('connected-session_xyz123', (data) => {
  console.log('Connecté !', data.phone);
});
```

---

## 📡 Gestion des Sessions

### Headers requis
```
X-API-Key: votre_api_key
```

### 1. Créer une Session
```http
POST /api/sessions
X-API-Key: wa_abcd1234...
```

**Réponse:**
```json
{
  "message": "Session créée avec succès",
  "session_id": "session_xyz123",
  "access_token": "tk_abcdef...",
  "status": "pending"
}
```

### 2. Obtenir le QR Code
```http
GET /api/sessions/{session_id}/qr
X-API-Key: wa_abcd1234...
```

**Réponse:**
```json
{
  "qr": "data:image/png;base64,iVBORw0KG...",
  "status": "qr_ready",
  "message": "Scannez le QR code avec WhatsApp"
}
```

### 3. Vérifier le Statut
```http
GET /api/sessions/{session_id}/status
X-API-Key: wa_abcd1234...
```

**Réponse:**
```json
{
  "session_id": "session_xyz123",
  "status": "connected",
  "phone_number": "229xxxxxxxx"
}
```

### 4. Liste des Sessions
```http
GET /api/sessions
X-API-Key: wa_abcd1234...
```

**Réponse:**
```json
{
  "sessions": [...],
  "total": 2,
  "max_sessions": 5
}
```

### 5. Supprimer une Session
```http
DELETE /api/sessions/{session_id}
X-API-Key: wa_abcd1234...
```

---

## 💬 Envoi de Messages

### Headers requis
```
X-API-Key: votre_api_key
X-Access-Token: votre_access_token
```

### 1. Envoyer un Message Texte
```http
POST /api/messages/text
X-API-Key: wa_abcd1234...
X-Access-Token: tk_abcdef...
Content-Type: application/json

{
  "to": "229xxxxxxxx",
  "message": "Bonjour! Ceci est un test."
}
```

### 2. Envoyer une Image
```http
POST /api/messages/image
X-API-Key: wa_abcd1234...
X-Access-Token: tk_abcdef...
Content-Type: application/json

{
  "to": "229xxxxxxxx",
  "image": "https://example.com/image.jpg",
  "caption": "Regardez cette image!"
}
```

### 3. Envoyer une Vidéo
```http
POST /api/messages/video
X-API-Key: wa_abcd1234...
X-Access-Token: tk_abcdef...
Content-Type: application/json

{
  "to": "229xxxxxxxx",
  "video": "https://example.com/video.mp4",
  "caption": "Ma vidéo"
}
```

### 4. Envoyer un Audio
```http
POST /api/messages/audio
X-API-Key: wa_abcd1234...
X-Access-Token: tk_abcdef...
Content-Type: application/json

{
  "to": "229xxxxxxxx",
  "audio": "https://example.com/audio.mp3"
}
```

### 5. Envoyer un Document
```http
POST /api/messages/document
X-API-Key: wa_abcd1234...
X-Access-Token: tk_abcdef...
Content-Type: application/json

{
  "to": "229xxxxxxxx",
  "document": "https://example.com/doc.pdf",
  "filename": "mon-document.pdf"
}
```

### 6. Envoyer un Contact
```http
POST /api/messages/contact
X-API-Key: wa_abcd1234...
X-Access-Token: tk_abcdef...
Content-Type: application/json

{
  "to": "229xxxxxxxx",
  "contact": {
    "name": "John Doe",
    "number": "229xxxxxxxx"
  }
}
```

### 7. Statistiques des Messages
```http
GET /api/messages/stats
X-API-Key: wa_abcd1234...
```

**Réponse:**
```json
{
  "messages_sent_today": 45,
  "daily_limit": 500,
  "remaining_today": 455
}
```

---

## 🔒 Sécurité

- **API Key:** Authentifie l'utilisateur
- **Access Token:** Identifie la session WhatsApp
- Les deux sont requis pour envoyer des messages
- L'API Key est générée automatiquement à l'inscription
- L'Access Token est généré lors de la création d'une session

---

## ⚡ Scalabilité

### Pour Production

1. **Utiliser PM2 pour gérer les processus:**
```bash
npm install -g pm2

# Démarrer le serveur Node.js
cd nodejs-whatsapp
pm2 start server.js --name whatsapp-baileys

# Surveiller les logs
pm2 logs whatsapp-baileys

# Sauvegarder la config
pm2 save
pm2 startup

# Gérer les processus
pm2 restart whatsapp-baileys
pm2 stop whatsapp-baileys
pm2 delete whatsapp-baileys
```

2. **Configuration PM2 avancée (ecosystem.config.js):**
```javascript
module.exports = {
  apps: [{
    name: 'whatsapp-baileys',
    script: './server.js',
    instances: 1,
    exec_mode: 'fork',
    max_memory_restart: '1G',
    env: {
      NODE_ENV: 'production',
      PORT: 3000
    },
    error_file: './logs/err.log',
    out_file: './logs/out.log',
    log_date_format: 'YYYY-MM-DD HH:mm:ss Z'
  }]
};

// Démarrer avec: pm2 start ecosystem.config.js
```

2. **Load Balancer:**
   - Utilisez Nginx pour distribuer les requêtes
   - Déployez plusieurs instances Node.js

3. **Base de données:**
   - Utilisez PostgreSQL pour plus de performance
   - Ajoutez des index sur les colonnes fréquemment requêtées

4. **Cache:**
```bash
composer require predis/predis
```
Configurez Redis pour le cache Laravel

5. **Queue Jobs:**
```php
// Dans .env
QUEUE_CONNECTION=database

// Créer la table des jobs
php artisan queue:table
php artisan migrate

// Lancer le worker
php artisan queue:work
```

---

## 🐛 Dépannage

### Le QR code n'apparaît pas
- Vérifiez que le serveur Node.js est démarré
- Attendez 5-10 secondes après la création de la session
- Baileys prend quelques secondes pour se connecter aux serveurs WhatsApp
- Vérifiez les logs du serveur Node.js : `pm2 logs whatsapp-baileys`

### Session déconnectée
- Baileys se reconnecte automatiquement (max 5 tentatives)
- Si les 5 tentatives échouent, recréez la session
- Les sessions peuvent expirer si elles ne sont pas utilisées pendant 14 jours

### Erreur "Session non connectée"
- Vérifiez le statut avec `GET /session/status/{sessionId}`
- Assurez-vous que le QR code a été scanné
- Attendez quelques secondes après le scan pour que la connexion s'établisse

### Erreur 429 (Limite atteinte)
- Vous avez atteint votre limite quotidienne
- Passez à un plan supérieur ou attendez le lendemain

### Messages non envoyés
- Vérifiez que la session est connectée (status = "connected")
- Vérifiez le format du numéro : `229xxxxxxxx` (sans espaces ni +)
- Vérifiez que le destinataire a WhatsApp

### Erreur "Too many requests"
- WhatsApp limite l'envoi de messages trop rapide
- Ajoutez un délai entre les envois (recommandé : 1-2 secondes)

### Mémoire élevée
- Baileys garde un store en mémoire
- Redémarrez le serveur Node.js périodiquement
- Ajoutez `max_memory_restart: '1G'` dans la config PM2

---

## 📊 Monitoring

### Logs Laravel
```bash
tail -f storage/logs/laravel.log
```

### Logs Node.js
Les logs apparaissent dans la console où vous avez lancé `npm start`

---

## 🔄 Mise à Jour

```bash
# Laravel
composer update
php artisan migrate

# Node.js
cd nodejs-whatsapp
npm update
```

---

## 📝 Exemple Complet d'Utilisation

```javascript
// 1. S'inscrire
const register = await fetch('http://localhost:8000/api/auth/register', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
  body: JSON.stringify({
    name: 'Test User',
    email: 'test@example.com',
    password: 'password123',
    plan: 'basic'
  })
});
const { api_key } = await register.json();

// 2. Créer une session
const session = await fetch('http://localhost:8000/api/sessions', {
  method: 'POST',
  headers: { 'X-API-Key': api_key }
});
const { session_id, access_token } = await session.json();

// 3. Obtenir le QR code
const qr = await fetch(`http://localhost:8000/api/sessions/${session_id}/qr`, {
  headers: { 'X-API-Key': api_key }
});
const { qr: qrCode } = await qr.json();
// Afficher qrCode dans une balise <img src="...">

// 4. Envoyer un message (après scan du QR)
const message = await fetch('http://localhost:8000/api/messages/text', {
  method: 'POST',
  headers: {
    'Content-Type': 'application/json',
    'X-API-Key': api_key,
    'X-Access-Token': access_token
  },
  body: JSON.stringify({
    to: '229xxxxxxxx',
    message: 'Hello from API!'
  })
});
```

---

## 📞 Support

Pour toute question ou problème, créez une issue sur le dépôt GitHub.

**Bon développement! 🚀**