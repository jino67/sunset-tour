# Audit de sécurité · Intégration Ray Plus Money

**Marchand :** GOOD FOR YOU SARL (Sunset Tour) · Riviera Triangle, Cocody, Abidjan
**Application :** sunset-tour.com · Laravel 11 / PHP 8.3 · hébergement mutualisé LiteSpeed
**Intégration :** Payin mode Redirect (`/pay/v01/redirect/checkout-invoice/create` et `/confirm`)
**Date de l'audit :** 28 septembre 2026
**Statut :** intégration terminée et déployée, en attente des clés API pour la recette

---

## 1. Objet et périmètre

Ce document restitue la revue de sécurité menée en interne sur notre intégration de la
passerelle Ray Plus Money avant mise en service. Il poursuit deux objectifs :

1. **Attester de notre posture côté marchand.** Nous documentons les contrôles mis en
   place afin que vos équipes puissent valider que l'intégration respecte les attentes
   d'un acquéreur en matière de traitement des notifications de paiement.
2. **Formuler nos points ouverts côté passerelle.** Plusieurs garanties de sécurité ne
   peuvent pas être implémentées unilatéralement par le marchand : elles dépendent de
   ce que votre API expose. La section 4 liste ces points sous forme de questions
   techniques précises.

**Hors périmètre :** la sécurité de votre infrastructure, le traitement des données
porteur côté Ray Plus Money, la conformité PCI-DSS de votre plateforme. Nous ne
manipulons ni ne stockons aucune donnée de paiement : la saisie a lieu intégralement
sur votre page de checkout.

**Méthodologie :** revue de code manuelle de la totalité du chemin de paiement,
modélisation des menaces sur le flux de notification (forgerie, rejeu, substitution,
course), et vérification du déploiement en production par sondage des points d'entrée.

---

## 2. Synthèse

