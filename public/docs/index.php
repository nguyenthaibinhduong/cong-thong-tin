<!DOCTYPE html>
<!--[if IE 6 ]>
<html lang="en-us" class="ie6">
   <![endif]-->
<!--[if IE 7 ]>
<html lang="en-us" class="ie7">
   <![endif]-->
<!--[if IE 8 ]>
<html lang="en-us" class="ie8">
   <![endif]-->
<!--[if (gt IE 7)|!(IE)]><!-->
<html lang="en-us">
<!--<![endif]-->

<head>
    <meta charset="utf-8">
    <title>
        Minara - Hướng dẫn quản trị website
    </title>
    <meta content="" name="description">
    <meta content="BAI NGUYEN" name="author">
    <meta content="MINARA" name="copyright">
    <link href="assets/images/favicon-mn.png" rel="shortcut icon">
    <link href="assets/css/documenter_style.css" media="all" rel="stylesheet">
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/jquery.scrollTo.js"></script>
    <script src="assets/js/jquery.easing.js"></script>
    <script>
        document.createElement('section');
        var duration = '598',
            easing = 'swing';
    </script>
    <script src="assets/js/script.js"></script>
    <style>
        html {
            background-color: #ffffff;
            color: #383838;
            font-size: 15.5px;
        }

        #documenter_sidebar #documenter_logo {
            background-image: url('assets/images/logo.png');
            background-size: contain;
            margin: 8px 10px;
            width: 180px;
        }

        .img-responsive {
            max-width: 100%;
        }

        #documenter_content h1 {
            font-size: 28px;
        }

        a {
            color: #0488c7;
        }

        .btn {
            border-radius: 3px;
        }

        .btn-primary {
            background-image: -moz-linear-gradient(top, #008C9E, #006673);
            background-image: -ms-linear-gradient(top, #008C9E, #006673);
            /*background-image: -webkit-gradient(linear, 0 0, 0 008C9E%, from(#343838), to(#006673));*/
            background-image: -webkit-linear-gradient(top, #008C9E, #006673);
            background-image: -o-linear-gradient(top, #008C9E, #006673);
            background-image: linear-gradient(top, #008C9E, #006673);
            /*filter: progid: DXImageTransform.Microsoft.gradient(startColorstr='#008C9E', endColorstr='#006673', GradientType=0);*/
            border-color: #006673 #006673 #bfbfbf;
            color: #FFFFFF;
        }

        .btn-primary:hover,
        .btn-primary:active,
        .btn-primary.active,
        .btn-primary.disabled,
        .btn-primary[disabled] {
            border-color: #008C9E #008C9E #bfbfbf;
            background-color: #006673;
        }

        pre {
            box-sizing: border-box;
            overflow: auto;
            font-family: Menlo, Monaco, Consolas, 'Courier New', monospace;
            font-size: 13px;
            padding: 9.5px;
            margin-top: 0px;
            margin-bottom: 10px;
            line-height: 1.42857;
            color: rgb(51, 51, 51);
            word-break: break-all;
            word-wrap: break-word;
            border-color: rgb(204, 204, 204);
            border-radius: 4px;
            background-color: rgb(245, 245, 245);
        }

        hr {
            border-top: 1px solid #D4D4D4;
            border-bottom: 1px solid #FFFFFF;
        }

        #documenter_sidebar,
        #documenter_sidebar ul a {
            background-color: #343838;
            color: #FFFFFF;
        }

        #documenter_sidebar ul a {
            -webkit-text-shadow: 1px 1px 0px #494F4F;
            -moz-text-shadow: 1px 1px 0px #494F4F;
            text-shadow: 1px 1px 0px #494F4F;
        }

        #documenter_sidebar ul {
            border-top: 1px solid #212424;
        }

        #documenter_sidebar ul a {
            border-top: 1px solid #494F4F;
            border-bottom: 1px solid #212424;
            color: #FFFFFF;
        }

        #documenter_sidebar ul a:hover {
            background: #333636;
            color: #00DFFC;
            border-top: 1px solid #333636;
        }

        #documenter_sidebar ul a.current {
            background: #333636;
            color: #00DFFC;
            border-top: 1px solid #333636;
        }

        #documenter_copyright {
            display: block !important;
            visibility: visible !important;
        }
    </style>
