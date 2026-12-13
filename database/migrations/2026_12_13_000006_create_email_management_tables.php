<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('email_accounts')) {
            Schema::create('email_accounts', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('label');
                $table->string('email_address');
                $table->string('sender_name')->nullable();
                $table->string('smtp_host');
                $table->unsignedSmallInteger('smtp_port')->default(587);
                $table->string('smtp_username')->nullable();
                $table->text('smtp_password')->nullable();
                $table->string('encryption', 16)->default('tls');
                $table->boolean('is_default')->default(false);
                $table->enum('status', ['active', 'in_active'])->default('active');
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('email_service_routes')) {
            Schema::create('email_service_routes', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('service_key')->unique();
                $table->unsignedBigInteger('email_account_id')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('email_templates')) {
            Schema::create('email_templates', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('service_key')->unique();
                $table->string('subject');
                $table->longText('body');
                $table->boolean('is_enabled')->default(false);
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('email_logs')) {
            Schema::create('email_logs', function (Blueprint $table) {
                $table->bigIncrements('id');
                $table->string('service_key')->nullable()->index();
                $table->unsignedBigInteger('email_account_id')->nullable();
                $table->string('recipient', 500)->nullable();
                $table->string('subject')->nullable();
                $table->string('status', 20)->default('pending')->index();
                $table->text('error_message')->nullable();
                $table->string('rendered_subject')->nullable();
                $table->longText('rendered_body')->nullable();
                $table->unsignedInteger('attempts')->default(1);
                $table->timestamp('sent_at')->nullable();
                $table->timestamps();
            });
        }

        // Permission: email.manage (Super Admin + Moderator, like other modules)
        if (Schema::hasTable('permissions')) {
            $now = now();

            if (!DB::table('permissions')->where('slug', 'email.manage')->exists()) {
                DB::table('permissions')->insert([
                    'group' => 'Email Settings',
                    'slug' => 'email.manage',
                    'name' => 'Manage Email Settings',
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            if (Schema::hasTable('roles') && Schema::hasTable('permission_role')) {
                $permId = DB::table('permissions')->where('slug', 'email.manage')->value('id');
                $roleIds = DB::table('roles')->whereIn('slug', ['superadmin', 'moderator'])->pluck('id')->all();

                foreach ($roleIds as $roleId) {
                    DB::table('permission_role')->insertOrIgnore([
                        'permission_id' => $permId,
                        'role_id' => $roleId,
                    ]);
                }
            }
        }

        // Starter templates (disabled by default: legacy email views keep
        // sending until an admin enables a template here).
        if (Schema::hasTable('email_templates')) {
            $templates = [
                [
                    'service_key' => 'booking_customer',
                    'subject' => 'Appointment Request Received - {{name}}',
                    'body' => "<p>Hi {{name}},</p>\n<p>Thank you for your appointment request. We have received it and will confirm shortly.</p>\n<p><strong>Service:</strong> {{categories}} {{sub_categories}}<br><strong>Date:</strong> {{booking_date}}<br><strong>Time:</strong> {{booking_time}}</p>\n<p>RB Hair &amp; Beauty Lounge</p>",
                ],
                [
                    'service_key' => 'booking_admin',
                    'subject' => 'New Booking Request - {{name}}',
                    'body' => "<p>A new appointment request was received.</p>\n<p><strong>Name:</strong> {{name}}<br><strong>Phone:</strong> {{number}}<br><strong>Email:</strong> {{email}}<br><strong>Date:</strong> {{booking_date}}<br><strong>Time:</strong> {{booking_time}}<br><strong>Service:</strong> {{categories}} {{sub_categories}}</p>",
                ],
                [
                    'service_key' => 'career_application',
                    'subject' => 'New Career Application - {{name}}',
                    'body' => "<p>A new career application was submitted.</p>\n<p><strong>Name:</strong> {{name}}<br><strong>Email:</strong> {{from}}<br><strong>Phone:</strong> {{phone}}<br><strong>Address:</strong> {{address}}<br><strong>CV:</strong> {{cv}}</p>",
                ],
                [
                    'service_key' => 'contact_form',
                    'subject' => 'New Contact Message - {{name}}',
                    'body' => "<p><strong>Name:</strong> {{name}}<br><strong>Email:</strong> {{from}}<br><strong>Phone:</strong> {{phone}}</p>\n<p>{{content}}</p>",
                ],
                [
                    'service_key' => 'password_reset',
                    'subject' => 'Reset your password',
                    'body' => "<p>Hi {{name}},</p>\n<p>We received a request to reset your password.</p>\n<p><a href=\"{{reset_url}}\">Reset Password</a></p>\n<p>If you did not request this, please ignore this email.</p>",
                ],
                [
                    'service_key' => 'registration',
                    'subject' => 'Welcome to RB Hair &amp; Beauty Lounge',
                    'body' => "<p>Hi {{name}},</p>\n<p>Welcome! Your account has been created successfully.</p>\n<p>RB Hair &amp; Beauty Lounge</p>",
                ],
                [
                    'service_key' => 'order_confirmation',
                    'subject' => 'Order Confirmation {{order_number}}',
                    'body' => "<p>Hi {{customer_name}},</p>\n<p>Thank you for your order <strong>{{order_number}}</strong>.</p>\n<p><strong>Total:</strong> {{amount}} {{currency}}</p>",
                ],
                [
                    'service_key' => 'invoice',
                    'subject' => 'Invoice {{invoice_number}} from RB Hair &amp; Beauty Lounge',
                    'body' => "<p>Hi {{customer_name}},</p>\n<p>Please find your invoice <strong>{{invoice_number}}</strong> for {{amount}} {{currency}}.</p>\n<p>Due date: {{due_date}}</p>",
                ],
                [
                    'service_key' => 'payment_notification',
                    'subject' => 'Payment Notification',
                    'body' => "<p>Hi {{customer_name}},</p>\n<p>Your payment of <strong>{{amount}} {{currency}}</strong> was received.</p>\n<p>Reference: {{payment_reference}}</p>",
                ],
                [
                    'service_key' => 'general',
                    'subject' => 'RB Hair &amp; Beauty Lounge',
                    'body' => "<p>Hi {{name}},</p>\n<p>{{message}}</p>",
                ],
            ];

            foreach ($templates as $template) {
                if (!DB::table('email_templates')->where('service_key', $template['service_key'])->exists()) {
                    DB::table('email_templates')->insert($template + [
                        'is_enabled' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('permissions')) {
            $permId = DB::table('permissions')->where('slug', 'email.manage')->value('id');
            if ($permId) {
                if (Schema::hasTable('permission_role')) {
                    DB::table('permission_role')->where('permission_id', $permId)->delete();
                }
                DB::table('permissions')->where('id', $permId)->delete();
            }
        }

        Schema::dropIfExists('email_logs');
        Schema::dropIfExists('email_templates');
        Schema::dropIfExists('email_service_routes');
        Schema::dropIfExists('email_accounts');
    }
};