| # | Constat | Gravité | Origine | Statut |
|---|---------|---------|---------|--------|
| A1 | Substitution de jeton dans le traitement du webhook (rejeu d'un paiement tiers) | **Critique** | Marchand | Corrigé |
| A2 | Montant encaissé non contrôlé lors de la confirmation | **Élevée** | Marchand | Corrigé (sous réserve de B2) |
| A3 | Course entre webhook et retour visiteur (double décompte des places) | **Élevée** | Marchand | Corrigé |
| A4 | Endpoint de notification sans limitation de débit | Moyenne | Marchand | Corrigé |
| A5 | Page de retour exploitable comme oracle de statut | Moyenne | Marchand | Atténué |
| A6 | Journalisation du payload complet (données personnelles) | Faible | Marchand | Corrigé |
| B1 | Absence de signature ou d'authentification des webhooks | **Élevée** | Passerelle | **Ouvert** |
| B2 | Montant encaissé absent de la réponse de confirmation (à confirmer) | **Élevée** | Passerelle | **Ouvert** |
| B3 | Politique de réessai des notifications non documentée | Moyenne | Passerelle | **Ouvert** |
| B4 | Durée de vie et rejouabilité de l'`invoiceToken` non documentées | Moyenne | Passerelle | **Ouvert** |
| B5 | Nommage des champs incohérent entre documentation et collection Postman | Faible | Passerelle | **Ouvert** |
| B6 | Absence d'environnement sandbox mis à disposition | Moyenne | Passerelle | **Ouvert** |

Aucun constat ouvert côté marchand. Les six points B relèvent de votre plateforme et
conditionnent le niveau de garantie que nous pouvons atteindre.

---

## 3. Contrôles implémentés côté marchand

### 3.1 Le montant n'est jamais fourni par le client

Le montant à encaisser est calculé exclusivement côté serveur, à partir du prix du
pass stocké en base de données multiplié par le nombre de participants. Aucun champ de
prix n'est accepté depuis le navigateur. Une manipulation du formulaire ne peut donc
pas produire une facture d'un montant arbitraire.

### 3.2 Le payload du webhook n'est jamais une source de vérité

À réception d'une notification annonçant `status: completed`, nous ne modifions rien en
base sur la seule foi du message reçu. Nous rappelons systématiquement votre API de
confirmation, côté serveur, avec nos propres identifiants, et c'est cette réponse qui
fait foi. Une notification forgée par un tiers ne produit donc aucun effet.

### 3.3 Le jeton de vérification est toujours le nôtre (constat A1)

**C'est le constat le plus important de cet audit.** Notre première implémentation
utilisait le jeton présent dans le payload du webhook pour effectuer la vérification
croisée, avec repli sur le jeton stocké. Ce comportement était vulnérable :

> Un attaquant réalisant un paiement authentique de faible montant obtient un
> `invoiceToken` légitime au statut `completed`. Il lui suffisait ensuite d'émettre une
> notification désignant la référence d'une **autre** réservation tout en joignant
> **son propre** jeton. Notre vérification croisée interrogeait alors votre API, qui
> répondait fidèlement `completed` (le paiement existe bel et bien), et la réservation
> de la victime basculait en « payée » sans contrepartie financière.

La vérification croisée vérifiait qu'*un* paiement avait eu lieu, pas que *ce*
paiement correspondait à *cette* réservation.

Correction appliquée : le jeton soumis à vérification est désormais **exclusivement**
celui que nous avons enregistré au moment de la création de la facture. Si le payload
transporte un jeton, il doit correspondre à celui que nous détenons (comparaison en
temps constant) ; toute divergence provoque un rejet et une alerte.

Nous signalons ce point parce qu'il constitue un piège d'implémentation non évident :
la vérification croisée, pourtant recommandée, procure un faux sentiment de sécurité si
le jeton vérifié provient de la donnée non fiable. Il nous semblerait utile que votre
documentation d'intégration l'explicite auprès des autres marchands.

### 3.4 Contrôle du montant encaissé (constat A2)

Le statut `completed` seul n'atteste pas que la somme attendue a été versée. Nous
comparons désormais le montant encaissé retourné par l'API de confirmation au montant
attendu, et refusons la validation en cas d'insuffisance. Ce contrôle dépend de la
disponibilité du montant dans votre réponse (voir B2) : en son absence, nous acceptons
la transaction mais journalisons une alerte explicite, l'impossibilité de contrôler
étant elle-même un événement à tracer.

### 3.5 Idempotence et absence de course (constat A3)

Votre notification asynchrone et le retour du visiteur dans son navigateur surviennent
fréquemment dans la même fenêtre de quelques centaines de millisecondes. Les deux
chemins convergeant vers la même routine de validation, un simple test « déjà payée ? »
ne suffit pas : les deux exécutions peuvent le franchir avant que l'une n'écrive.

La validation s'effectue désormais dans une transaction avec verrou pessimiste sur la
ligne de réservation. Le décompte des places sur la croisière ne peut donc pas être
appliqué deux fois, quel que soit l'ordre ou la simultanéité des deux canaux. Des
notifications répétées pour une même facture sont absorbées sans effet de bord.

### 3.6 Surface d'exposition

- Les endpoints de notification sont exemptés de protection CSRF de façon **nominative**
  (deux chemins explicitement listés), et non par désactivation globale.
- L'endpoint de notification est limité en débit. Chaque appel déclenchant une requête
  sortante vers votre API de confirmation, une absence de limite en ferait un levier
  d'amplification exploitable par un tiers.
- La page de retour de paiement est également limitée en débit : elle accepte un jeton
  en paramètre et constituait sinon un oracle permettant de sonder le statut de jetons
  arbitraires (constat A5). L'atténuation est partielle ; une authentification de ce
  retour supposerait un secret partagé que votre API n'expose pas aujourd'hui.
- Le formulaire de réservation est limité à 10 soumissions par minute et par adresse IP.
- L'ensemble du site est servi exclusivement en HTTPS.

### 3.7 Gestion des secrets et des traces

Les clés API sont stockées dans la configuration d'environnement du serveur, hors du
dépôt de code (fichier exclu du versionnement) et ne sont jamais transmises au
navigateur. Aucune clé n'apparaît dans le code source ni dans les journaux.

Hors mode diagnostic, les journaux ne conservent du payload que le statut de la
transaction : le message brut peut porter des données à caractère personnel
(identité, coordonnées téléphoniques) dont la conservation en clair dans des fichiers
de log n'est pas justifiée par le besoin d'exploitation (constat A6). Les jetons ne
sont journalisés que tronqués.

### 3.8 Dégradation maîtrisée

Si la passerelle est injoignable ou si la création de facture échoue, la réservation
est malgré tout enregistrée et le parcours bascule silencieusement vers un relais
humain (prise de contact WhatsApp). Aucune erreur technique n'est exposée au visiteur
et aucune commande n'est perdue. Une indisponibilité de votre plateforme dégrade le
service sans l'interrompre.

---

## 4. Points ouverts côté passerelle

Les points suivants ne peuvent pas être traités par le marchand seul. Nous sollicitons
une position de vos équipes techniques sur chacun.

### B1 · Authentification des notifications (gravité élevée)

Votre plateforme ne semble fournir aucun mécanisme permettant d'authentifier l'origine
d'une notification : ni signature HMAC dans un en-tête, ni jeton partagé, ni mTLS, ni
plage d'adresses IP source documentée. Notre endpoint est donc, par construction,
ouvert à tout émetteur sur Internet.

Notre vérification croisée neutralise l'impact financier de ce défaut : une
notification forgée ne peut pas déclencher de validation indue. Elle ne le supprime pas
pour autant, un tiers pouvant toujours solliciter l'endpoint et, par ricochet, notre
consommation d'appels vers votre API.

**Questions :**
1. Fournissez-vous une signature des notifications (HMAC, en-tête dédié) ? Si oui,
   quel algorithme, quel secret et sur quelle représentation exacte du corps ?
2. À défaut, pouvez-vous communiquer la liste des adresses IP émettrices afin que nous
   la filtrions au niveau du serveur ?
3. Si aucun des deux n'est disponible aujourd'hui, est-ce inscrit à votre feuille de
   route ?

### B2 · Montant encaissé dans la réponse de confirmation (gravité élevée)

La documentation de `/pay/v01/redirect/checkout-invoice/confirm` décrit le champ
`status` mais nous n'avons pas identifié de champ restituant le montant réellement
encaissé. Sans cette information, le marchand ne peut pas détecter un encaissement
partiel ou divergent : il lui faut faire confiance au statut seul.

Notre code interroge défensivement plusieurs noms de champ possibles (`amount`,
`total_amount`, `montant`, `amount_paid`).

**Questions :**
1. La réponse de confirmation contient-elle le montant encaissé et la devise ? Sous
   quel nom exact ?
2. Le montant est-il **modifiable par l'utilisateur** sur votre page de checkout, ou
   est-il scellé par la facture créée côté serveur ?
3. Un encaissement partiel est-il possible, et comment se traduit-il dans `status` ?

### B3 · Politique de réessai des notifications (gravité moyenne)

Nous répondons `200` lorsque la notification est traitée et `422` lorsqu'elle est
rejetée. Nous ignorons si ce code influe sur votre comportement.

**Questions :**
1. Réessayez-vous en cas de réponse non-2xx ? Selon quelle cadence et pendant combien
   de temps ?
2. Quel délai d'attente appliquez-vous à notre réponse ?
3. Une même facture peut-elle donner lieu à plusieurs notifications (transitions
   `pending` puis `completed`) ? Notre implémentation le suppose et le tolère.

### B4 · Cycle de vie de l'`invoiceToken` (gravité moyenne)

**Questions :**
1. Quelle est la durée de validité d'un `invoiceToken` ? Reste-t-il interrogeable après
   l'expiration de la facture ?
2. Le jeton peut-il être interrogé par un autre marchand que son émetteur, ou le
   contrôle d'appartenance est-il effectué à partir des clés API présentées ? Ce point
   est déterminant : si l'appartenance n'est pas vérifiée, la vérification croisée perd
   une partie de sa valeur pour l'ensemble de vos marchands.
3. Une facture peut-elle être réglée deux fois ?

### B5 · Cohérence de la spécification (gravité faible)

Nous relevons des divergences de nommage entre votre documentation PDF et votre
collection Postman :

| Documentation | Collection Postman |
|---|---|
| `return_url` | `returnurl` |
| `callback_url_method` | `callbackurl__method` |

Ne pouvant trancher, nous émettons **les deux variantes simultanément** dans le
payload de création. C'est une parade fonctionnelle, pas une solution.

**Question :** quelle graphie fait autorité ? Les deux sont-elles acceptées ?

### B6 · Environnement de recette (gravité moyenne)

Nous ne disposons pas d'environnement sandbox. Les scénarios de bout en bout (succès,
échec, annulation, expiration, notification différée, notification rejouée) ne peuvent
donc être éprouvés qu'en production, avec des transactions réelles de faible montant.

