<?php

/*
|--------------------------------------------------------------------------
| Email Service Registry
|--------------------------------------------------------------------------
|
| Every outgoing email in the system is sent through a named service
| key. Admins assign an email account to each key (Email Routing) and
| can optionally override the subject/body with a template. Services
| without a template fall back to their legacy Blade view below, and
| everything falls back to the .env mail configuration when no email
| account is configured in the database.
|
*/

return [
    'services' => [
        'booking_customer' => [
            'label' => 'Booking Confirmation (Customer)',
            'description' => 'Sent to the customer after an appointment request from the website.',
            'legacy_view' => 'emails.booking-mail',
            'default_subject' => 'Appointment Request Sent',
            'variables' => ['name', 'email', 'number', 'address', 'booking_date', 'booking_time', 'booking_time_to', 'categories', 'sub_categories', 'content', 'payment_url', 'payment_amount', 'payment_currency'],
        ],
        'booking_admin' => [
            'label' => 'Booking Notification (Salon/Admin)',
            'description' => 'Sent to the salon when a new appointment is requested online.',
            'legacy_view' => 'emails.reservation-mail',
            'default_subject' => 'New Booking Info',
            'variables' => ['name', 'email', 'number', 'address', 'booking_date', 'booking_time', 'booking_time_to', 'categories', 'sub_categories', 'content', 'payment_url', 'payment_amount', 'payment_currency'],
        ],
        'booking_confirmation' => [
            'label' => 'Booking Confirmation (From System)',
            'description' => 'Sent by staff when a booking is confirmed in the admin panel.',
            'legacy_view' => 'emails.booking-from-system-mail',
            'default_subject' => 'Booking Confirmation',
            'variables' => ['name', 'email', 'booking_date', 'booking_time', 'categories', 'sub_categories', 'content'],
        ],
        'booking_update' => [
            'label' => 'Booking Update Notification',
            'description' => 'Sent when staff updates a booking in the admin panel.',
            'legacy_view' => 'emails.update-booking-from-system-mail',
            'default_subject' => 'Update Booking Information',
            'variables' => ['name', 'email', 'booking_date', 'booking_time', 'categories', 'sub_categories', 'content'],
        ],
        'booking_cancellation' => [
            'label' => 'Booking Cancellation',
            'description' => 'Sent when a booking is cancelled/rejected by staff.',
            'legacy_view' => 'emails.cancel-booking-mail',
            'default_subject' => 'Booking Cancellation',
            'variables' => ['name', 'email', 'booking_date', 'booking_time', 'categories', 'sub_categories', 'content'],
        ],
        'career_application' => [
            'label' => 'Career Application',
            'description' => 'Sent to the salon when someone applies via the careers page form (CV attached when provided).',
            'legacy_view' => 'emails.career-mail',
            'default_subject' => 'New Career Application',
            'variables' => ['name', 'from', 'email', 'phone', 'address', 'cv'],
        ],
        'contact_form' => [
            'label' => 'Contact Form Notification',
            'description' => 'Sent to the salon when a visitor submits the contact form.',
            'legacy_view' => 'emails.contact-mail',
            'default_subject' => 'Contact Message',
            'variables' => ['name', 'from', 'email', 'phone', 'content'],
        ],
        'marketing' => [
            'label' => 'Marketing / Subscriber Emails',
            'description' => 'Bulk emails sent to subscribers and selected clients from the admin panel.',
            'legacy_view' => 'emails.subscriber-mail',
            'default_subject' => 'RB Hair & Beauty Lounge Update',
            'variables' => ['from', 'subject', 'content'],
        ],
        'password_reset' => [
            'label' => 'Password Reset (Authentication)',
            'description' => 'Password reset emails for admin/user accounts.',
            'legacy_view' => null,
            'default_subject' => 'Reset your password',
            'variables' => ['name', 'email', 'reset_url'],
        ],
        'registration' => [
            'label' => 'Registration / Welcome Email',
            'description' => 'Welcome email after a new account registration.',
            'legacy_view' => null,
            'default_subject' => 'Welcome to RB Hair & Beauty Lounge',
            'variables' => ['name', 'email'],
        ],
        'order_confirmation' => [
            'label' => 'Order Confirmation',
            'description' => 'Sent when an order is placed (future ecommerce).',
            'legacy_view' => null,
            'default_subject' => 'Your order confirmation',
            'variables' => ['customer_name', 'email', 'order_number', 'amount', 'currency'],
        ],
        'invoice' => [
            'label' => 'Invoice Emails',
            'description' => 'Invoice documents/emails sent to customers.',
            'legacy_view' => null,
            'default_subject' => 'Your invoice',
            'variables' => ['customer_name', 'email', 'invoice_number', 'amount', 'currency', 'due_date'],
        ],
        'payment_notification' => [
            'label' => 'Payment Notifications',
            'description' => 'Payment success/failure notifications (including appointment deposits).',
            'legacy_view' => null,
            'default_subject' => 'Payment notification',
            'variables' => ['customer_name', 'email', 'amount', 'currency', 'payment_reference', 'invoice_number'],
        ],
        'general' => [
            'label' => 'General / Test Emails',
            'description' => 'Fallback service for any other email and SMTP test messages.',
            'legacy_view' => null,
            'default_subject' => 'RB Hair & Beauty Lounge',
            'variables' => ['name', 'message'],
        ],
    ],
];
