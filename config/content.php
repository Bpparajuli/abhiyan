<?php

/*
|--------------------------------------------------------------------------
| Editable Website Content Schema (Single Source of Truth)
|--------------------------------------------------------------------------
|
| Organized by page and visual section so non-technical editors can update
| any part of the site in plain English. Footer, contact details, and social
| links live ONLY under "general" so every page updates together.
|
| Field types: text, textarea, richtext, image, url, boolean, number
|
*/

return [

    'groups' => [

        'general' => [
            'label' => 'Branding, Footer & Contact',
            'icon' => '⚙️',
            'description' => 'Site name, contact details, social links, and footer text. Updating these updates EVERY page on your website at once.',
            'sections' => [
                [
                    'id' => 'brand',
                    'title' => 'Brand Identity',
                    'description' => 'Your website name and tagline shown in the header, footer, and page titles.',
                    'fields' => [
                        ['key' => 'site.name', 'label' => 'Site Name', 'type' => 'text', 'default' => 'Abhiyan'],
                        ['key' => 'site.tagline', 'label' => 'Tagline', 'type' => 'text', 'default' => 'Explore. Connect. Grow.'],
                        ['key' => 'site.logo', 'label' => 'Site Logo (optional)', 'type' => 'image', 'default' => '', 'size_hint' => 'Recommended: transparent PNG or SVG, 240×60px'],
                    ],
                ],
                [
                    'id' => 'contact_info',
                    'title' => 'Contact Information',
                    'description' => 'Displayed in the footer and contact page.',
                    'fields' => [
                        ['key' => 'contact.email', 'label' => 'Primary Email', 'type' => 'text', 'default' => 'info@abhiyan.com'],
                        ['key' => 'contact.email2', 'label' => 'Secondary Email (optional)', 'type' => 'text', 'default' => 'support@abhiyan.com'],
                        ['key' => 'contact.phone', 'label' => 'Primary Phone', 'type' => 'text', 'default' => '+977 1 1234567'],
                        ['key' => 'contact.phone2', 'label' => 'Secondary Phone / WhatsApp', 'type' => 'text', 'default' => '+977 9841234567'],
                        ['key' => 'contact.address', 'label' => 'Office Address', 'type' => 'textarea', 'default' => 'Kathmandu, Nepal'],
                    ],
                ],
                [
                    'id' => 'footer',
                    'title' => 'Footer Text',
                    'description' => 'Single source of truth for both the homepage and inner-page footers.',
                    'fields' => [
                        ['key' => 'footer.about', 'label' => 'Footer About Text', 'type' => 'textarea', 'default' => 'Your trusted partner for unforgettable travel experiences in Nepal and beyond.'],
                        ['key' => 'footer.copyright', 'label' => 'Copyright Text', 'type' => 'text', 'default' => 'Abhiyan Travel Agency. All rights reserved.'],
                    ],
                ],
                [
                    'id' => 'social',
                    'title' => 'Social Media Links',
                    'description' => 'Leave blank or "#" to hide an icon.',
                    'fields' => [
                        ['key' => 'social.facebook', 'label' => 'Facebook URL', 'type' => 'url', 'default' => ''],
                        ['key' => 'social.instagram', 'label' => 'Instagram URL', 'type' => 'url', 'default' => ''],
                        ['key' => 'social.twitter', 'label' => 'Twitter / X URL', 'type' => 'url', 'default' => ''],
                        ['key' => 'social.linkedin', 'label' => 'LinkedIn URL', 'type' => 'url', 'default' => ''],
                    ],
                ],
            ],
        ],

        'home' => [
            'label' => 'Homepage',
            'icon' => '🏠',
            'description' => 'Edit every section of your homepage in the exact top-to-bottom order visitors see it. Click any section to focus it in the live preview.',
            'sections' => [
                [
                    'id' => 'hero',
                    'title' => '1. Top Banner (Hero)',
                    'description' => 'The full-screen banner, headline, background photo, and main top button visitors see first.',
                    'fields' => [
                        ['key' => 'home.hero.eyebrow', 'label' => 'Small Label Above Headline', 'type' => 'text', 'default' => 'Explore • Connect • Grow'],
                        ['key' => 'home.hero.title', 'label' => 'Hero Title', 'type' => 'text', 'default' => 'Explore Nepal', 'hint' => 'Main headline text (line 1).'],
                        ['key' => 'home.hero.title_accent', 'label' => 'Highlighted Title Line', 'type' => 'text', 'default' => 'Beyond Boundaries', 'hint' => 'Shown in italic accent color below the title.'],
                        ['key' => 'home.hero.description', 'label' => 'Short Intro Paragraph', 'type' => 'textarea', 'default' => 'Technology-powered travel experiences designed for explorers, adventurers, and global travelers.'],
                        ['key' => 'home.hero.image', 'label' => 'Hero Background Image', 'type' => 'image', 'default' => 'images/hero-everest.jpg', 'size_hint' => 'Best: wide landscape photo, 1920×1080px'],
                        ['key' => 'home.hero.button_text', 'label' => 'Top Navigation Button Text', 'type' => 'text', 'default' => 'Plan My Journey'],
                        ['key' => 'home.hero.button_link', 'label' => 'Top Navigation Button Link', 'type' => 'url', 'default' => '/travel-calculator', 'hint' => 'Choose a page or paste a custom URL (e.g. /travel-calculator or /packages).'],
                    ],
                ],
                [
                    'id' => 'stats',
                    'title' => '2. Key Numbers (Hero Counters)',
                    'description' => 'Animated counters displayed at the bottom-left of the hero banner.',
                    'fields' => [
                        ['key' => 'home.stats.travelers', 'label' => 'Travelers Count', 'type' => 'number', 'default' => '10000'],
                        ['key' => 'home.stats.travelers_label', 'label' => 'Travelers Label', 'type' => 'text', 'default' => 'Travelers'],
                        ['key' => 'home.stats.destinations', 'label' => 'Destinations Count', 'type' => 'number', 'default' => '120', 'hint' => 'If active destinations in your database exceed this, the higher number is shown.'],
                        ['key' => 'home.stats.destinations_label', 'label' => 'Destinations Label', 'type' => 'text', 'default' => 'Destinations'],
                    ],
                ],
                [
                    'id' => 'about',
                    'title' => '3. Travel Ecosystem Grid',
                    'description' => 'Dark bento grid showcasing your platform pillars.',
                    'enabled_key' => 'home.about.enabled',
                    'fields' => [
                        ['key' => 'home.about.enabled', 'label' => 'Show This Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.about.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'The Platform'],
                        ['key' => 'home.about.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'A Complete'],
                        ['key' => 'home.about.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Travel Ecosystem'],
                        ['key' => 'home.about.description', 'label' => 'Intro Text', 'type' => 'textarea', 'default' => 'Not just booking. A unified platform connecting every dot of your journey in Nepal and beyond.'],
                        ['key' => 'home.about.card1.title', 'label' => 'Main Feature Card Title', 'type' => 'text', 'default' => 'Plan Your Perfect Himalayan Journey in Seconds'],
                        ['key' => 'home.about.card1.description', 'label' => 'Main Feature Card Description', 'type' => 'textarea', 'default' => 'Tell us your style, let our AI craft the perfect itinerary, routes, and budgets instantly.'],
                        ['key' => 'home.about.card1.button_text', 'label' => 'Main Feature Button Text', 'type' => 'text', 'default' => 'Plan with AI'],
                        ['key' => 'home.about.card1.button_link', 'label' => 'Main Feature Button Link', 'type' => 'url', 'default' => '/travel-calculator'],
                        ['key' => 'home.about.card2.title', 'label' => 'Card 2 Title', 'type' => 'text', 'default' => 'Travel Cost Calculator'],
                        ['key' => 'home.about.card2.description', 'label' => 'Card 2 Description', 'type' => 'text', 'default' => 'Real-time budget estimation.'],
                        ['key' => 'home.about.card3.title', 'label' => 'Card 3 Title', 'type' => 'text', 'default' => 'Trekking Gear Rental'],
                        ['key' => 'home.about.card3.description', 'label' => 'Card 3 Description', 'type' => 'text', 'default' => 'Professional equipment delivered to your hotel.'],
                        ['key' => 'home.about.card4.title', 'label' => 'Card 4 Title', 'type' => 'text', 'default' => 'Premium Transport'],
                        ['key' => 'home.about.card4.description', 'label' => 'Card 4 Description', 'type' => 'text', 'default' => 'EVs, SUVs, Helicopters & Buses.'],
                        ['key' => 'home.about.card5.title', 'label' => 'Card 5 Title', 'type' => 'text', 'default' => 'Local Guides & Porters'],
                        ['key' => 'home.about.card5.description', 'label' => 'Card 5 Description', 'type' => 'text', 'default' => 'Connect with certified Himalayan experts.'],
                        ['key' => 'home.about.card6.title', 'label' => 'Card 6 Title', 'type' => 'text', 'default' => 'Safety & SOS Support'],
                        ['key' => 'home.about.card6.description', 'label' => 'Card 6 Description', 'type' => 'text', 'default' => 'Real-time tracking and emergency assistance.'],
                    ],
                ],
                [
                    'id' => 'destinations',
                    'title' => '4. Featured Destinations Carousel',
                    'description' => 'Horizontal sliding showcase. Destination cards load automatically from your database.',
                    'enabled_key' => 'home.destinations.enabled',
                    'manage_route' => 'admin.destinations.index',
                    'manage_label' => 'Manage Destinations →',
                    'fields' => [
                        ['key' => 'home.destinations.enabled', 'label' => 'Show Featured Destinations Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.destinations.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'Featured'],
                        ['key' => 'home.destinations.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Cinematic'],
                        ['key' => 'home.destinations.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Destinations'],
                    ],
                ],
                [
                    'id' => 'packages',
                    'title' => '5. Featured Packages',
                    'description' => 'Split layout showing your top trekking & tour packages.',
                    'enabled_key' => 'home.packages.enabled',
                    'manage_route' => 'admin.packages.index',
                    'manage_label' => 'Manage Packages →',
                    'fields' => [
                        ['key' => 'home.packages.enabled', 'label' => 'Show Packages Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.packages.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'Curated Journeys'],
                        ['key' => 'home.packages.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Story-Driven'],
                        ['key' => 'home.packages.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Trekking Packages'],
                    ],
                ],
                [
                    'id' => 'outbound',
                    'title' => '6. Outbound / International Tours',
                    'description' => 'Dark grid highlighting international packages.',
                    'enabled_key' => 'home.outbound.enabled',
                    'manage_route' => 'admin.packages.index',
                    'manage_label' => 'Manage International Packages →',
                    'fields' => [
                        ['key' => 'home.outbound.enabled', 'label' => 'Show Outbound Tours Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.outbound.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'Outbound Travel'],
                        ['key' => 'home.outbound.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Explore'],
                        ['key' => 'home.outbound.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Beyond Nepal'],
                        ['key' => 'home.outbound.description', 'label' => 'Intro Text', 'type' => 'textarea', 'default' => 'Curated luxury international experiences.'],
                    ],
                ],
                [
                    'id' => 'stays',
                    'title' => '7. Hotels & Stays',
                    'description' => 'Cards pull from your featured Hotels.',
                    'enabled_key' => 'home.stays.enabled',
                    'manage_route' => 'admin.hotels.index',
                    'manage_label' => 'Manage Hotels →',
                    'fields' => [
                        ['key' => 'home.stays.enabled', 'label' => 'Show Hotels Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.stays.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'Accommodation'],
                        ['key' => 'home.stays.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Find Your'],
                        ['key' => 'home.stays.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Perfect Stay'],
                    ],
                ],
                [
                    'id' => 'transport_gear',
                    'title' => '8. Transport & Gear Rental Split',
                    'description' => 'Side-by-side dark Transport card and beige Gear Rental card.',
                    'enabled_key' => 'home.transport_gear.enabled',
                    'manage_route' => 'admin.transports.index',
                    'manage_label' => 'Manage Transport & Rentals →',
                    'fields' => [
                        ['key' => 'home.transport_gear.enabled', 'label' => 'Show Transport & Gear Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.transport.title', 'label' => 'Transport Heading', 'type' => 'text', 'default' => 'Premium'],
                        ['key' => 'home.transport.title_accent', 'label' => 'Transport Highlight Word', 'type' => 'text', 'default' => 'Transport'],
                        ['key' => 'home.transport.description', 'label' => 'Transport Subtitle', 'type' => 'text', 'default' => 'From EVs to Helicopters. Book in seconds.'],
                        ['key' => 'home.gear.title', 'label' => 'Gear Heading', 'type' => 'text', 'default' => 'Pro'],
                        ['key' => 'home.gear.title_accent', 'label' => 'Gear Highlight Word', 'type' => 'text', 'default' => 'Gear Rental'],
                        ['key' => 'home.gear.description', 'label' => 'Gear Subtitle', 'type' => 'text', 'default' => 'Professional equipment. Delivered to your door.'],
                    ],
                ],
                [
                    'id' => 'guides',
                    'title' => '9. Local Guides & Experts',
                    'description' => 'Cards pull from your featured Guides.',
                    'enabled_key' => 'home.guides.enabled',
                    'manage_route' => 'admin.guides.index',
                    'manage_label' => 'Manage Guides →',
                    'fields' => [
                        ['key' => 'home.guides.enabled', 'label' => 'Show Guides Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.guides.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'The Locals'],
                        ['key' => 'home.guides.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Meet Your'],
                        ['key' => 'home.guides.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Experts'],
                    ],
                ],
                [
                    'id' => 'photos',
                    'title' => '10. Photography Gallery',
                    'description' => 'Masonry gallery pulling from your featured Photos.',
                    'enabled_key' => 'home.photos.enabled',
                    'manage_route' => 'admin.photos.index',
                    'manage_label' => 'Manage Photos →',
                    'fields' => [
                        ['key' => 'home.photos.enabled', 'label' => 'Show Photography Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.photos.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'Marketplace'],
                        ['key' => 'home.photos.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Through Local'],
                        ['key' => 'home.photos.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Lenses'],
                    ],
                ],
                [
                    'id' => 'tools',
                    'title' => '11. Essential Travel Tools',
                    'description' => 'Four quick-info widget cards (Weather, Exchange Rate, Visa, Festival).',
                    'enabled_key' => 'home.tools.enabled',
                    'fields' => [
                        ['key' => 'home.tools.enabled', 'label' => 'Show Travel Tools Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.tools.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'Smart Travel'],
                        ['key' => 'home.tools.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Essential'],
                        ['key' => 'home.tools.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Travel Tools'],
                        ['key' => 'home.tools.description', 'label' => 'Intro Text', 'type' => 'text', 'default' => 'Everything you need to plan, budget, and prepare for your journey.'],
                        ['key' => 'home.tools.card1.label', 'label' => 'Tool 1 Label', 'type' => 'text', 'default' => 'Weather Forecast'],
                        ['key' => 'home.tools.card1.value', 'label' => 'Tool 1 Value', 'type' => 'text', 'default' => '-5°'],
                        ['key' => 'home.tools.card1.sub', 'label' => 'Tool 1 Note', 'type' => 'text', 'default' => 'Everest'],
                        ['key' => 'home.tools.card2.label', 'label' => 'Tool 2 Label', 'type' => 'text', 'default' => 'Currency Converter'],
                        ['key' => 'home.tools.card2.value', 'label' => 'Tool 2 Value', 'type' => 'text', 'default' => '134'],
                        ['key' => 'home.tools.card2.sub', 'label' => 'Tool 2 Note', 'type' => 'text', 'default' => 'NPR / USD'],
                        ['key' => 'home.tools.card3.label', 'label' => 'Tool 3 Label', 'type' => 'text', 'default' => 'Visa Guide'],
                        ['key' => 'home.tools.card3.value', 'label' => 'Tool 3 Value', 'type' => 'text', 'default' => '30 Days'],
                        ['key' => 'home.tools.card3.sub', 'label' => 'Tool 3 Note', 'type' => 'text', 'default' => 'On Arrival'],
                        ['key' => 'home.tools.card4.label', 'label' => 'Tool 4 Label', 'type' => 'text', 'default' => 'Festival Calendar'],
                        ['key' => 'home.tools.card4.value', 'label' => 'Tool 4 Value', 'type' => 'text', 'default' => 'Dashain'],
                        ['key' => 'home.tools.card4.sub', 'label' => 'Tool 4 Note', 'type' => 'text', 'default' => 'Upcoming'],
                    ],
                ],
                [
                    'id' => 'blogs',
                    'title' => '12. Travel Stories (Blog)',
                    'description' => 'Shows your most recent published blog articles.',
                    'enabled_key' => 'home.blogs.enabled',
                    'manage_route' => 'admin.blog.index',
                    'manage_label' => 'Manage Blog Posts →',
                    'fields' => [
                        ['key' => 'home.blogs.enabled', 'label' => 'Show Blog Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.blogs.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'Journal'],
                        ['key' => 'home.blogs.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Travel'],
                        ['key' => 'home.blogs.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Stories'],
                    ],
                ],
                [
                    'id' => 'testimonials',
                    'title' => '13. Traveler Reviews',
                    'description' => 'Auto-scrolling strip of approved testimonials.',
                    'enabled_key' => 'home.testimonials.enabled',
                    'manage_route' => 'admin.testimonials.index',
                    'manage_label' => 'Manage Testimonials →',
                    'fields' => [
                        ['key' => 'home.testimonials.enabled', 'label' => 'Show Testimonials Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.testimonials.eyebrow', 'label' => 'Small Label Above Title', 'type' => 'text', 'default' => 'Reviews'],
                        ['key' => 'home.testimonials.title', 'label' => 'Section Title', 'type' => 'text', 'default' => 'Loved by'],
                        ['key' => 'home.testimonials.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Travelers'],
                    ],
                ],
                [
                    'id' => 'partners',
                    'title' => '14. Trusted Partners Strip',
                    'description' => 'Logo marquee above the final call-to-action.',
                    'enabled_key' => 'home.partners.enabled',
                    'fields' => [
                        ['key' => 'home.partners.enabled', 'label' => 'Show Partners Section', 'type' => 'boolean', 'default' => '1'],
                        ['key' => 'home.partners.title', 'label' => 'Heading Text', 'type' => 'text', 'default' => 'Our Trusted Partners'],
                    ],
                ],
                [
                    'id' => 'cta',
                    'title' => '15. Bottom Call-to-Action Banner',
                    'description' => 'Final full-width banner before the footer.',
                    'fields' => [
                        ['key' => 'home.cta.title', 'label' => 'Headline Start', 'type' => 'text', 'default' => 'Your Next'],
                        ['key' => 'home.cta.title_accent', 'label' => 'Highlighted Word', 'type' => 'text', 'default' => 'Adventure'],
                        ['key' => 'home.cta.title_suffix', 'label' => 'Headline End', 'type' => 'text', 'default' => 'Begins Here'],
                        ['key' => 'home.cta.description', 'label' => 'Short Paragraph', 'type' => 'textarea', 'default' => 'Join thousands of explorers. Experience Nepal the right way.'],
                        ['key' => 'home.cta.button_text', 'label' => 'Button Label', 'type' => 'text', 'default' => 'Start Planning'],
                        ['key' => 'home.cta.button_link', 'label' => 'Button Link', 'type' => 'url', 'default' => '/packages'],
                        ['key' => 'home.cta.image', 'label' => 'Background Image', 'type' => 'image', 'default' => 'images/hiking-guide.jpg', 'size_hint' => 'Best: wide landscape photo, 1920×900px'],
                    ],
                ],
            ],
        ],

        'pages' => [
            'label' => 'Page Headings & Intros',
            'icon' => '🏷️',
            'description' => 'Change the main title and intro paragraph on each listing page (Packages, Destinations, Hotels, Contact, etc.).',
            'sections' => [
                [
                    'id' => 'catalog_headings',
                    'title' => 'Travel Catalog Pages',
                    'description' => 'Headings shown at the top of listing pages.',
                    'fields' => [
                        ['key' => 'packages.title', 'label' => 'Packages Page Title', 'type' => 'text', 'default' => 'Travel Packages'],
                        ['key' => 'destinations.index.title', 'label' => 'Destinations Page Title', 'type' => 'text', 'default' => 'Explore Destinations'],
                        ['key' => 'destinations.index.subtitle', 'label' => 'Destinations Page Subtitle', 'type' => 'textarea', 'default' => 'Discover the places we travel to across Nepal and around the world.'],
                        ['key' => 'hotels.title', 'label' => 'Hotels Page Title', 'type' => 'text', 'default' => 'Hotels'],
                        ['key' => 'transports.title', 'label' => 'Transport Page Title', 'type' => 'text', 'default' => 'Transport Options'],
                        ['key' => 'rentals.title', 'label' => 'Rentals Page Title', 'type' => 'text', 'default' => 'Rentals'],
                        ['key' => 'guides.title', 'label' => 'Guides Page Title', 'type' => 'text', 'default' => 'Our Expert Tour Guides'],
                    ],
                ],
                [
                    'id' => 'info_headings',
                    'title' => 'Blog, Gallery, FAQ & Contact Pages',
                    'description' => 'Headings for editorial and support pages.',
                    'fields' => [
                        ['key' => 'blog.title', 'label' => 'Blog Page Title', 'type' => 'text', 'default' => 'Travel Blog'],
                        ['key' => 'faqs.title', 'label' => 'FAQs Page Title', 'type' => 'text', 'default' => 'Frequently Asked Questions'],
                        ['key' => 'photos.title', 'label' => 'Photos Page Title', 'type' => 'text', 'default' => 'Photo Gallery'],
                        ['key' => 'calculator.title', 'label' => 'Calculator Page Title', 'type' => 'text', 'default' => 'Travel Cost Calculator'],
                        ['key' => 'contact.title', 'label' => 'Contact Page Title', 'type' => 'text', 'default' => 'Contact Us'],
                        ['key' => 'contact.subtitle', 'label' => 'Contact Page Subtitle', 'type' => 'textarea', 'default' => "We'd love to hear from you. Send us a message and we'll respond as soon as possible."],
                    ],
                ],
            ],
        ],

    ],

];