**Question :** pouvez-vous ouvrir un jeu de clés de test ? À défaut, confirmez-vous que
des transactions de 100 XOF en production sont un mode de recette acceptable de votre
point de vue, et quelle est la procédure de remboursement associée ?

---

## 5. Recommandations

**Pour Ray Plus Money**, par ordre de priorité décroissante :

1. **Signer les notifications** (HMAC-SHA256 sur le corps brut, secret propre au projet
   marchand, en-tête dédié). C'est le manque le plus structurant : il contraint chaque
   marchand à implémenter correctement une vérification croisée, et tous ne le feront pas.
2. **Restituer le montant et la devise** dans la réponse de confirmation, afin que le
   marchand puisse rapprocher l'encaissement de sa commande.
3. **Documenter explicitement le piège de substitution de jeton décrit en 3.3.** Une
   intégration qui applique votre recommandation de vérification croisée à la lettre,
   mais en vérifiant le jeton reçu plutôt que le jeton émis, reste vulnérable tout en
   se croyant protégée.
4. **Publier une plage d'IP émettrices** pour permettre un filtrage réseau.
5. **Aligner documentation et collection Postman** sur le nommage des champs.
6. **Ouvrir un environnement sandbox** aux marchands en phase d'intégration.

**Pour le marchand**, avant mise en service :

