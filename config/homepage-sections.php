<?php

return [
    'hero' => [
        'label' => 'Hero',
        'description' => 'Top banner with your name, typing animation, profile photo, and CV button.',
        'anchor' => '#hero',
        'media' => [
            'profile' => ['label' => 'Profile photo', 'single' => true, 'accept' => 'image'],
            'cv' => ['label' => 'CV / Resume (PDF)', 'single' => true, 'accept' => 'pdf'],
        ],
        'related' => [
            ['label' => 'Profile text & social links', 'resource' => 'profiles'],
            ['label' => 'Typing phrases', 'resource' => 'hero-typing-phrases'],
            ['label' => 'Hero stats badges', 'resource' => 'hero-stats'],
        ],
    ],
    'about' => [
        'label' => 'About',
        'description' => 'Bio, highlights, experience badge, and about photo.',
        'anchor' => '#about',
        'media' => [
            'about' => ['label' => 'About photo', 'single' => true, 'accept' => 'image'],
        ],
        'related' => [
            ['label' => 'Profile bio & headings', 'resource' => 'profiles'],
            ['label' => 'Highlight bullets', 'resource' => 'profile-highlights'],
            ['label' => 'Counter stats', 'resource' => 'statistics'],
        ],
    ],
    'services' => [
        'label' => 'Services',
        'description' => 'Service cards with icons (no photos).',
        'anchor' => '#services',
        'media' => [],
        'related' => [
            ['label' => 'Service cards', 'resource' => 'services'],
        ],
    ],
    'skills' => [
        'label' => 'Skills',
        'description' => 'Skill bars and tech stack icons.',
        'anchor' => '#skills',
        'media' => [],
        'related' => [
            ['label' => 'Skills', 'resource' => 'skills'],
        ],
    ],
    'portfolio' => [
        'label' => 'Portfolio',
        'description' => 'Project grid — each project uses a card image.',
        'anchor' => '#portfolio',
        'media' => [],
        'content_images' => [
            'model' => \App\Models\Project::class,
            'media_collection' => 'card',
            'path_field' => 'card_image',
            'resource' => 'projects',
            'label' => 'Projects',
        ],
    ],
    'testimonials' => [
        'label' => 'Testimonials',
        'description' => 'Client quotes with avatar photos.',
        'anchor' => '#testimonials',
        'media' => [],
        'content_images' => [
            'model' => \App\Models\Testimonial::class,
            'media_collection' => 'avatar',
            'path_field' => 'author_image',
            'resource' => 'testimonials',
            'label' => 'Testimonials',
        ],
    ],
    'experience' => [
        'label' => 'Experience',
        'description' => 'Timeline items (text only).',
        'anchor' => '#experience',
        'media' => [],
        'related' => [
            ['label' => 'Timeline items', 'resource' => 'experience-items'],
        ],
    ],
    'pricing' => [
        'label' => 'Pricing',
        'description' => 'Pricing plans (no photos).',
        'anchor' => '#pricing',
        'media' => [],
        'related' => [
            ['label' => 'Pricing plans', 'resource' => 'pricing-plans'],
        ],
    ],
    'blog' => [
        'label' => 'Blog',
        'description' => 'Latest posts — each post uses a featured image.',
        'anchor' => '#blog',
        'media' => [],
        'content_images' => [
            'model' => \App\Models\Post::class,
            'media_collection' => 'featured',
            'path_field' => 'featured_image',
            'resource' => 'posts',
            'label' => 'Blog posts',
        ],
    ],
    'contact' => [
        'label' => 'Contact',
        'description' => 'Contact form and map embed.',
        'anchor' => '#contact',
        'media' => [],
        'related' => [
            ['label' => 'Profile contact details', 'resource' => 'profiles'],
        ],
    ],
    'cta' => [
        'label' => 'Call to action',
        'description' => 'Bottom CTA banner with button text.',
        'anchor' => '#cta',
        'media' => [],
        'settings' => ['button_label'],
    ],
];
