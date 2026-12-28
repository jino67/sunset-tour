<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'whatsapp' => [
        // Numéro unique utilisé à la fois par la bulle webchat (liens wa.me) et par Twilio
        // (expéditeur des messages sortants) — une seule source de vérité, sans le préfixe "whatsapp:+".
        'number' => env('WHATSAPP_NUMBER', '225758783093'),

        // ContentSid des modèles à boutons créés dans le Content Template Builder de
        // Twilio (type « quick reply »), corps = {{1}}. La clé est le nom que le
        // chatbot peut demander via un marqueur [[MENU:clé]]. array_filter retire les
        // entrées non configurées : un menu absent dégrade simplement en texte.
        'menus' => array_filter([
            'accueil' => env('WHATSAPP_MENU_ACCUEIL'),
            'formules' => env('WHATSAPP_MENU_FORMULES'),
            'reserver' => env('WHATSAPP_MENU_RESERVER'),
        ]),

        // Modèles de messages envoyés à l'initiative de Sunset Tour (hors
        // conversation ouverte), créés par `php artisan whatsapp:modeles`.
        'modeles' => [
            'code_paiement' => env('WHATSAPP_MODELE_CODE_PAIEMENT'),
        ],
    ],

    'twilio' => [
        'sid' => env('TWILIO_ACCOUNT_SID'),
        'token' => env('TWILIO_AUTH_TOKEN'),
    ],

    'anthropic' => [
        'key' => env('ANTHROPIC_API_KEY'),
    ],

    'openai' => [
        // Utilisé uniquement en secours si l'appel à Claude échoue (quota, panne, clé absente).
        'key' => env('OPENAI_API_KEY'),
    ],

    'payment' => [
        'base_url' => env('PAYMENT_GATEWAY_BASE_URL'),
        'api_key' => env('PAYMENT_GATEWAY_API_KEY'),
        'api_token' => env('PAYMENT_GATEWAY_API_TOKEN'),

        /*
         * Identifiants de reseau Mobile Money exiges par le mode de paiement
         * direct (champ `network` de la facture).
         *
         * La documentation publique de Ray Plus Money ne publie pas la table
         * complete : son exemple ne montre que `network: 16` pour Orange
         * Money. Ces valeurs sont donc surchargeables depuis le `.env`, pour
         * qu'une correction de la passerelle ne demande pas un redeploiement.
         *
         * L'ordre de ce tableau est l'ordre d'affichage dans le formulaire.
         */
        'networks' => [
            'orange' => [
                'libelle' => 'Orange Money',
                'id' => env('PAYMENT_NETWORK_ORANGE', 16),
            ],
            'mtn' => [
                'libelle' => 'MTN MoMo',
                'id' => env('PAYMENT_NETWORK_MTN', 13),
            ],
            'wave' => [
                'libelle' => 'Wave',
                'id' => env('PAYMENT_NETWORK_WAVE', 39),
            ],
            'moov' => [
                'libelle' => 'Moov Money',
                'id' => env('PAYMENT_NETWORK_MOOV', 14),
            ],
        ],
    ],

];