- Recette complète des six scénarios de paiement une fois les clés reçues.
- Rotation du mot de passe d'administration par défaut.
- Mise en place d'une alerte sur les rejets de vérification croisée : un rejet isolé
  traduit un incident réseau, une série traduit une tentative d'exploitation.
- Rapprochement périodique entre les transactions de votre tableau de bord et les
  réservations marquées payées en base.

---

## 6. Conclusion

L'intégration est fonctionnellement complète et déployée en production ; seules les
clés API manquent pour l'activer.

La revue a mis en évidence une vulnérabilité critique de notre propre implémentation
(substitution de jeton), corrigée, ainsi que deux constats de gravité élevée également
corrigés. Nous estimons la posture côté marchand satisfaisante au regard de ce que
l'API expose aujourd'hui.

Le niveau de garantie demeure néanmoins plafonné par les points ouverts de la section 4,
au premier rang desquels l'absence d'authentification des notifications (B1) et
l'impossibilité de contrôler le montant encaissé (B2). Nous restons à disposition de vos
équipes techniques sur chacun de ces points, et sommes disposés à partager les détails
d'implémentation de la vérification croisée si cela peut servir vos autres marchands.

---

**Contact technique**
KABORE Nebyinga Jures Orix Nickez · Développeur
kaborejures@gmail.com
Pour le compte de GOOD FOR YOU SARL · Sunset Tour