</head>

<body class="documenter-project-perfex-powerful-open-source-crm">
    <div id="documenter_sidebar">
        <a href="#documenter_cover" id="documenter_logo">
        </a>
        <ul id="documenter_nav">
            <li>
                <a class="current" href="#introduction" title="Giới thiệu">Giới thiệu</a>
            </li>
            <li>
                <a href="#system_requirements" title="Yêu cầu hệ thống">Yêu cầu hệ thống</a>
            </li>
            <li>
                <a href="#roles" title="Quyền hạn">Phân quyền</a>
            </li>
            <li>
                <a href="#installation" title="Cài đặt">Cài đặt</a>
            </li>
            <li>
                <a href="#dashboard" title="Bảng điều khiển">Bảng điều khiển</a>
            </li>
            <li>
                <a href="#configuration" title="Cấu hình">Cấu hình</a>
            </li>
            <li>
                <a href="#translations" title="Dịch từ">Dịch từ</a>
            </li>
            <li>
                <a href="#news" title="Tin tức">Tin Tức</a>
            </li>
            <li>
                <a href="#pages" title="Trang">Trang</a>
            </li>
            <li>
                <a href="#blocks" title="Khối nội dung">Khối nội dung</a>
            </li>
            <li>
                <a href="#banners" title="Hình ảnh quảng cáo">Hình ảnh quảng cáo</a>
            </li>
            <li>
                <a href="#contact" title="Liên hệ">Liên hệ</a>
            </li>
            <li>
                <a href="#staffs" title="Danh sách thành viên">Danh sách thành viên</a>
            </li>
            <li>
                <a href="#menus" title="Trình Đơn">Trình Đơn</a>
            </li>
        </ul>
        <div id="documenter_copyright">
            Copyright Minara
        </div>
    </div>
    <div id="documenter_content">
        <section id="introduction" style="margin-top:-25px;">
            <div class="page-header">
                <h1>
                    Minara - Hướng dẫn quản trị website
                </h1>
                <hr>
            </div>
            <h4>Thông tin tài liệu</h4>
            <ul>
                <li>
                    <b>Ngày tạo</b>: 2022-11-03
                </li>
                <li>
                    <b>Bởi</b>: <a href="https://www.minara.vn">Bai Nguyen</a>
                </li>
                <li>
                    <b>Phiên bản: 1.0.0</b>
                </li>
                <li>
                    <b>Website:</b> <a href="https://www.minara.vn">www.minara.vn</a>
                </li>
                <li><b>Email:</b> <a href="mailto:bainv@minara.vn">bainv@minara.vn</a>
                </li>
            </ul>
            <hr />
        </section>
        <section id="system_requirements">
            <div class="page-header">
                <h4>
                    <strong>Yêu cầu hệ thống</strong>
                </h4>
                <hr class="notop">
            </div>
            <ul>
                <li style="box-sizing: border-box;">PHP 7.4+ (Nên dùng: PHP 7.4.32)
                </li>
                <li style="box-sizing: border-box;">MySQL 5.7+
                </li>
                <li style="box-sizing: border-box;">mod_rewrite Apache
                </li>
                <li style="box-sizing: border-box;">MySQLi PHP Extension
                </li>
                <li style="box-sizing: border-box;">PDO PHP Extension
                </li>
                <li style="box-sizing: border-box;">cURL PHP Extension
                </li>
                <li style="box-sizing: border-box;">OpenSSL PHP Extension
                </li>
                <li style="box-sizing: border-box;">MBString PHP Extension
                </li>
                <li style="box-sizing: border-box;">iconv PHP Extension
                </li>
                <li style="box-sizing: border-box;">IMAP PHP Extension
                </li>
                <li style="box-sizing: border-box;">GD PHP Extension
                </li>
                <li style="box-sizing: border-box;">Zip PHP Extension
                </li>
                <li style="box-sizing: border-box;">allow_url_fopen enabled
                </li>
                <li style="box-sizing: border-box;">extension intl enabled
                </li>
            </ul>
            <p>
                Hầu hết các server đều hỗ trợ các yêu cầu trên.
            </p>
        </section>
        <section id="roles">
            <div class="page-header">
                <h3>
                    <strong>Phân Quyền</strong>
                </h3>
                <hr class="notop">
                <ol>
                    <li><a href="/admin/roles/add">Tạo phân quyền mới</a></li>
                    <li>Chọn nhóm quyền của user</li>
                </ol>
                <img src="assets/images/roles.png" class="img-responsive" alt="" />
            </div>

        </section>
        <section id="installation">
            <div class="page-header">
                <h3>
                    <strong>Cài đặt</strong>
                </h3>
                <ol>
                    <li>Cấu hình vhost trỏ vào thư mục <b>ROOT</b>/public
                        <div><b>Chú ý:</b>Nếu set trong vhost như sau </div>
                        <pre><code>&lt;VirtualHost&gt;<br>&Tab;..<br>&Tab;SetEnv APPLICATION_ENV "development"<br>&Tab;..<br>&lt;/VirtualHost&gt;</code></pre>
                        Nghĩa là biến môi trường <b>APPLICATION_ENV</b> là <u>development</u>, mặc định sẽ là
                        <u>production</u>
                    </li>
                    <li>Mở command line cd vào thư thư mục <b>ROOT</b></li>
                    <li>Gõ lệnh "<i>bash bin/bootstrap.sh -e &lt;APPLICATION_ENV&gt;</i>" - Trong đó
                        &lt;APPLICATION_ENV&gt; là biến môi trường bên trên</li>

                </ol>
                <hr class="notop">
            </div>
            <h5>
                <strong>Cấu hình database</strong>
            </h5>
            <p>
                Sao chép file <b>doctrine.&lt;APPLICATION_ENV&gt;.dist.php</b> thành file
                <b>doctrine.&lt;APPLICATION_ENV&gt;.php</b>
            </p>
            <p>
                Mở file <b>doctrine.&lt;APPLICATION_ENV&gt;.php</b> và thay thông thông tin hosting, username và
                database.<br>
                <img src="assets/images/update-database-info.png" width="300" alt="" /><br>
            </p>
            <hr>
            <h5>
                <strong>Phân quyền thư mục</strong>
            </h5>
            <ol>
                <li>Chạy lệnh "<i>bash bin/directory.sh -e &lt;APPLICATION_ENV&gt;</i>" để tạo các thư mục cần thiết
                </li>
                <li>Chạy lệnh "<i>sudo chmod -Rf 0777 data/</i>" cho phép đọc và ghi vào thư mục data</li>
                <li>Chạy lệnh "<i>sudo chmod a+w config/autoload/settings.*</i>" cho phép đọc và ghi file cấu hình</li>
            </ol>
            <hr>
            <h5>
                <strong>Cài đặt admin</strong>
            </h5>
            <p>
                Vào link http://yourdomain/admin
            </p>
            <p>
                Nếu hệ thống chưa có tài khoản quản trị. 1 form sẽ hiển thị để bạn khởi tạo tài khoản đầu tiên.<br>
                <img src="assets/images/create-admin-account.png" width="300" alt="" /><br>
                Nếu tài khoản đã được tạo bạn cần đăng nhập để truy cập hệ thống.<br>
                <img src="assets/images/login.png" width="300" alt="" /><br>
            </p>

        </section>
        <section id="dashboard">
            <div class="page-header">
                <h3>
                    <strong>Bảng điều khiển</strong>
                </h3>
                <hr class="notop">
                <img src="assets/images/dashboard.png" class="img-responsive" alt="" />
                <p>Ở đây bạn sẽ thấy những chức năng bạn có thể truy cập và quản trị.</p>
            </div>

        </section>
        <section id="configuration">
            <div class="page-header">
                <h3>
                    <strong>Cấu hình hệ thống</strong>
                </h3>
                <hr class="notop">
            </div>
            <h5>
                <strong>Bạn vào menu phía trên nhấn vào liên kết cấu hình hệ thống: <a
                        href="http://yourdomain/admin/systems">http://yourdomain/admin/systems</a></strong><br>
                <img src="assets/images/menu-top.png" class="img-responsive" alt="" /><br>

            </h5>
            <p>
                <img src="assets/images/config-general.png" class="img-responsive" alt="" /><br>
                Điều chỉnh những thông tin cần thiết theo website/hệ thống của bạn trong đó chú ý<br>
            </p>

            <ol>
                <li>Tên trang web: Tên website của bạn</li>
                <li>Site Description:</li>
            </ol>
            <div class="page-header">
                <h3>
                    <strong>Cấu hình hình ảnh</strong>
                </h3>
                <hr class="notop">
            </div>
            <p>
                <img src="assets/images/config-media.png" class="img-responsive" alt="" /><br>
                Điều chỉnh những thông tin cần thiết theo website/hệ thống của bạn trong đó chú ý<br>
            </p>

            <ol>
                <li>Thư mục tải lên: Thư mục chọn để upload file. Sau khi cấu hình xong phải chmod để cho phép quyền đọc
                    và ghi trên thư mục này</li>
                <li>Phần mở rộng cho phép tải lên: Là những phần mở rộng được chấp nhận khi tải lên qua website</li>
                <li>Logo: Logo website</li>
                <li>Logo invert: Logo phần footer website</li>
                <li>Ảnh mặc định chi chia sẻ: Là ảnh mặc định khi share link website lên mạng xã hội</li>
            </ol>
        </section>
        <section id="translations">
            <div class="page-header">
                <h3>
                    <strong>Dịch từ</strong>
                </h3>
                <hr class="notop">
            </div>
            <p>
                <img src="assets/images/translations.png" class="img-responsive" alt="" />
            </p>
        </section>
        <section id="news">
            <div class="page-header">
                <h3>
                    <strong>Tạo danh mục bài viết</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li>Bạn Click vào dấu + chọn thêm mới:</li>
                <li>Nhập thông tin danh mục </li>
                <li>Click vào Thêm và sửa tiếp </li>
                <li>Click vào dịch sang để dịch danh mục</li>
                <li>Nhập thông tin danh mục cần dịch</li>
            </ol>
            <img src="assets/images/post-ct.png" class="img-responsive" alt="" /><br>
            <img src="assets/images/post-ct1.png" class="img-responsive" alt="" /><br>
            <div class="page-header">
                <h3>
                    <strong>Tạo bài viết</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li>Bạn Click vào dấu + chọn thêm mới:</li>
                <li>Nhập thông tin bài viết </li>
                <li>Click vào Thêm và sửa tiếp </li>
                <li>Click vào dịch sang để dịch bài viết</li>
                <li>Nhập thông tin bài viết cần dịch</li>
            </ol>
            <img src="assets/images/post.png" class="img-responsive" alt="" /><br>
            <img src="assets/images/post1.png" class="img-responsive" alt="" /><br>
        </section>
        <section id="pages">
            <div class="page-header">
                <h3>
                    <strong>Tạo Trang</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li>Phần <strong>Nội dung</strong> của trang có thể lấy từ <a target="_blank" href="/admin/blocks">Khối nội dung</a> và <a href="/admin/banner-positions" target="_blank">Hình ảnh quảng cáo</a></li>
                <li>Xác định khối nội dung hoặc mã nhúng trong trang dựa vào mã nhúng trong  <a href="/admin/blocks" target="_blank">Khối nội dung</a> và <a href="/admin/banner-positions" target="_blank">Hình ảnh quảng cáo</a></li>
            </ol>
            <img src="assets/images/page.png" class="img-responsive" alt="" /><br>
        </section>
        <section id="blocks">
            <div class="page-header">
                <h3>
                    <strong>Tạo Khối nội dung</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li><a href="/admin/blocks/add" target="_blank">Tạo Khối nội dung</a></li>
                <li>Nhập thông tin và chọn mẫu giao diện cho khối</li>
                <li>Click vào Thêm và sửa tiếp </li>
                <li>Click vào dịch sang để dịch khối nội dung</li>
                <li>Nhập thông tin khối cần dịch</li>
            </ol>
            <img src="assets/images/block.png" class="img-responsive" alt="" /><br>
        </section>
        <section id="banners">
            <div class="page-header">
                <h3>
                    <strong>Hình ảnh quảng cáo</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li><a href="/admin/banner-positions/add" target="_blank">Bạn Click vào dấu + chọn thêm mới:</a></li>
                <li>Nhập thông tin vị trí quảng cáo, chọn mẫu quảng cáo</li>
                <li>Click vào Thêm và sửa tiếp </li>
                <li>Click vào dịch sang để dịch vị trí</li>
                <li>Nhập thông tin vị trí quảng cáo cần dịch</li>
            </ol>
            <img src="assets/images/banner.png" class="img-responsive" alt="" /><br>
            <div class="page-header">
                <h3>
                    <strong>Tạo Hình ảnh quảng cáo cho vị trí quảng cáo</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li><a href="/banners/add" target="_blank">Bạn Click vào dấu + chọn thêm mới:</a></li>
                <li>Nhập thông tin hình ảnh quảng cáo + chọn vị trí quảng cáo</li>
                <li>Click vào Thêm và sửa tiếp </li>
                <li>Click vào dịch sang để dịch hình ảnh quảng cáo</li>
                <li>Nhập thông tin hình ảnh quảng cáo cần dịch</li>
            </ol>
            <img src="assets/images/banner1.png" class="img-responsive" alt="" /><br>
        </section>
        <section id="contact">
            <div class="page-header">
                <h3>
                    <strong>Liên hệ</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li>Danh sách khách hàng cần liên hệ</li>
            </ol>
            <img src="assets/images/contact.png" class="img-responsive" alt="" /><br>
        </section>
        <section id="staffs">
            <div class="page-header">
                <h3>
                    <strong>Danh sách thành viên</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li><a href="/admin/staffs/add">Thêm thành viên</a></li>
                <li>Nhập thông tin và chọn quyền hạn đã tạo từ<a href="/admin/roles/add">Phân quyền</a></li>
            </ol>
            <img src="assets/images/staffs.png" class="img-responsive" alt="" /><br>
        </section>
        <section id="menus">
            <div class="page-header">
                <h3>
                    <strong>Danh sách menu</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li>Danh sách menu</li>
                <li><a href="/admin/staffs/add">Thêm thành viên</a></li>
                <li>Nhập thông tin và chọn quyền hạn đã tạo từ<a href="/admin/roles/add">Phân quyền</a></li>
            </ol>
            <img src="assets/images/menu.png" class="img-responsive" alt="" /><br>
            <div class="page-header">
                <h3>
                    <strong>Chỉnh sửa menu</strong>
                </h3>
                <hr class="notop">
            </div>
            <ol>
                <li>Click vào 1 mục cần chỉnh sửa trong Menu item</li>
                <li>Thay đổi nội dung trong khung Edit item + Update</li>
                <li>Cập nhật</li>
            </ol>
            <img src="assets/images/menu1.png" class="img-responsive" alt="" /><br>
        </section>
        <section id="cached">
            <div class="page-header">
                <h3>
                    <strong>Xoá bộ nhớ đệm</strong>
                </h3>
                <hr class="notop">
            </div>
            <h5>
                <strong>Bạn vào menu phía trên nhấn vào liên kết cấu hình hệ thống: <a
                        href="http://yourdomain/admin/systems">http://yourdomain/admin/systems</a></strong><br>
                <img src="assets/images/menu-top.png" class="img-responsive" alt="" /><br>

            </h5>
            <p>
                <img src="assets/images/config-general.png" class="img-responsive" alt="" /><br>
                Điều chỉnh những thông tin cần thiết theo website/hệ thống của bạn sau đó lưu lại
            </p>
            <div class="page-header">
                <h3>
                    <strong>Cấu hình hình ảnh</strong>
                </h3>
                <hr class="notop">
            </div>
            <p>
                <img src="assets/images/config-media.png" class="img-responsive" alt="" /><br>
                Điều chỉnh những thông tin cần thiết theo website/hệ thống của bạn trong đó chú ý<br>
            </p>

            <ol>
                <li>Thư mục tải lên: Thư mục chọn để upload file. Sau khi cấu hình xong phải chmod để cho phép quyền đọc
                    và ghi trên thư mục này</li>
                <li>Phần mở rộng cho phép tải lên: Là những phần mở rộng được chấp nhận khi tải lên qua website</li>
                <li>Logo: Logo website</li>
                <li>Logo invert: Logo phần footer website</li>
                <li>Ảnh mặc định chi chia sẻ: Là ảnh mặc định khi share link website lên mạng xã hội</li>
            </ol>
        </section>

    </div>
</body>

</html>