<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Business profile
    |--------------------------------------------------------------------------
    |
    | Public details shown on the landing page, in emails and in the
    | WhatsApp confirmation message. Override them per deployment in .env.
    |
    */

    'business' => [
        'name' => env('BUSINESS_NAME', 'Klinik Sihat Demo'),
        'tagline' => env('BUSINESS_TAGLINE', 'Friendly family clinic in the heart of Putrajaya.'),
        'address' => env('BUSINESS_ADDRESS', 'No. 12, Jalan P8/2, Presint 8, 62250 Putrajaya'),
        'phone' => env('BUSINESS_PHONE', '03-8888 1234'),
        // Digits only, international format without "+", e.g. 60123456789.
        'whatsapp' => env('BUSINESS_WHATSAPP', '60123456789'),
        'email' => env('BUSINESS_EMAIL', 'hello@kliniksihat.test'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Booking rules
    |--------------------------------------------------------------------------
    */

    'booking' => [
        // Gap between candidate start times shown to customers.
        'slot_interval_minutes' => (int) env('BOOKING_SLOT_INTERVAL', 30),

        // Customers cannot book a slot that starts sooner than this.
        'min_notice_minutes' => (int) env('BOOKING_MIN_NOTICE', 60),

        // How far ahead customers can book.
        'max_days_ahead' => (int) env('BOOKING_MAX_DAYS_AHEAD', 30),

        // Customers can cancel online until this many hours before the appointment.
        'cancel_cutoff_hours' => (int) env('BOOKING_CANCEL_CUTOFF_HOURS', 2),

        // How long a "view my booking" link stays valid.
        'manage_link_minutes' => (int) env('BOOKING_MANAGE_LINK_MINUTES', 60 * 24 * 7),
    ],

];
