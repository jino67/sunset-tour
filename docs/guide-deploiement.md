# Guide de déploiement — Sunset Tour

Ce guide couvre tout ce qu'il faut configurer avant la mise en ligne : paiement Mobile Money (Ray Plus Money), agent WhatsApp Business (Twilio), et les clés IA (chatbot).

---

## 1. Ray Plus Money — Paiement Mobile Money

### 1.1 Créer un compte et récupérer les clés

1. Se connecter sur **[app.rayplusmoney.com](https://app.rayplusmoney.com)**
2. Aller dans **Merchants → API Projects**
3. Créer un nouveau projet (donner un nom : "Sunset Tour")
4. Cliquer sur l'icône crayon du projet, puis copier :
   - **API KEY**
   - **API TOKEN**
5. **Demander explicitement l'activation de la fonctionnalité Payin sur le compte marchand.** Avoir des clés valides ne suffit pas : tant que Payin n'est pas activé, chaque création de facture est rejetée. Contact : **donald.ablo@payplus.africa**
6. Demander aussi l'accès à un environnement **sandbox** (test) pour valider l'intégration sans vrai argent.

### 1.1 bis · Diagnostiquer un rejet

Un rejet arrive en **HTTP 200** avec `response_code: "01"`. Le motif réel est dans **`response_text`** (le champ `description` est toujours vide), sous la forme `Echec (CodeNN)`. La table complète des sous-codes est publiée ici, en accès libre :

```
https://client.rayplusmoney.com/wiki/createInvoice
```

Les plus fréquents :

| Sous-code | Signification |
|---|---|
| `Code00` | Échec d'authentification (clés invalides) |
| `Code01` | **Payin non activé sur le compte marchand** |
| `Code02` | Montant hors des bornes autorisées |
| `Code03` | IP refusée |
| `Code07` | Aucun réseau Mobile Money configuré |
| `Code08` | Erreur dans les données envoyées |
| `Code14` | Identifiants de portefeuille incorrects |

Ces motifs sont journalisés automatiquement dans `storage/logs/laravel.log` sous l'entrée `Ray Plus Money: invoice rejected`.

### 1.2 Renseigner dans `.env`

```env
PAYMENT_GATEWAY_BASE_URL=https://app.rayplusmoney.com
PAYMENT_GATEWAY_API_KEY=<coller ici l'API KEY>
PAYMENT_GATEWAY_API_TOKEN=<coller ici l'API TOKEN>
```

> **Note :** La base URL ne doit PAS inclure `/pay/v01` — cela fait partie du chemin des endpoints, géré automatiquement par le service.

### 1.3 Configurer l'URL du webhook dans Ray Plus Money

Dans le dashboard Ray Plus Money (ou via le formulaire d'inscription du projet), indiquer comme `callback_url` :

```
https://sunset-tour.com/webhooks/payment
```

> En développement local (pas de domaine public), utiliser **[ngrok](https://ngrok.com)** pour exposer `localhost` :
> ```bash
> ngrok http 8000
> # Utiliser l'URL https://xxxxx.ngrok.io/webhooks/payment temporairement
> ```

### 1.4 Comment fonctionne le flux de paiement

```
Visiteur remplit le wizard → POST /reservation (Laravel)
    → Laravel crée la réservation en base (statut: en_attente, paiement_statut: null)
    → Laravel appelle Ray Plus Money /pay/v01/redirect/checkout-invoice/create
    → Ray Plus Money renvoie response_code "00" + response_text = URL de la page de paiement
    → Laravel renvoie {payment_url: "..."} au wizard JS
    → Le navigateur redirige vers la page de paiement Ray Plus Money

Le visiteur paie sur la page Ray Plus Money (Mobile Money)
    ↓ Option 1 : Ray Plus Money envoie un POST webhook à /webhooks/payment
        → Laravel vérifie via GET /confirm (double vérification anti-fraude)
        → Si status = "completed" : réservation → confirmée, places réservées
    ↓ Option 2 : Le visiteur revient sur le site (GET /reservation/payment-return)
        → Laravel vérifie via GET /confirm
        → Affiche succès ou échec
```

### 1.5 Sécurité anti-fraude — vérification croisée

**Ne jamais confirmer une réservation sur la seule base du payload webhook.**

Le code implémente déjà la vérification croisée : quand un webhook `status: completed` est reçu, le service rappelle l'API `/confirm` côté serveur pour valider le statut réel avant toute modification en base.

Si Ray Plus Money fournit une signature (HMAC ou autre) pour authentifier ses webhooks, la demander au support et l'ajouter dans `PaymentWebhookController::webhook()` avec un header comme `X-Signature`.

---

## 2. Twilio WhatsApp Business — Agent chatbot

### 2.1 Ajouter le numéro au Business Portfolio Twilio

Le numéro WhatsApp officiel : **+225 07 11 11 16 26**

1. Se connecter sur **[console.twilio.com](https://console.twilio.com)**
2. Aller dans **Messaging → Senders → WhatsApp Senders**
3. Cliquer **"Add Sender"** → choisir **"Connect your own WhatsApp Business number"**
4. Entrer le numéro : `+22507111126` (format international sans espaces)
5. Twilio enverra un code de vérification sur ce numéro (par SMS ou appel)
6. Une fois le numéro vérifié, il apparaît dans la liste des senders WhatsApp

### 2.2 Configurer le webhook entrant (messages reçus)

Dans la console Twilio, pour le numéro WhatsApp :

1. Aller dans **Messaging → Senders → WhatsApp Senders → [votre numéro]**
2. Dans le champ **"A Message Comes In"** (webhook), entrer :
   ```
   https://sunset-tour.com/webhooks/whatsapp
   ```
   Méthode : **HTTP POST**
3. Sauvegarder

### 2.3 Récupérer les clés Twilio

Dans **[console.twilio.com](https://console.twilio.com)** → Dashboard :
- **Account SID** : commence par `AC...`
- **Auth Token** : afficher et copier

### 2.4 Renseigner dans `.env`

```env
WHATSAPP_NUMBER=22507111126
TWILIO_ACCOUNT_SID=ACxxxxxxxxxxxx
TWILIO_AUTH_TOKEN=xxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

> Le `WHATSAPP_NUMBER` doit être sans `+` et sans espaces. C'est le même numéro utilisé par le webchat (bulle bas-droite) et par l'agent WhatsApp.

### 2.5 Comment fonctionne l'agent WhatsApp

Quand un client envoie un message WhatsApp au numéro :

1. Twilio reçoit le message et envoie un POST à `/webhooks/whatsapp`
2. `WhatsAppWebhookController` valide la signature Twilio (sécurité)
3. `ChatbotService` construit le contexte (croisières, offres, flotte, blog...) depuis la base
4. Appel à Claude (si `ANTHROPIC_API_KEY` renseignée) ou GPT-4o en fallback (si `OPENAI_API_KEY` renseignée)
5. La réponse est renvoyée en TwiML au visiteur

> **Note :** La clé OpenAI est déjà configurée → le chatbot est fonctionnel dès que le webhook Twilio est actif.

---

## 2 bis · Boutons interactifs du chatbot WhatsApp

Le chatbot peut afficher des **boutons à toucher** sous ses réponses, au lieu d'obliger le visiteur à tout écrire. Le code est en place ; il reste à créer les modèles dans Twilio et à coller leurs identifiants.

Tant qu'un modèle n'est pas renseigné, le bot répond en texte simple. Aucun risque à déployer avant.

### 2bis.1 · Créer les modèles (voie rapide)

Une commande les crée tous les trois et les soumet à l'approbation, en lisant les clés Twilio depuis le `.env`. Sur le serveur :

```bash
php artisan whatsapp:modeles --soumettre
```

Elle affiche les `ContentSid` obtenus et le bloc `.env` prêt à coller. Relancer la commande ne crée pas de doublons : les modèles déjà présents sont reconnus par leur nom et simplement rappelés.

Les définitions (libellés des boutons, exemples) vivent dans `app/Console/Commands/CreerModelesWhatsApp.php` : c'est là qu'on modifie un menu, pas dans la console web.

### 2bis.1 bis · Créer les modèles à la main

Si l'on préfère passer par l'interface, dans **[console.twilio.com](https://console.twilio.com)**, en étant bien sur le sous-compte **Sunset Tour** :

**Messaging → Content Template Builder → Create new**

Créer les trois modèles suivants, tous de type **Quick Reply**, en **français**. Le corps est une phrase fixe, **sans aucune variable** :

| Nom du modèle | Corps | Boutons (libellés exacts) |
|---|---|---|
| `sunset_menu_accueil` | `Que souhaitez-vous découvrir ?` | `Nos formules` · `Privatiser` · `Réserver` |
| `sunset_menu_formules` | `Quelle formule vous intéresse ?` | `Pass VIP` · `Pass Standard` · `Pass Enfant` |
| `sunset_menu_reserver` | `Comment souhaitez-vous poursuivre ?` | `Réserver en ligne` · `Parler à un conseiller` |

> ⚠️ **Ne pas mettre de variable dans ces modèles.** Meta rejette un corps réduit à un paramètre (*« The message body can't only have parameters »*) **et** un corps qui commence ou finit par un paramètre (*« Variables can't be at the start or end of the template »*). Les deux tentatives ont été refusées avant d'arriver à cette version. La réponse du bot part donc dans un message texte séparé, juste avant le menu. Autres limites : dix emojis maximum, jamais plus de deux sauts de ligne consécutifs.

Soumettre chacun à l'approbation WhatsApp (bouton **Submit for WhatsApp Approval**). L'approbation prend de quelques minutes à quelques heures.

### 2bis.2 · Récupérer les identifiants

Une fois approuvé, chaque modèle affiche un **ContentSid** commençant par `HX`. Les copier dans le `.env` :

```env
WHATSAPP_MENU_ACCUEIL=HXxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
WHATSAPP_MENU_FORMULES=HXxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
WHATSAPP_MENU_RESERVER=HXxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxxx
```

puis `php artisan config:cache`.

### 2bis.3 · Comment ça marche

Le chatbot décide lui-même quand un menu est pertinent et termine sa réponse par un marqueur invisible (`[[MENU:accueil]]`). Le serveur le retire du texte, puis envoie la réponse comme modèle à boutons via l'API REST de Twilio, le TwiML ne sachant transmettre que du texte.

Quand le visiteur touche un bouton, WhatsApp renvoie son libellé comme un message normal : le bot y répond sans traitement particulier.

> **Limites WhatsApp à connaître :** trois boutons maximum par message, et le texte d'un message à boutons ne peut contenir **ni saut de ligne, ni tabulation, ni plus de quatre espaces consécutifs**. Le code aplatit automatiquement les espaces avant l'envoi, et le prompt demande au bot d'écrire en un seul paragraphe quand il pose un menu.

---

## 3. IA — Clés API

### Anthropic (Claude)

1. Aller sur **[console.anthropic.com](https://console.anthropic.com)**
2. API Keys → Create Key
3. Renseigner dans `.env` :
   ```env
   ANTHROPIC_API_KEY=sk-ant-...
   ```

### OpenAI (fallback GPT-4o)

La clé actuelle a été partagée en clair dans le chat → **la révoquer et en générer une nouvelle** avant la mise en ligne.

1. Aller sur **[platform.openai.com/api-keys](https://platform.openai.com/api-keys)**
2. Révoquer l'ancienne clé, créer une nouvelle
3. Renseigner dans `.env` :
   ```env
   OPENAI_API_KEY=sk-proj-...
   ```

---

## 4. Récapitulatif des variables `.env` à renseigner

```env
# Application
APP_URL=https://sunset-tour.com
APP_ENV=production
APP_DEBUG=false

# WhatsApp / Twilio
WHATSAPP_NUMBER=22507111126
TWILIO_ACCOUNT_SID=ACxxxxxxxxxxxx
TWILIO_AUTH_TOKEN=xxxxxxxxxxxxxxxx

# IA (chatbot)
ANTHROPIC_API_KEY=sk-ant-...          # optionnel, Claude
OPENAI_API_KEY=sk-proj-...            # fallback GPT-4o

# Paiement Ray Plus Money
PAYMENT_GATEWAY_BASE_URL=https://app.rayplusmoney.com
PAYMENT_GATEWAY_API_KEY=<api key>
PAYMENT_GATEWAY_API_TOKEN=<api token>

# Admin (changer avant mise en ligne)
# Accès : /admin — identifiants dans DatabaseSeeder.php (admin@sunset-tour.com / SunsetAdmin2026!)
# Changer via : php artisan tinker → User::first()->update(['password' => bcrypt('nouveau_mdp')])
```

---

## 5. Compte admin — sécurisation avant mise en ligne

Le mot de passe admin par défaut `SunsetAdmin2026!` est un placeholder.

Changer via :
```bash
php artisan tinker
User::first()->update(['password' => bcrypt('NouveauMotDePasseSecure!')]);
```

Ou directement en base via phpMyAdmin / TablePlus.

---

## 6. Checklist mise en ligne

- [ ] Clés Ray Plus Money renseignées dans `.env`
- [ ] URL webhook payment configurée dans le dashboard Ray Plus Money
- [ ] Numéro `+22507111126` ajouté au Business Portfolio Twilio et vérifié
- [ ] URL webhook WhatsApp configurée dans la console Twilio
- [ ] Clés Twilio (`ACCOUNT_SID` + `AUTH_TOKEN`) renseignées dans `.env`
- [ ] Clé OpenAI régénérée (l'ancienne a été partagée en clair)
- [ ] `APP_URL=https://sunset-tour.com` dans `.env`
- [ ] `APP_DEBUG=false` dans `.env`
- [ ] Mot de passe admin changé
- [ ] `php artisan config:cache && php artisan route:cache` après changement des `.env`
- [ ] Test d'un paiement end-to-end en sandbox (si disponible) ou avec 100 XOF en prod
