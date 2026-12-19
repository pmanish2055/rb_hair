<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CreateHomepageSectionsTable extends Migration
{
    /**
     * Homepage section content managed from the admin panel.
     * Seeded with the copy that was previously hardcoded in the
     * homepage template so no current content is lost. The
     * Welcome section is seeded from Page #1 (the record that
     * previously supplied the welcome heading/body/photo).
     */
    public function up()
    {
        if (!Schema::hasTable('homepage_sections')) {
            Schema::create('homepage_sections', function (Blueprint $table) {
                $table->id();
                $table->string('section_key')->unique();
                $table->string('label');
                $table->string('eyebrow')->nullable();
                $table->string('title')->nullable();
                $table->string('subtitle')->nullable();
                $table->longText('content')->nullable();
                $table->string('image')->nullable();
                $table->string('button_text')->nullable();
                $table->string('button_link')->nullable();
                $table->string('button2_text')->nullable();
                $table->string('button2_link')->nullable();
                $table->text('settings')->nullable();
                $table->string('status')->default('active');
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }

        $now = now();
        $page = null;
        if (Schema::hasTable('pages')) {
            $page = DB::table('pages')->where('id', 1)->first();
        }

        $welcomeImage = null;
        if (file_exists(public_path('uploads/Page/welcome-story.jpg'))) {
            $welcomeImage = 'Page/welcome-story.jpg';
        } elseif ($page && !empty($page->image) && file_exists(public_path('uploads/Page/thumbnail/' . $page->image))) {
            $welcomeImage = 'Page/thumbnail/' . $page->image;
        } elseif ($page && !empty($page->image) && file_exists(public_path('uploads/Page/' . $page->image))) {
            $welcomeImage = 'Page/' . $page->image;
        }

        $seed = [
            [
                'section_key' => 'welcome',
                'label' => 'Welcome / Introduction',
                'eyebrow' => 'Welcome to RB Hair & Beauty Lounge',
                'title' => $page->title ?? 'A calmer, more personal kind of salon experience',
                'subtitle' => 'Thoughtful care, at your pace',
                'content' => $page->content ?? '<p>We take the time to listen to what you want, offering thoughtful hair and beauty care in a relaxed, welcoming space.</p>',
                'image' => $welcomeImage,
                'button_text' => 'Get to know us',
                'button_link' => '/about',
                'sort_order' => 1,
            ],
            [
                'section_key' => 'services',
                'label' => 'Services Introduction',
                'eyebrow' => 'WHAT WE DO',
                'title' => 'Made for your moment',
                'subtitle' => 'At RB Hair & Beauty Lounge, we offer thoughtful hair and beauty services tailored to your needs.',
                'content' => null,
                'image' => null,
                'button_text' => 'View all services',
                'button_link' => '/services',
                'sort_order' => 2,
            ],
            [
                'section_key' => 'experience',
                'label' => 'The RB Experience',
                'eyebrow' => 'THE RB EXPERIENCE',
                'title' => 'Simple care. Beautiful results.',
                'subtitle' => 'We want every visit to feel comfortable, personal and worth your time.',
                'content' => null,
                'image' => null,
                'button_text' => null,
                'button_link' => null,
                'settings' => json_encode(['points' => [
                    ['title' => 'Personal attention', 'text' => 'We take time to understand what you are looking for.'],
                    ['title' => 'A welcoming space', 'text' => 'Enjoy a relaxed salon environment during your visit.'],
                    ['title' => 'Care in every detail', 'text' => 'Thoughtful service from consultation to finishing touches.'],
                ]]),
                'sort_order' => 3,
            ],
            [
                'section_key' => 'products',
                'label' => 'Products Showcase',
                'eyebrow' => 'Our products',
                'title' => 'Good hair days, beyond the salon',
                'subtitle' => 'Salon-selected essentials',
                'content' => 'Discover salon-selected hair and beauty products to help you care for your look at home.',
                'image' => null,
                'button_text' => 'Explore products',
                'button_link' => '/products',
                'sort_order' => 4,
            ],
            [
                'section_key' => 'gallery',
                'label' => 'Gallery Heading',
                'eyebrow' => 'A LOOK INSIDE',
                'title' => 'Our world, in pictures',
                'subtitle' => null,
                'content' => null,
                'image' => null,
                'button_text' => 'Explore the gallery',
                'button_link' => '/albums',
                'sort_order' => 5,
            ],
            [
                'section_key' => 'videos',
                'label' => 'Videos Heading',
                'eyebrow' => 'Watch · Learn · Be Inspired',
                'title' => 'Inside the lounge, in motion',
                'subtitle' => null,
                'content' => null,
                'image' => null,
                'button_text' => null,
                'button_link' => null,
                'sort_order' => 6,
            ],
            [
                'section_key' => 'testimonials',
                'label' => 'Testimonials Heading',
                'eyebrow' => 'CLIENT LOVE',
                'title' => 'Loved by our Mortdale community',
                'subtitle' => null,
                'content' => null,
                'image' => null,
                'button_text' => null,
                'button_link' => null,
                'sort_order' => 7,
            ],
        ];

        foreach ($seed as $row) {
            $row['button2_text'] = $row['button2_text'] ?? null;
            $row['button2_link'] = $row['button2_link'] ?? null;
            $row['settings'] = $row['settings'] ?? null;
            $row['status'] = 'active';
            $row['created_at'] = $now;
            $row['updated_at'] = $now;
            DB::table('homepage_sections')->updateOrInsert(
                ['section_key' => $row['section_key']],
                $row
            );
        }
    }

    public function down()
    {
        Schema::dropIfExists('homepage_sections');
    }
}
