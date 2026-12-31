<?php

return [

    'services' => [
        [
            'slug' => 'software-development',
            'name' => 'catalog.software-development.name',
            'tagline' => 'catalog.software-development.tagline',
            'summary' => 'catalog.software-development.summary',
            'highlights' => ['highlights.websites', 'catalog.e-commerce.name', 'highlights.mobile_app', 'highlights.web_app'],
            'items' => [
                ['key' => 'websites', 'name' => 'catalog.websites.name', 'tagline' => 'catalog.websites.tagline', 'description' => 'catalog.websites.description'],
                ['key' => 'e-commerce', 'name' => 'catalog.e-commerce.name', 'tagline' => 'catalog.e-commerce.tagline', 'description' => 'catalog.e-commerce.description'],
                ['key' => 'mobile-apps', 'name' => 'catalog.mobile-apps.name', 'tagline' => 'catalog.mobile-apps.tagline', 'description' => 'catalog.mobile-apps.description'],
                ['key' => 'web-apps', 'name' => 'catalog.web-apps.name', 'tagline' => 'catalog.web-apps.tagline', 'description' => 'catalog.web-apps.description'],
            ],
        ],
        [
            'slug' => 'graphic-design',
            'name' => 'catalog.graphic-design.name',
            'tagline' => 'catalog.graphic-design.tagline',
            'summary' => 'catalog.graphic-design.summary',
            'highlights' => ['catalog.branding.name', 'catalog.web-design.name', 'highlights.editorial', 'catalog.posters.name'],
            'items' => [
                ['key' => 'posters', 'name' => 'catalog.posters.name', 'tagline' => 'catalog.posters.tagline', 'description' => 'catalog.posters.description'],
                ['key' => 'web-design', 'name' => 'catalog.web-design.name', 'tagline' => 'catalog.web-design.tagline', 'description' => 'catalog.web-design.description'],
                ['key' => 'editorial', 'name' => 'catalog.editorial.name', 'tagline' => 'catalog.editorial.tagline', 'description' => 'catalog.editorial.description'],
                ['key' => 'branding', 'name' => 'catalog.branding.name', 'tagline' => 'catalog.branding.tagline', 'description' => 'catalog.branding.description'],
            ],
        ],
        [
            'slug' => 'sports-technology',
            'name' => 'catalog.sports-technology.name',
            'tagline' => 'catalog.sports-technology.tagline',
            'summary' => 'catalog.sports-technology.summary',
            'highlights' => ['catalog.event-organisation.name', 'catalog.event-support.name'],
            'items' => [
                ['key' => 'event-organisation', 'name' => 'catalog.event-organisation.name', 'tagline' => 'catalog.event-organisation.tagline', 'description' => 'catalog.event-organisation.description'],
                ['key' => 'event-support', 'name' => 'catalog.event-support.name', 'tagline' => 'catalog.event-support.tagline', 'description' => 'catalog.event-support.description'],
            ],
        ],
        [
            'slug' => 'audiovisual-production',
            'name' => 'catalog.audiovisual-production.name',
            'tagline' => 'catalog.audiovisual-production.tagline',
            'summary' => 'catalog.audiovisual-production.summary',
            'highlights' => ['catalog.virtual-reality.name', 'highlights.video_3d', 'catalog.traditional-animation.name', 'highlights.digital_editing'],
            'items' => [
                ['key' => 'traditional-animation', 'name' => 'catalog.traditional-animation.name', 'tagline' => 'catalog.traditional-animation.tagline', 'description' => 'catalog.traditional-animation.description'],
                ['key' => '3d-animation', 'name' => 'catalog.3d-animation.name', 'tagline' => 'catalog.3d-animation.tagline', 'description' => 'catalog.3d-animation.description'],
                ['key' => 'digital-editing', 'name' => 'catalog.digital-editing.name', 'tagline' => 'catalog.digital-editing.tagline', 'description' => 'catalog.digital-editing.description'],
                ['key' => 'virtual-reality', 'name' => 'catalog.virtual-reality.name', 'tagline' => 'catalog.virtual-reality.tagline', 'description' => 'catalog.virtual-reality.description'],
            ],
        ],
        [
            'slug' => 'social-media',
            'name' => 'catalog.social-media.name',
            'tagline' => 'catalog.social-media.tagline',
            'summary' => 'catalog.social-media.summary',
            'highlights' => ['catalog.marketing-plan.name', 'catalog.social-management.name'],
            'items' => [
                ['key' => 'marketing-plan', 'name' => 'catalog.marketing-plan.name', 'tagline' => 'catalog.marketing-plan.tagline', 'description' => 'catalog.marketing-plan.description'],
                ['key' => 'social-management', 'name' => 'catalog.social-management.name', 'tagline' => 'catalog.social-management.tagline', 'description' => 'catalog.social-management.description'],
            ],
        ],
        [
            'slug' => 'consulting',
            'name' => 'catalog.consulting.name',
            'tagline' => 'catalog.consulting.tagline',
            'summary' => 'catalog.consulting.summary',
            'highlights' => ['catalog.training.name', 'highlights.advisory', 'catalog.grant-management.name'],
            'items' => [
                ['key' => 'training', 'name' => 'catalog.training.name', 'tagline' => 'catalog.training.tagline', 'description' => 'catalog.training.description'],
                ['key' => 'advisory', 'name' => 'catalog.advisory.name', 'tagline' => 'catalog.advisory.tagline', 'description' => 'catalog.advisory.description'],
                ['key' => 'grant-management', 'name' => 'catalog.grant-management.name', 'tagline' => 'catalog.grant-management.tagline', 'description' => 'catalog.grant-management.description'],
            ],
        ],
    ],

];
