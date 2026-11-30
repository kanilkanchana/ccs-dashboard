<?php

return [
    'ycloud_key' => env('CCS_BOOKING_YCLOUD_API_KEY'),
    'sender' => env('CCS_BOOKING_WHATSAPP_FROM'),
    'received_template' => env('CCS_BOOKING_RECEIVED_TEMPLATE'),
    'confirmed_template' => env('CCS_BOOKING_CONFIRMED_TEMPLATE'),
    'language' => env('CCS_BOOKING_TEMPLATE_LANGUAGE', 'en'),
];
