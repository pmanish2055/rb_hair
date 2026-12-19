<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddPageStaticContentSections extends Migration
{
    /**
     * Generalize homepage_sections into per-page static content:
     * add the `page` column (existing rows are homepage sections),
     * switch the unique key to (page, section_key), and seed the
     * primary static blocks of every other frontend page with the
     * copy that was previously hardcoded in their templates.
     */
    public function up()
    {
        if (!Schema::hasColumn('homepage_sections', 'page')) {
            Schema::table('homepage_sections', function (Blueprint $table) {
                $table->string('page')->default('home')->after('section_key');
            });
        }

        DB::table('homepage_sections')->whereNull('page')->orWhere('page', '')->update(['page' => 'home']);

        try {
            Schema::table('homepage_sections', function (Blueprint $table) {
                $table->dropUnique(['section_key']);
            });
        } catch (\Exception $e) {
            try {
                Schema::table('homepage_sections', function (Blueprint $table) {
                    $table->dropUnique('homepage_sections_section_key_unique');
                });
            } catch (\Exception $e2) {
                // Old unique may already be gone on re-runs.
            }
        }

        try {
            Schema::table('homepage_sections', function (Blueprint $table) {
                $table->unique(['page', 'section_key']);
            });
        } catch (\Exception $e) {
            // Composite unique may already exist on newer installs.
        }

        $now = now();
        $seed = [
            // About
            ['page' => 'about', 'section_key' => 'hero', 'label' => 'About — Hero Intro', 'eyebrow' => 'Our Story',
             'subtitle' => 'A calm, welcoming salon in Mortdale, Sydney, known for friendly service, qualified stylists, and genuine salon products.',
             'content' => '“Every guest is listened to, cared for, and treated like family.”', 'sort_order' => 1],
            ['page' => 'about', 'section_key' => 'founders', 'label' => 'About — Founders', 'eyebrow' => 'Our Founders',
             'title' => 'Meet Mausami & Sandesh',
             'subtitle' => '“A salon visit should feel relaxing, friendly, and leave you feeling your absolute best.”', 'sort_order' => 2],
            ['page' => 'about', 'section_key' => 'pillars', 'label' => 'About — Why Choose Us Cards', 'eyebrow' => 'Why choose Us',
             'title' => 'Our Promise to Every Guest',
             'settings' => json_encode(['points' => [
                 ['title' => 'Trained & Qualified', 'text' => 'Australian-qualified hairdressers and beauty therapists for haircuts, colour, and facials.'],
                 ['title' => 'Trusted Products', 'text' => 'Genuine Brasil Cacau Keratin, Nutri Care masks, and Wine Therapy serums for healthy hair.'],
                 ['title' => 'Calm, Friendly Salon', 'text' => 'Step out of the busy street into a peaceful Mortdale studio with 1-on-1 attention.'],
             ]]), 'sort_order' => 3],
            // Contact
            ['page' => 'contact', 'section_key' => 'hero', 'label' => 'Contact — Page Heading', 'eyebrow' => 'RB Hair & Beauty Lounge',
             'title' => 'Contact Us', 'sort_order' => 1],
            ['page' => 'contact', 'section_key' => 'form', 'label' => 'Contact — Form Heading', 'eyebrow' => 'Get in Touch',
             'title' => 'Send Us a Message', 'sort_order' => 2],
            ['page' => 'contact', 'section_key' => 'info', 'label' => 'Contact — Info Labels', 'eyebrow' => 'Address',
             'title' => 'Call or Email', 'subtitle' => 'Opening Hours', 'sort_order' => 3],
            // Gallery (albums page)
            ['page' => 'gallery', 'section_key' => 'hero', 'label' => 'Gallery — Page Heading', 'eyebrow' => 'RB Hair & Beauty Lounge',
             'title' => 'Gallery',
             'subtitle' => 'Real styles, real results — from fresh cuts and colour to keratin smoothing and beauty care, created at our Mortdale salon.', 'sort_order' => 1],
            ['page' => 'gallery', 'section_key' => 'cta', 'label' => 'Gallery — Bottom CTA', 'eyebrow' => 'Love what you see?',
             'title' => 'Let’s create your next look.',
             'content' => 'Book an appointment with our friendly Mortdale team for hair, colour, keratin, or beauty care.',
             'button_text' => 'Book Appointment', 'button_link' => '/appointment', 'sort_order' => 2],
            // Careers
            ['page' => 'careers', 'section_key' => 'hero', 'label' => 'Careers — Hero Intro', 'eyebrow' => 'Careers',
             'title' => 'Join Our Friendly Mortdale Team',
             'subtitle' => 'Run by Mausami & Sandesh, our salon offers a warm team culture, paid training, flexible hours, and above-award pay.',
             'button_text' => 'View Open Roles', 'button_link' => '#open-roles',
             'settings' => json_encode(['points' => [
                 ['title' => 'Paid Training', 'text' => 'Colour & Keratin skills'],
                 ['title' => 'Flexible Hours', 'text' => 'Full-time & part-time'],
                 ['title' => 'Above-Award Pay', 'text' => 'Plus product bonuses'],
             ]]), 'sort_order' => 1],
            ['page' => 'careers', 'section_key' => 'listings', 'label' => 'Careers — Listings Heading', 'eyebrow' => 'Now Hiring',
             'title' => 'Open Positions', 'sort_order' => 2],
            ['page' => 'careers', 'section_key' => 'apply', 'label' => 'Careers — Application Heading', 'eyebrow' => 'Confidential Application',
             'title' => 'Start a Conversation',
             'subtitle' => 'All enquiries are reviewed personally by Mausami & Sandesh in strict confidence.', 'sort_order' => 3],
            // Career detail
            ['page' => 'career_single', 'section_key' => 'hero', 'label' => 'Career Detail — Heading', 'eyebrow' => 'Career Opportunity',
             'subtitle' => 'Applications close:', 'sort_order' => 1],
            ['page' => 'career_single', 'section_key' => 'apply', 'label' => 'Career Detail — Apply Box', 'eyebrow' => 'Apply Now',
             'title' => 'Submit Your Application', 'sort_order' => 2],
            ['page' => 'career_single', 'section_key' => 'about_heading', 'label' => 'Career Detail — About Heading',
             'title' => 'About the Role', 'sort_order' => 3],
            ['page' => 'career_single', 'section_key' => 'requirements_heading', 'label' => 'Career Detail — Requirements Heading',
             'title' => 'Requirements', 'sort_order' => 4],
            ['page' => 'career_single', 'section_key' => 'responsibilities_heading', 'label' => 'Career Detail — Responsibilities Heading',
             'title' => 'Responsibilities', 'sort_order' => 5],
            // Services
            ['page' => 'services', 'section_key' => 'hero', 'label' => 'Services — Page Heading', 'eyebrow' => 'RB Hair & Beauty Lounge',
             'title' => 'Services', 'sort_order' => 1],
            ['page' => 'service_categories', 'section_key' => 'hero', 'label' => 'Service Category — Eyebrow', 'eyebrow' => 'Bespoke Salon Service',
             'sort_order' => 1],
            // Products list + categories (shared template)
            ['page' => 'products', 'section_key' => 'hero', 'label' => 'Products — Page Heading', 'eyebrow' => 'RB Hair & Beauty Lounge',
             'title' => 'Products', 'sort_order' => 1],
            ['page' => 'product_categories', 'section_key' => 'hero', 'label' => 'Product Category — Page Heading', 'eyebrow' => 'RB Hair & Beauty Lounge',
             'title' => 'Products', 'sort_order' => 1],
            // Product description
            ['page' => 'product', 'section_key' => 'badges', 'label' => 'Product — Trust Badges',
             'settings' => json_encode(['points' => [
                 ['title' => 'Genuine Stock', 'text' => 'Salon-approved'],
                 ['title' => 'Salon Pickup', 'text' => 'Mortdale'],
                 ['title' => 'Stylist Advice', 'text' => 'Personalised'],
             ]]), 'sort_order' => 1],
            ['page' => 'product', 'section_key' => 'about', 'label' => 'Product — About Heading', 'eyebrow' => 'About This Product',
             'content' => 'A salon-quality product selected by the RB Hair & Beauty Lounge team in Mortdale. Visit us or book a consultation for personalised advice on the best products for your hair.', 'sort_order' => 2],
            ['page' => 'product', 'section_key' => 'related', 'label' => 'Product — Related Heading', 'eyebrow' => 'You May Also Like',
             'title' => 'Related Products', 'button_text' => 'View All Products', 'button_link' => '/products', 'sort_order' => 3],
            ['page' => 'product', 'section_key' => 'cta', 'label' => 'Product — Bottom CTA', 'eyebrow' => 'Personal Hair Concierge',
             'title' => 'Need help choosing the right product?',
             'subtitle' => 'Speak with our stylists at our Mortdale lounge for tailored advice.',
             'button_text' => 'Book Consultation', 'button_link' => '/appointment', 'sort_order' => 4],
            // Team
            ['page' => 'team', 'section_key' => 'hero', 'label' => 'Team — Page Heading', 'eyebrow' => 'Our Team',
             'title' => 'Meet the People Behind RB',
             'subtitle' => 'Friendly, experienced professionals dedicated to helping you look and feel your best.', 'sort_order' => 1],
            ['page' => 'team', 'section_key' => 'empty', 'label' => 'Team — Empty State Heading',
             'title' => 'Team details coming soon', 'subtitle' => 'Please check back shortly.', 'sort_order' => 2],
            // Blog (index + single share the page key)
            ['page' => 'blog', 'section_key' => 'hero', 'label' => 'Blog — Page Heading', 'eyebrow' => 'Journal',
             'title' => 'Our Blogs',
             'subtitle' => 'Tips, trends, and salon insights from the RB Hair & Beauty team in Mortdale.', 'sort_order' => 1],
            // Appointment
            ['page' => 'appointment', 'section_key' => 'hero', 'label' => 'Appointment — Page Heading', 'eyebrow' => 'RB HAIR & BEAUTY LOUNGE',
             'title' => 'Book Your Appointment',
             'subtitle' => 'A little time for yourself. Choose your treatment and let us take care of the rest.', 'sort_order' => 1],
        ];

        foreach ($seed as $row) {
            $row += [
                'eyebrow' => null, 'title' => null, 'subtitle' => null, 'content' => null,
                'image' => null, 'button_text' => null, 'button_link' => null,
                'button2_text' => null, 'button2_link' => null, 'settings' => null,
            ];
            $row['status'] = 'active';
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
            DB::table('homepage_sections')->updateOrInsert(
                ['page' => $row['page'], 'section_key' => $row['section_key']],
                $row
            );
        }
    }

    public function down()
    {
        DB::table('homepage_sections')->where('page', '!=', 'home')->delete();

        try {
            Schema::table('homepage_sections', function (Blueprint $table) {
                $table->dropUnique(['page', 'section_key']);
                $table->unique('section_key');
            });
        } catch (\Exception $e) {
            // Index state may differ; column drop below still applies.
        }

        if (Schema::hasColumn('homepage_sections', 'page')) {
            Schema::table('homepage_sections', function (Blueprint $table) {
                $table->dropColumn('page');
            });
        }
    }
}
