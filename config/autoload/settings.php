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
            'payment'=>'Payment',
            'philanthropize'=>'Philanthropize',
        ],
        'status-transaction' => [
            0 => 'Pending',
            1 => 'Approved',
            -1 => 'Rejected',
            -2 => 'Cancelled',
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
        'banks' => [
            '970406' => 'Ngân hàng TMCP Đông Á',
            '970419' => 'Ngân hàng TMCP Quốc Dân',
            '970408' => 'Ngân hàng TNHH Một Thành Viên Dầu Khí Toàn Cầu',
            '970409' => 'Ngân hàng TMCP Bắc Á',
            '970410' => 'Ngân hàng TNHH Một Thành Viên Standard Chartered',
            '970403' => 'Ngân hàng TMCP Sài Gòn Thương Tín',
            '970400' => 'Ngân hàng TMCP Sài Gòn Công Thương',
            '970412' => 'Ngân hàng TMCP Đại Chúng Việt Nam',
            '970414' => 'Ngân hàng TNHH Một Thành Viên Đại Dương',
            '970407' => 'Ngân hàng TMCP Kỹ Thương Việt Nam',
            '970415' => 'Ngân hàng TMCP Công Thương Việt Nam',
            '970416' => 'Ngân hàng TMCP Á Châu',
            '970418' => 'Ngân hàng Đầu tư và Phát triển Việt Nam',
            '970405' => 'Ngân hàng Nông nghiệp và Phát triển Nông thôn Việt Nam',
            '970421' => 'Ngân hàng Liên doanh Việt Nga',
            '970422' => 'Ngân hàng TMCP Quân Đội',
            '970423' => 'Ngân hàng TMCP Tiên Phong',
            '970424' => 'Ngân hàng TNHH Một Thành Viên Shinhan Việt Nam',
            '970425' => 'Ngân hàng TMCP An Bình',
            '970426' => 'Ngân hàng TMCP Hàng Hải',
            '970427' => 'Ngân hàng TMCP Việt Á',
            '970428' => 'Ngân hàng TMCP Nam Á',
            '970429' => 'Ngân hàng TMCP Sài Gòn',
            '970430' => 'Ngân hàng TMCP Xăng dầu Petrolimex',
            '970431' => 'Ngân hàng TMCP Xuất Nhập khẩu Việt Nam',
            '970432' => 'Ngân hàng TMCP Việt Nam Thịnh Vượng',
            '970433' => 'Ngân hàng TMCP Việt Nam Thương Tín',
            '970434' => 'Ngân hàng TNHH Indovina',
            '970440' => 'Ngân hàng TMCP Đông Nam Á',
            '970436' => 'Ngân hàng TMCP Ngoại thương Việt Nam',
            '970437' => 'Ngân hàng TMCP Phát triển TP.HCM',
            '970438' => 'Ngân hàng TMCP Bảo Việt',
            '970439' => 'Ngân hàng TNHH Một Thành Viên Public Việt Nam',
            '970468' => 'Công ty Tài chính TNHH MTV Mirae Asset (Việt Nam)',
            '970441' => 'Ngân hàng TMCP Quốc Tế Việt Nam',
            '970442' => 'Ngân hàng TNHH Một Thành Viên Hong Leong Việt Nam',
            '970443' => 'Ngân hàng TMCP Sài Gòn – Hà Nội',
            '970448' => 'Ngân hàng TMCP Phương Đông',
            '970470' => 'Công ty Tài chính TNHH MB SHINSEI',
            '970446' => 'Ngân hàng Hợp Tác Xã Việt Nam',
            '970452' => 'Ngân hàng TMCP Kiên Long',
            '970449' => 'Ngân hàng TMCP Bưu Điện Liên Việt',
            '970466' => 'Ngân hàng KEB HANA - Chi nhánh Tp. Hồ Chí Minh',
            '970457' => 'Ngân hàng TNHH Một Thành Viên Woori Bank Việt Nam',
            '970454' => 'Ngân hàng TMCP Bản Việt',
            '970459' => 'Ngân hàng TNHH Một Thành Viên CIMB Việt Nam',
            '970444' => 'Ngân hàng TNHH Một Thành Viên Xây Dựng Việt Nam',
            '970456' => 'Ngân hàng Industrial Bank of Korea - Chi nhánh Hồ Chí Minh',
            '970463' => 'Ngân hàng Kookmin - Chi nhánh Tp. Hồ Chí Minh',
            '970458' => 'Ngân hàng TNHH Một Thành Viên UOB Việt Nam',
            '970467' => 'Ngân hàng KEB HANA - Chi nhánh Hà Nội',
            '970460' => 'Công ty Tài chính cổ phần Xi Măng',
            '970455' => 'Ngân hàng Công nghiệp Hàn Quốc - Chi nhánh Hà Nội',
            '970462' => 'Ngân hàng Kookmin - Chi nhánh Hà Nội',
            '970469' => 'Công ty Cổ phần Tài chính Điện lực',
            '970464' => 'Công ty Tài chính TNHH MTV CỘNG ĐỒNG',
            '970465' => 'Ngân hàng SINOPAC - Chi nhánh Tp. Hồ Chí Minh',
        ],
        'page-showtypes' => [
            '0' => 'Nội dung',
            '1' => 'Nội dung shortcode'
        ],
        'post-statuses' => [1 => 'Publish', 0 => 'UnPublish'],
        'bool-statuses' => [1 => 'boolYes', 0 => 'boolNo'],
        'contact-statuses' => [0 => 'Pending', 1 => 'Completed', -1 => 'Spam'],
        'customer-levels' => [
            -2 => 'Bị khoá hồ sơ bán hàng',
            -1 => 'Từ chối hồ sơ',
            0 => 'Chưa đăng ký',
            1 => 'Đợi duyệt',
            2 => 'Đã duyệt',
        ],
        'banner-templates' => [
            'slide-full' => 'Slide Full',
            'cols' => '1 Hàng',
        ],
        'block-templates' => [
            'default' => 'Default',
            'fun-fact' => 'Số liệu tăng dần',
            'top-categories' => 'Danh mục sản phẩm',
            'cta' => 'Call to action',
            'products' => 'Products',
            'newest' => 'Tin tức mới nhất',
            'news' => 'Tin tức',
            'testimonial' => 'Cảm nhận của khách hàng',
            'contact' => 'Form liên hệ',
            'shop' => 'Cửa hàng',
            'faqs' => 'Câu hỏi thường gặp',
            'philanthropize' => 'Thiện nguyện',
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
        'widget-type' => [
            '0' => 'Mặc định',
            '1' => 'Danh sách thanh toán'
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
        'source-systems' => [
           
        ]
    ]
];
