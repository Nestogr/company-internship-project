<?php

return [

    'contact_email' => env('SITE_CONTACT_EMAIL', 'hello@example.com'),
    'careers_email' => env('MAIL_CAREERS_ADDRESS', 'careers@example.com'),

    // The emails go to the company, whatever language the visitor chose.
    'mail_locale' => 'es',

    'locales' => ['es', 'en'],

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
        ['title' => 'vacancies.web.title', 'description' => 'vacancies.web.description', 'service' => 'software-development'],
        ['title' => 'vacancies.interfaces.title', 'description' => 'vacancies.interfaces.description', 'service' => 'graphic-design'],
        ['title' => 'vacancies.community.title', 'description' => 'vacancies.community.description', 'service' => 'social-media'],
        ['title' => 'vacancies.video.title', 'description' => 'vacancies.video.description', 'service' => 'audiovisual-production'],
    ],

];
