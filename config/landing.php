<?php

/*
 * The public site. English has no URL prefix, the other languages live under /fr, /es and /pt.
 * The copy is in lang/{locale}/landing.php. Every page listed here is routed, and enters the
 * sitemap, llms.txt and robots.txt, once per language.
 */
return [
    'locales' => [
        'en' => ['label' => 'English', 'og' => 'en_US', 'image' => 'og-image.png'],
        'fr' => ['label' => 'Français', 'og' => 'fr_FR', 'image' => 'og-image-fr.png'],
        'es' => ['label' => 'Español', 'og' => 'es_ES', 'image' => 'og-image-es.png'],
        'pt' => ['label' => 'Português', 'og' => 'pt_PT', 'image' => 'og-image-pt.png'],
    ],

    'pages' => [
        'cv-from-job-ad' => ['priority' => '0.9', 'numbered' => true],
        'how-it-works' => ['priority' => '0.8', 'numbered' => true],
        'features' => ['priority' => '0.8', 'numbered' => false],
        'faq' => ['priority' => '0.7', 'numbered' => false],
        'connect-claude' => ['priority' => '0.6', 'numbered' => false],
        'privacy' => ['priority' => '0.3', 'numbered' => false],
    ],
];
