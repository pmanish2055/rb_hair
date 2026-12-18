<?php

/*
|--------------------------------------------------------------------------
| Dynamic Banner Placements
|--------------------------------------------------------------------------
|
| Single source of truth for where banners can appear. The admin form
| reads this registry to offer Page -> Position (Top/Middle/Bottom) ->
| Section choices, and the frontend banner component renders banners
| for the page/section slot it is placed in. Adding a new slot on a
| page only requires an @include with the matching page + anchor.
|
*/

return [
    'pages' => [
        'home' => [
            'label' => 'Home Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (above hero)', 'zone' => 'top'],
                'after_hero' => ['label' => 'After Hero Slider', 'zone' => 'top'],
                'after_welcome' => ['label' => 'After Welcome Section', 'zone' => 'middle'],
                'after_services' => ['label' => 'After Services Section', 'zone' => 'middle'],
                'after_products' => ['label' => 'After Products Section', 'zone' => 'middle'],
                'before_gallery' => ['label' => 'Before Gallery Section', 'zone' => 'middle'],
                'after_testimonials' => ['label' => 'After Testimonials', 'zone' => 'bottom'],
                'before_cta' => ['label' => 'Before Appointment CTA', 'zone' => 'bottom'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'products' => [
            'label' => 'Products Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_grid' => ['label' => 'After Product Grid', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'product' => [
            'label' => 'Product Description Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_details' => ['label' => 'After Product Details (before related products)', 'zone' => 'middle'],
                'after_related' => ['label' => 'After Related Products (before consultation banner)', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'product_categories' => [
            'label' => 'Product Category Pages',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_grid' => ['label' => 'After Product Grid', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'services' => [
            'label' => 'Services Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_hair' => ['label' => 'After Hair Services', 'zone' => 'middle'],
                'after_beauty' => ['label' => 'After Beauty & Skin Services', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'service_categories' => [
            'label' => 'Service Category Pages',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_listings' => ['label' => 'After Services List', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'gallery' => [
            'label' => 'Gallery Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_grid' => ['label' => 'After Gallery Photos (before videos)', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page (after gallery)', 'zone' => 'bottom'],
            ],
        ],
        'about' => [
            'label' => 'About Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_story' => ['label' => 'After Our Story', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'careers' => [
            'label' => 'Careers Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_intro' => ['label' => 'Between Introduction and Open Positions', 'zone' => 'middle'],
                'after_listings' => ['label' => 'After Open Roles (before application form)', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'contact' => [
            'label' => 'Contact Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'after_content' => ['label' => 'Middle of Page (after form and contact details)', 'zone' => 'middle'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'team' => [
            'label' => 'Team Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'blog' => [
            'label' => 'Blog Pages',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'career_single' => [
            'label' => 'Career Detail Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'appointment' => [
            'label' => 'Appointment Page',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'page' => [
            'label' => 'Generic Content Pages',
            'anchors' => [
                'page_top' => ['label' => 'Top of Page (below header)', 'zone' => 'top'],
                'page_bottom' => ['label' => 'Bottom of Page', 'zone' => 'bottom'],
            ],
        ],
        'all' => [
            'label' => 'All Pages',
            'anchors' => [
                'page_top' => ['label' => 'Top of Every Page', 'zone' => 'top'],
                'page_bottom' => ['label' => 'Bottom of Every Page', 'zone' => 'bottom'],
            ],
        ],
    ],

    // Legacy fixed placements -> new page/anchor mapping (backfill + BC).
    'legacy' => [
        'home_after_services' => ['page' => 'home', 'anchor' => 'after_services'],
        'home_before_cta' => ['page' => 'home', 'anchor' => 'before_cta'],
        'services_page' => ['page' => 'services', 'anchor' => 'page_top'],
        'products_page' => ['page' => 'products', 'anchor' => 'page_top'],
        'albums_page' => ['page' => 'gallery', 'anchor' => 'page_top'],
        'contact_page' => ['page' => 'contact', 'anchor' => 'page_top'],
    ],
];
