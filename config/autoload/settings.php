<?php

/**
 * Local Configuration Override for DEVELOPMENT MODE.
 *
 * This configuration override file is for providing configuration to use while
 * in development mode. Run:
 *
 * <code>
 * $ composer development-enable
 * </code>
 *
 * from the project root to copy this file to development.local.php and enable
 * the settings it contains.
 *
 * You may also create files matching the glob pattern `{,*.}{global,local}-development.php`.
 */
return [
    'settings' =>
    [
        // will manage by admin module
        'onesignal' => [
            //            'app_id' => 'a46c40a6-9a12-4b02-b3dc-0f1289101cb0',
            //            'app_api_key' => 'MDRjMTU0NTgtMTI2Zi00MGI5LWFhNjQtMTA3ZmM4YjFjMGQx'
        ],
        'email' => [
            'config' => [
                'host' => 'smtp.gmail.com',
                'connection_class' => 'login',
                'connection_config' => [
                    'username' => 'cs.team.services@gmail.com',
                    'password' => 'jupjrbzghbeybcae',
                    'ssl' => 'ssl'
                ],
                'port' => 465
            ],
            'default_bcc' => [],
            'default_from' => 'cs.team.services@gmail.com',
            'reply_email' => '',
            'reply_email_cs' => '',
            'reply_email_sale' => '',
            'reply_email_partner' => '',
        ],
        'customer_banner_cate' => 3,
        'pathpdf' => (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') ? 'C:\wkhtmltox\bin\wkhtmltopdf' : '/usr/local/bin/wkhtmltopdf',
        'orderstatus' => [
            0 => 'Đang xử lý',
            1 => 'Đang liên hệ',
            3 => 'Sai thông tin liên hệ',
            4 => 'Tư vấn đến shop',
            5 => 'Chưa có hàng',
            6 => 'Không đầy đủ',
            7 => 'Đang giao hàng',
            9 => 'Trả góp', //done
            10 => 'Đơn hàng thành công', //done
            11 => 'Spam',
            12 => 'Huỷ đơn',
        ],
        'productstatus' => [
            1 => 'Đang bán',
            2 => 'Stop selling',
            3 => 'Temporarily out of stock',
            4 => 'Product coming soon',
            5 => 'Pre order',
            6 => 'Out of stock',
            0 => 'Ẩn',
        ],
        'status-delivery' => [
            0 => 'Chưa giao hàng',
            1 => 'Đã giao hàng',
        ],
        'type-transaction' => [
            'deposit' => 'Deposit',
            'withdraw' => 'Withdraw',
            'payment' => 'Payment',
            'philanthropize' => 'Philanthropize',
        ],
        'status-transaction' => [
            0 => 'Pending',
            1 => 'Approved',
            -1 => 'Rejected',
            -2 => 'Cancelled',
        ],
        'postcategory-statuses' => [
            1 => 'Publish',
            0 => 'Unpublish',

        ],
        'shipping-types' => [
            1 => 'Nhận tại shop',
            2 => 'Chuyển cho khách',
        ],
        'shipping-method-types' => [
            0 => 'Free',
            1 => 'Fixed',
            2 => 'By location',
        ],
        'payment-method-types' => [
            0 => 'COD',
            1 => 'Bank transfer',
            2 => 'Momo',
        ],

        'page-showtypes' => [
            '0' => 'Nội dung',
            '1' => 'Nội dung shortcode'
        ],
        'post-statuses' => [
            -2 => 'Rejected',
            -1 => 'Archived',
            0 => 'Draft',
            1 => 'Pending Review',
            2 => 'In Review',
            3 => 'Published',
        ],
        'post-types' => [
            0 => 'Không',
            3 => 'Tin chủ tịch',
            2 => 'Tin phó chủ tịch',
            1 => 'Phòng ban khác'
        ],
        'post-features' => [
            0 => 'boolNo',
            1 => 'Breaking News',
            2 => 'Featured News',
        ],
        'bool-statuses' => [1 => 'boolYes', 0 => 'boolNo'],
        'video-features' => [0 => 'boolNo', 1 => 'boolYes'],
        'contact-statuses' => [0 => 'Pending', 1 => 'Completed', -1 => 'Spam'],
        'reflect-statuses' => [0 => 'Pending', 1 => 'Replied', -1 => 'Spam'],
        'customer-levels' => [
            -2 => 'Bị khoá hồ sơ bán hàng',
            -1 => 'Từ chối hồ sơ',
            0 => 'Chưa đăng ký',
            1 => 'Đợi duyệt',
            2 => 'Đã duyệt',
        ],
        'banner-templates' => [
            'slide-style-1' => 'Banner / Slide Full',
            'banners' => 'Danh sách banners',
        ],
        'block-templates' => [
            'default' => 'Default',
            'featured-posts' => 'Top tin tức (1 tin chủ tịch, 4 tin phó chủ tịch và 2 tin khác)',
            'top-categories' => 'Danh mục tin tức',
            'post-newest' => 'Tin tức mới nhất',
            'youtube-feed' => 'Youtube RSS',
            'cat-feeds-style-1' => 'RSS Feed (Chia 2 cột)',
            'cat-feeds-style-2' => 'RSS Feed (Chia 4 cột)',
            'multimedia' => 'Multimedia',
            'documents' => 'Văn bản mới',
            'partners' => 'Liên kết website',
            'delegates' => 'Danh sách đại biểu',

        ],
        'page-templates' => [
            '' => 'Full page without header',
            'fullpage-with-feature-image' => 'Full page with header',
            'box' => 'Box',
            'box-with-feature-image' => 'Box with header',
        ],
        'banner-col-options' => [
            1 => '1 cột',
            2 => '2 cột',
            3 => '3 cột',
            4 => '4 cột',
        ],
        'comment-types' => [
            'product' => 'Product',
            'post' => 'Posts',
            'reply' => 'Reply',
        ],
        'comment-statuses' => [
            '1' => 'Duyệt',
            '0' => 'Chờ duyệt',
            '-1' => 'Khoá',
        ],
        'rating-stars' => [
            '0' => 'Không',
            '1.0' => '1 Sao',
            '2.0' => '2 Sao',
            '3.0' => '3 Sao',
            '4.0' => '4 Sao',
            '5.0' => '5 Sao',
        ],
        'colors' => [
            'A' => '#FF5733',
            'B' => '#33FF57',
            'C' => '#5733FF',
            'D' => '#FF33A1',
            'E' => '#33A1FF',
            'F' => '#A1FF33',
            'G' => '#FF8C33',
            'H' => '#8C33FF',
            'I' => '#33FFD1',
            'J' => '#FFD133',
            'K' => '#D133FF',
            'L' => '#33D1FF',
            'M' => '#FF338C',
            'N' => '#338CFF',
            'O' => '#8CFF33',
            'P' => '#FF3366',
            'Q' => '#3366FF',
            'R' => '#66FF33',
            'S' => '#FF6633',
            'T' => '#6633FF',
            'U' => '#33FF66',
            'V' => '#FF33D1',
            'W' => '#33D1FF',
            'X' => '#D1FF33',
            'Y' => '#33FFD1',
            'Z' => '#FF3366',
        ],
        'source-systems' => [],
        'sitemap-types' => [
            'pages',
            'posts',
            'categories',
            'tags',
            'emagazines',
            'infographics',
            'photos',
            'videos',
        ],
        'statuses' => [
            1 => 'Publish',
            0 => 'Unpublish',

        ],
    ]
];
