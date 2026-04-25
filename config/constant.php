<?php

return [
    'default' => [
        'logo' => 'default/logo.png',
        'logo_high' => 'default/logo-high.png',
        'short_logo' => 'default/short_logo.png',
        'favicon' => 'default/favicon.ico',
        'no_image' => 'default/no-image.jpg',
        'user-image' => 'default/user-img.png',
        'building-image' => 'default/building-image.png',
        'help_pdf' => 'default/help_pdf.pdf',
        'user_icon' => 'default/user-icon.svg',
        'datatable_loader' => 'default/datatable_loader.gif',
        'group_icon' => 'images/groupIcon.svg',
        'firebase_json_file' => storage_path('app/firebase/firebase_credentials.json'),
        'page_loader' => 'default/page-loader.gif',
    ],
    'profile_max_size' => 51200,
    'profile_max_size_in_mb' => '50MB',

    'image_max_size' => 51200, // 2048
    'image_max_size_in_mb' => '50MB',

    'video_max_size' => 51200, //20480,
    'video_max_size_in_mb' => '50MB',
    
    'content_max_upload_images' => 3,
    'content_max_upload_videos' => 3,

    'roles' => [
        'super_admin' => 1,
        'admin' => 2,
        'host' => 3,
        'member' => 4
    ],

    'city_status' => [
        'active' => 'Active',
        'inactive' => 'Inactive'
    ],
    
    'status' => [
        'active' => 'Active',
        'inactive' => 'Inactive'
    ],

    'date_format' => [
        'date' => 'd M Y',
        'time' => 'h:i A',
        'date_time' => 'd M Y, h:i A'
    ],

    'search_date_format' => [ //$whereFormat = '%m/%d/%Y %h:%i %p';
        'date' => '%d %b %Y',
        'time' => '%h:%i %p',
        'date_time' => '%d %b %Y, %h:%i %p'
    ],

    'js_date_format' => [
        'date' => 'dd M yyyy',           // e.g., 19 May 2025
        'time' => 'hh:ii A',             // Requires timepicker support
        'date_time' => 'dd M yyyy, hh:ii A'
    ],
    'languages' => [
        'en' => 'English',
    ],

    'moment_js_date_format' => [
        'date' => 'DD MMM YYYY',           // e.g., 19 May 2025
        'time' => 'hh:mm A',             // Requires timepicker support
        'date_time' => 'DD MMM YYYY, hh:mm A'
    ],

    'currency' => 'EUR',
    'currency_symbol' => '€',

    'subscription_status' => [
        'active' => 'Active', 
        'expired' => 'Expired',
        'cancelled' => 'Cancelled',
        'active_cancelled' => 'Active until Expire',
        'in_grace' => 'Active (Payment issue)'
    ],
    'payment_status'    => [
        'success' => 'Success',
        'pending' => 'Pending',
        'paid' => 'Paid',
        'failed' => 'Failed',
        'refunded' => 'Refunded',
    ],

    'event_status' => [
        'pending' => "Pending",
        'approved' => "Approved",
        'reject' => "Reject",
    ],

    'event_member_status' => [
        'pending' => "Pending",
        'accepted' => "Accepted",
        'denied' => "Denied",
    ],

    'event_review_status' => [
        'pending' => "Pending",
        'approved' => "Approved",
        'reject' => "Reject",
    ],

    'member_tags' => [
        'new'       => "New",
        'frequent'  => "Frequent",
        // 'favorite'  => "Favorite",
        'vip'       => "VIP"
    ],

    // File Extensions
    "file_extensions" => [
        'excel' => ['xls','xlsx', 'xml', 'csv', 'xlsm', 'xlw', 'xlr'],
        'pdf'   => ['pdf'],
        'word'  => ['doc', 'docm', 'docx', 'dot'],
        'zip'   => ['zip','rar'],
        'files' => ['css', 'html', 'txt', 'php', 'sql', 'js'],
        'video' => ['mp4', 'mov', 'avi', 'wmv', 'flv', 'mkv', 'webm', 'mpeg', '3gp'],
        'image' => ['jpg', 'jpeg', 'png', 'bmp', 'webp', 'svg', 'tiff', 'ico'],
    ],

    'api_paginations' => [
        'events'            => 10,
        'get_members'       => 10,
        'invited_members'   => 10,
        'event_contents'    => 10,
        'event_reviews'     => 10,
        'notifications'     => 10,
    ],

    'basic_plan_image_limit' => 4,
    'basic_plan_video_limit' => 0,
    'frontend_date_format' => [
        'date' => 'd M Y',
        'time' => 'h:i A',
        'date_time' => 'd M Y, h:i A'
    ],
    'currencySymbols' => [
            'USD' => '$',
            'EUR' => '€',
            'GBP' => '£',
            'INR' => '₹',
            'JPY' => '¥',
            'AUD' => 'A$',
            'CAD' => 'C$'
    ],

    'payment_data_dummy_need_remove_after_ios' => [
        "id" => "sub_1SJ8Yq5UbWbV7xzpX2Waq3Yo",
        "object" => "subscription",
        "application" => null,
        "application_fee_percent" => null,
        "automatic_tax" => [
            "disabled_reason" => null,
            "enabled" => false,
            "liability" => null,
        ],
        "billing_cycle_anchor" => 1760687932,
        "billing_cycle_anchor_config" => null,
        "billing_mode" => [
            "flexible" => null,
            "type" => "classic",
        ],
        "billing_thresholds" => null,
        "cancel_at" => null,
        "cancel_at_period_end" => false,
        "canceled_at" => null,
        "cancellation_details" => [
            "comment" => null,
            "feedback" => null,
            "reason" => null
        ],
        "collection_method" => "charge_automatically",
        "created" => 1760687932,
        "currency" => "eur",
        "customer" => "cus_TFdmxXo0AIyLVh",
        "days_until_due" => null,
        "default_payment_method" => "pm_1SJ8YW5UbWbV7xzpBuDlEC2g",
        "default_source" => null,
        "default_tax_rates" => [],
        "description" => null,
        "discounts" => [],
        "ended_at" => null,
        "invoice_settings" => [
            "account_tax_ids" => null,
            "issuer" => [
                "type" => "self"
            ]
        ],
        "items" => [
            "object" => "list",
            "data" => [
                [
                    "id" => "si_TFdqnF1yJEkef3",
                    "object" => "subscription_item",
                    "billing_thresholds" => null,
                    "created" => 1760687932,
                    "current_period_end" => 1763366332,
                    "current_period_start" => 1760687932,
                    "discounts" => [],
                    "metadata" => [],
                    "plan" => [
                        "id" => "price_1SDgnE5UbWbV7xzpp0seikYR",
                        "object" => "plan",
                        "active" => true,
                        "amount" => 19900,
                        "amount_decimal" => "19900",
                        "billing_scheme" => "per_unit",
                        "created" => 1759389552,
                        "currency" => "eur",
                        "interval" => "month",
                        "interval_count" => 1,
                        "livemode" => false,
                        "metadata" => [
                            "app_env" => "local",
                            "local_subscription_plan_id" => "2"
                        ],
                        "usage_type" => "licensed"
                    ],
                    "price" => [
                        "id" => "price_1SDgnE5UbWbV7xzpp0seikYR",
                        "object" => "price",
                        "active" => true,
                        "billing_scheme" => "per_unit",
                        "created" => 1759389552,
                        "currency" => "eur",
                        "metadata" => [
                            "app_env" => "local",
                            "local_subscription_plan_id" => "2"
                        ],
                        "recurring" => [
                            "interval" => "month",
                            "interval_count" => 1,
                            "usage_type" => "licensed"
                        ],
                        "unit_amount" => 19900,
                        "unit_amount_decimal" => "19900",
                    ],
                    "quantity" => 1,
                    "subscription" => "sub_1SJ8Yq5UbWbV7xzpX2Waq3Yo",
                    "tax_rates" => []
                ]
            ],
            "has_more" => false,
            "total_count" => 1,
            "url" => "/v1/subscription_items?subscription=sub_1SJ8Yq5UbWbV7xzpX2Waq3Yo"
        ],
        "latest_invoice" => [
            "id" => "in_1SJ8Yq5UbWbV7xzpEy2fI5s0",
            "object" => "invoice",
            "account_country" => "CH",
            "account_name" => "Juste sandbox",
            "amount_due" => 19900,
            "amount_paid" => 19900,
            "currency" => "eur",
            "customer_email" => "harsh@gmail.com",
            "customer_name" => "Test Host",
            "status" => "paid",
            "number" => "KQ5GUOJO-0001",
            "total" => 19900,
        ],
        "livemode" => false,
        "next_pending_invoice_item_invoice" => null,
        "pause_collection" => null,
        "plan" => [
            "id" => "price_1SDgnE5UbWbV7xzpp0seikYR",
            "object" => "plan",
            "active" => true,
            "amount" => 19900,
            "interval" => "month",
            "currency" => "eur",
            "metadata" => [
                "app_env" => "local",
                "local_subscription_plan_id" => "2"
            ]
        ],
        "quantity" => 1,
        "start_date" => 1760687932,
        "status" => "active",
        "trial_end" => null,
        "trial_start" => null
    ],

    "tech_stack" => [
                'Laravel',
            'React',
            'Vue',
            'Node.js',
            'Flutter',
            'React Native',
            'MySQL',
            'MongoDB',
    ],
    'clients' => [
        'Google',
        'Microsoft',
        'Amazon',
        'Meta',
        'Startup XYZ',
    ],

];
