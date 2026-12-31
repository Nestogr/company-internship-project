<?php

return [

    'contact_email' => env('SITE_CONTACT_EMAIL', 'hello@example.com'),
    'careers_email' => env('MAIL_CAREERS_ADDRESS', 'careers@example.com'),

    'home_service_order' => [
        'social-media',
        'graphic-design',
        'consulting',
        'sports-technology',
        'software-development',
        'audiovisual-production',
    ],

    'products' => [
        ['key' => 'tempo', 'name' => 'Lorem', 'title' => 'Lorem ipsum dolor sit amet consectetur adipiscing elit', 'service' => 'software-development'],
        ['key' => 'referee', 'name' => 'Ipsum', 'title' => 'Sed do eiusmod tempor incididunt ut labore', 'service' => 'sports-technology'],
        ['key' => 'ledger', 'name' => 'Dolor', 'title' => 'Ut enim ad minim veniam quis nostrud', 'service' => 'consulting'],
        ['key' => 'atelier', 'name' => 'Amet', 'title' => 'Duis aute irure dolor in reprehenderit', 'service' => 'graphic-design'],
        ['key' => 'studio', 'name' => 'Magna', 'title' => 'Excepteur sint occaecat cupidatat non proident', 'service' => 'audiovisual-production'],
        ['key' => 'social', 'name' => 'Aliqua', 'title' => 'Nemo enim ipsam voluptatem quia voluptas', 'service' => 'social-media'],
    ],

    'team' => [
        ['slug' => 'member-1', 'name' => 'Lorem Ipsum', 'role' => 'Lorem ipsum dolor'],
        ['slug' => 'member-2', 'name' => 'Dolor Sit', 'role' => 'Sit amet consectetur'],
        ['slug' => 'member-3', 'name' => 'Amet Consectetur', 'role' => 'Adipiscing elit sed'],
        ['slug' => 'member-4', 'name' => 'Adipiscing Elit', 'role' => 'Eiusmod tempor'],
        ['slug' => 'member-5', 'name' => 'Sed Eiusmod', 'role' => 'Incididunt ut labore'],
        ['slug' => 'member-6', 'name' => 'Tempor Incididunt', 'role' => 'Dolore magna aliqua'],
        ['slug' => 'member-7', 'name' => 'Labore Magna', 'role' => 'Ut enim ad minim'],
    ],

    'vacancies' => [
        ['title' => 'Desarrollo web', 'description' => 'Si te gusta programar y quieres participar en proyectos tanto en el backend como en el frontend, envíanos tu currículum.', 'service' => 'software-development'],
        ['title' => 'Diseño de interfaces', 'description' => 'Si disfrutas convirtiendo ideas en interfaces claras y fáciles de usar, queremos ver tu portfolio.', 'service' => 'graphic-design'],
        ['title' => 'Gestión de comunidades', 'description' => 'Si sabes conversar con el público y planificar contenidos para redes sociales, cuéntanos tu experiencia.', 'service' => 'social-media'],
        ['title' => 'Edición de vídeo', 'description' => 'Si montas, animas y cuidas el ritmo de cada pieza, envíanos una muestra de tu trabajo.', 'service' => 'audiovisual-production'],
    ],

];
