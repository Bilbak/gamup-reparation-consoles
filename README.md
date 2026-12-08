# Gamup : site de réparation de consoles et de smartphones

Le site vitrine d'un atelier parisien qui répare et modifie des consoles (PS5, manettes…) et des iPhone. Il comprend un catalogue de services filtrable, une fiche détaillée par prestation et un formulaire de contact qui envoie un email.

![HTML5](https://img.shields.io/badge/HTML5-E34F26?logo=html5&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-7952B3?logo=bootstrap&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?logo=javascript&logoColor=black)

## Fonctionnalités

- **Page d'accueil** : services, présentation, avis clients, contact
- **Catalogue** (`services.html`) : cartes de services avec filtres côté client
- **Fiche service** (`details_services.php`) : page générée dynamiquement avec prix, durée, points forts et description longue, toutes les sorties étant échappées (`htmlspecialchars`)
- **Formulaire de contact** (`send_mail.php`) : envoi SMTP avec PHPMailer, validation de l'email, identifiants lus dans les variables d'environnement

## Lancer le projet

```bash
# Variables nécessaires à l'envoi d'email
export SMTP_USER="adresse@gmail.com"
export SMTP_PASS="mot-de-passe-application"   # https://myaccount.google.com/apppasswords
export CONTACT_TO="destinataire@exemple.fr"   # facultatif

php -S localhost:8000
# puis http://localhost:8000
```

## Équipe

- Bilal BAKRIM
- Youssouf-Ahmed MOGNE
