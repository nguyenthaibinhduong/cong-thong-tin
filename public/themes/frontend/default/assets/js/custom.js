var getValueArray = function (obj = null) {
    let newArr = [];
    if (obj) {
        newArr = Object.keys(obj).map((key) => obj[key]);
    }
    return newArr;
};

function filterData(data, criteria) {
    const filteredItems = data.filter((item) => {
        for (let i = 0; i < criteria.length; i++) {
            if (item[i] !== criteria[i]) {
                return false;
            }
        }
        return true;
    });

    const uniqueResult = filteredItems.reduce((unique, current) => {
        const key = current[criteria.length];
        if (!unique.has(key)) {
            unique.set(key, current);
        }
        return unique;
    }, new Map());

    return Array.from(uniqueResult.values()).map((item) => item[criteria.length]);
}
var App = {
    datePicker: function () {
        if (jQuery(".datepicker").length) {
            jQuery(".datepicker").each(function () {
                var $this = jQuery(this);
                var option = {
                    dateFormat: "dd-mm-yy",
                };
                if ($this.data("changemonth")) {
                    option.changeMonth = true;
                }
                if ($this.data("changeyear")) {
                    option.changeYear = true;
                }
                if ($this.data("yearrange")) {
                    option.yearRange = $this.data("yearrange");
                }
                $this.datepicker(option);
            });
        }
    },
    initCss: function () {
        if (jQuery(".selectpicker").length) {
            jQuery(".selectpicker").each(function () {
                var $this = jQuery(this);
                var option = {
                    noneSelectedText: "Vui lòng chọn",
                };
                $this.selectpicker(option);
            });
        }
    },
    isValidSelector: function (selector) {
        if (typeof selector !== "string") {
            return false;
        }
        try {
            var $element = jQuery(selector);
        } catch (error) {
            return false;
        }
        return true;
    },
    showMore: function (element) {
        var $this = jQuery(element);
        $this.hide();
        var wrapper = $this
                .parents(".product-desc-content")
                .find(".product-desc-content-wrapper");
        var height = wrapper[0].scrollHeight;
        var time = Math.ceil(height / 1);
        wrapper.animate({maxHeight: height}, time);
    },
    initEvent: function () {
        if (jQuery(".showed-when-scroll").length) {
            var height1 = jQuery(".showed-when-scroll").outerHeight();
            jQuery(window).on("scroll", function () {
                if (jQuery(window).scrollTop() > 810) {
                    jQuery(".showed-when-scroll").addClass("active");
                } else {
                    jQuery(".showed-when-scroll").removeClass("active");
                }
            });
        }
        if (jQuery(".product-desc-content").length) {
            var height = jQuery(".product-desc-content-wrapper")[0].scrollHeight;
            if (height > 600) {
                jQuery(".product-desc-content .read-more").removeClass("d-none");
            } else {
                jQuery(".product-desc-content .read-more").addClass("d-none");
            }
        }
//        if (jQuery(".alert-msg").length && jQuery(".alert-msg .alert").length) {
//            jQuery(".alert-msg").modal("show");
//        }
        var topnavHeight = jQuery(".topnav").length
                ? jQuery(".topnav").height()
                : 0;
        if (location.hash) {
            var $hash = location.hash;
            var $class = $hash.replace("#", ".");

            if (App.isValidSelector($hash) && App.isValidSelector($class)) {
                if (jQuery($hash).length) {
                    jQuery("body,html").animate(
                            {
                                scrollTop: jQuery($hash).offset().top - topnavHeight
                            },
                            1000
                            );
                } else if (jQuery($class).length) {
                    jQuery("body,html").animate(
                            {
                                scrollTop: jQuery($class).offset().top - topnavHeight
                            },
                            1000
                            );
                }
            }
        }
        if (jQuery(".scrollto").length) {
            jQuery(".scrollto").each(function () {
                var $this = jQuery(this);
                $this.click(function () {
                    var $target = jQuery(jQuery(this).data("target"));
                    if ($target.length) {
                        jQuery("body,html").animate(
                                {scrollTop: $target.offset().top - topnavHeight},
                                1000
                                );
                    }
                });
            });
        }
        if (jQuery(".topnav .navbar-nav").length) {
            jQuery(".topnav .navbar-nav .nav-link").each(function () {
                var $this = jQuery(this);
                $this.click(function () {
                    var href = jQuery(this).attr("href");
                    if (href.length) {
                        var spl = href.split("#");
                        if (spl.length === 2 && spl[1].length) {
                            if (App.isValidSelector(spl[1])) {
                                if (jQuery("#" + spl[1]).length) {
                                    jQuery("body,html").animate(
                                            {
                                                scrollTop:
                                                        jQuery("#" + spl[1]).offset().top -
                                                        jQuery(".topnav").height(),
                                            },
                                            1000
                                            );
                                } else if (jQuery("." + spl[1]).length) {
                                    jQuery("body,html").animate(
                                            {
                                                scrollTop:
                                                        jQuery("." + spl[1]).offset().top -
                                                        jQuery(".topnav").height(),
                                            },
                                            1000
                                            );
                                }
                            }
                        }
                    }
                });
            });
        }
        if (jQuery("#table-old-product").length) {
            jQuery("#table-old-product").DataTable({
                responsive: true,
                sort: false,
            });
        }
        if (jQuery(".js-search-sp").length) {
            jQuery(".js-search-sp").on("click", function () {
                jQuery(".mobile-menu-toggler").trigger("click");
                jQuery("#input-searchsp").focus();
            });
        }
        if (jQuery("input[name='lead_csrf_token']").length) {
            var $csrfToken = jQuery("input[name='lead_csrf_token']").val();
            var csrfInput = `<input type="hidden" name="lead_csrf" value="${$csrfToken}">`;

            var form = jQuery("form[name='lead-form']");
            form.append(csrfInput);
            //            var currentDomain = window.location.protocol + "//" + window.location.host;
            //            var actionUrl = currentDomain + "/create-lead";
            form.attr("action", "/create-lead");
        }

        //    jQuery('body').on('contextmenu', 'img', function (e) {
        //        return false;
        //    })

        if (jQuery(".custom-file-input").length) {
//            var $default = jQuery(".custom-file-input + .custom-file-label").text();
            jQuery(".custom-file-input").change(function () {
                var parent = jQuery(this).parent();
                var files = jQuery(this)[0].files;
                var label =  parent.find(".custom-file-label");
                if (files.length) {
                    for (var $i = 0; $i < files.length; $i++) {
                        var filetype = files[$i].type;
                        if (files[$i].size > 10 * 1024 * 1024) {
                            jQuery(this).val("");
                            label.addClass("text-red-500");
                            return false;
                        }
                    }
                    label.removeClass("text-red-500");
                    if (files.length == 1) {
                        label.text(files[0].name);
                    }else{
                          label.text('Đã chọn '+files.length+' tệp');
                    }
                }
            });
        }
        if (jQuery(".footer-page .nav-link").length) {
            jQuery(".footer-page .nav-link").each(function () {
                var $this = jQuery(this);
                $this.click(function () {
                    //                    location.href=$this.attr('href');
                    var hashValue = $this.attr("href").split("#");
                    if (hashValue.length == 2) {
                        var $hash = "#" + hashValue[1];
                        var $class = "." + hashValue[1];
                        if (jQuery($hash).length) {
                            jQuery("body,html").animate(
                                    {scrollTop: jQuery($hash).offset().top},
                                    1000
                                    );
                        } else if (jQuery($class).length) {
                            jQuery("body,html").animate(
                                    {scrollTop: jQuery($class).offset().top},
                                    1000
                                    );
                        }
                    }

                    //                    window.location.reload();
                });
            });
        }
        if (jQuery(".selectpicker").length) {
            jQuery(".selectpicker").selectpicker("refresh");
        }
        if (jQuery(".lightgallery").length) {
            jQuery(".lightgallery").lightGallery();
        }

        if (
                jQuery(".topnav").length &&
                jQuery(".topnav .navbar-nav .nav-item.active").length
                ) {
            var _parents = jQuery(".topnav .navbar-nav .nav-item.active").parents(
                    ".nav-item"
                    );
            _parents.addClass("active");
        }
        if (jQuery(".lppage-filter-list li").length) {
            jQuery(".lppage-filter-list li").on("click", function (e) {
                var defaultValues = $(this)
                        .parents(".attributes-list-product")
                        .find('[name="attributes-default"]')
                        .val();
                var listItem = [];
                let atr = [jQuery(this).attr("data-value")];
                let level = jQuery(this).attr("data-level");
                if (level > 1) {
                    atr = [];
                    for (let index = 1; index <= parseInt(level); index++) {
                        let item = "";
                        if (index == level) {
                            item = jQuery(this).attr("data-value");
                        } else {
                            item = jQuery(this)
                                    .parents(".lppage-single-container")
                                    .find(`.lppage-attr-level-${index} li.active`)
                                    .attr("data-value");
                        }
                        atr.push(item);
                    }
                }
                let value = "";
                try {
                    defaultValues = JSON.parse(defaultValues)
                            ? JSON.parse(defaultValues)
                            : [];
                    let convert = JSON.parse(jQuery(this).attr("data-child"));
                    value = filterData(convert, atr);
                } catch (error) {
                }

                let atrlev = $(this)
                        .parents(".lppage-single-container")
                        .find(
                                `.lppage-filters-container.lppage-attr-level-${parseInt(level) + 1}`
                                );
                jQuery(this)
                        .parents(".lppage-single-container")
                        .find(`.lppage-attr-level-${level}`)
                        .find("li")
                        .each(function (index) {
                            jQuery(this).removeClass("active");
                        });
                jQuery(this).addClass("active");
                if (atrlev) {
                    var firstElement = null;
                    let active = false;
                    var listItem = [];
                    atrlev.find("li").each(function () {
                        let valueAttr = jQuery(this).attr("data-value");
                        var _listItem = listItem;
                        _listItem.push(valueAttr);
                        if (value.includes(valueAttr)) {
                            if (active == false) {
                                firstElement = jQuery(this);
                                jQuery(this).addClass("active");
                                active = true;
                            }
                            jQuery(this).removeClass("d-none");
                        } else
                            jQuery(this).addClass("d-none");
                    });
                    if (firstElement) {
                        jQuery(firstElement).trigger("click");
                    } else {
                        atr = atr.map((item) => item.trim());
                        atrString = atr.join(" - ");
                        var parent = jQuery(this).closest(".product-config-sub");
                        var productName = parent.find(".product-name").text().trim();
                        parent.find("form .product").val(productName + " - " + atrString);
                    }
                    var listItem = [];
                    jQuery(this)
                            .parents(".lppage-single-container")
                            .find(".lppage-filters-container:not(.has-price) li.active")
                            .each(function (index) {
                                var item = jQuery(this).attr("data-value");
                                listItem.push(item);
                            });

                    jQuery(this)
                            .parents(".lppage-single-container")
                            .find(".has-price li")
                            .each(function (index) {
                                let item = jQuery(this).attr("data-value");
                                var _listItem = [...listItem];
                                _listItem.push(item);
                                (defaultValues ? defaultValues : []).forEach((element) => {
                                    let attributeset = element.attributeset;
                                    if (attributeset) {
                                        let attributesets = getValueArray(
                                                JSON.parse(attributeset) ? JSON.parse(attributeset) : null
                                                );
                                        let isEqual = _listItem
                                                .sort()
                                                .every(
                                                        (value, index) => value === attributesets.sort()[index]
                                                );
                                        if (isEqual) {
                                            jQuery(this)
                                                    .find(".price")
                                                    .each(function () {
                                                        jQuery(this).text(element.price);
                                                    });
                                        }
                                    }
                                });
                            });
                }
            });
        }

        if (jQuery("[data-trigger]").length) {
            jQuery("[data-trigger]").each(function () {
                var $trigger = jQuery(this).data("trigger");
                jQuery(this).trigger($trigger);
            });
            if (jQuery(".selectpicker").length) {
                jQuery(".selectpicker").selectpicker("refresh");
            }
        }
    },

    initSlide: function () {
        if (jQuery(".swiper-container").length) {
            if (jQuery(".swiper-container.gallery-thumbs").length) {
                var $this = jQuery(".swiper-container.gallery-thumbs");
                var $option = {
                    // Optional parameters
                    loop: true,
                    speed: 1200,
                    parallax: true,
                    // If we need pagination
                    pagination: {
                        el: $this.find(".swiper-pagination"),
                        clickable: true
                    },
                    // Navigation arrows
                    navigation: {
                        nextEl: $this.find(".swiper-button-next"),
                        prevEl: $this.find(".swiper-button-prev")
                    },
                    // And if we need scrollbar
                    scrollbar: {
                        el: $this.find(".swiper-scrollbar")
                    }
                };
                if ($this.data("loop")) {
                    $option.loop = $this.data("loop");
                }
                if ($this.data("space-between")) {
                    $option.spaceBetween = $this.data("space-between");
                }
                if ($this.data("slides-per-view")) {
                    $option.slidesPerView = $this.data("slides-per-view");
                }
                if ($this.data("next-el")) {
                    $option.navigation.nextEl = $this
                            .parent()
                            .find($this.data("next-el"));
                }
                if ($this.data("prev-el")) {
                    $option.navigation.prevEl = $this
                            .parent()
                            .find($this.data("prev-el"));
                }
                if ($this.data("breakpoints")) {
                    $option.breakpoints = $this.data("breakpoints");
                }
                var galleryThumbs = new Swiper($this, $option);
                if (jQuery(".swiper-container.gallery-top").length) {
                    var $this = jQuery(".swiper-container.gallery-top");
                    var $option = {
                        // Optional parameters
                        loop: true,
                        speed: 1200,
                        parallax: true,
                        // If we need pagination
                        pagination: {
                            el: $this.find(".swiper-pagination"),
                            clickable: true,
                        },
                        // Navigation arrows
                        navigation: {
                            nextEl: $this.find(".swiper-button-next"),
                            prevEl: $this.find(".swiper-button-prev"),
                        },
                        // And if we need scrollbar
                        scrollbar: {
                            el: $this.find(".swiper-scrollbar"),
                        },
                    };
                    if ($this.data("loop")) {
                        $option.loop = $this.data("loop");
                    }
                    if ($this.data("space-between")) {
                        $option.spaceBetween = $this.data("space-between");
                    }
                    if ($this.data("slides-per-view")) {
                        $option.slidesPerView = $this.data("slides-per-view");
                    }
                    if ($this.data("next-el")) {
                        $option.navigation.nextEl = $this
                                .parent()
                                .find($this.data("next-el"));
                    }
                    if ($this.data("prev-el")) {
                        $option.navigation.prevEl = $this
                                .parent()
                                .find($this.data("prev-el"));
                    }
                    if ($this.data("breakpoints")) {
                        $option.breakpoints = $this.data("breakpoints");
                    }
                    $option.thumbs = {
                        swiper: galleryThumbs
                    };
                    var galleryTop = new Swiper($this, $option);
                }
            }
            jQuery(".swiper-container").each(function () {
                var $this = jQuery(this);
                if (
                        !$this.hasClass("gallery-thumbs") &&
                        !$this.hasClass("gallery-top")
                        ) {
                    var $option = {
                        // Optional parameters
                        //                        loop: true,
                        speed: 1200,
                        parallax: true,
                        // If we need pagination
                        pagination: {
                            el: $this.find(".swiper-pagination"),
                            clickable: true,
                        },
                        // Navigation arrows
                        navigation: {
                            nextEl: $this.find(".swiper-button-next"),
                            prevEl: $this.find(".swiper-button-prev"),
                        },
                        // And if we need scrollbar
                        scrollbar: {
                            el: $this.find(".swiper-scrollbar"),
                        },
                    };
                    if ($this.data("loop")) {
                        $option.loop = $this.data("loop");
                    }
                    if ($this.data("swiper-autoplay")) {
                        $option.autoplay = true;
//                        $option.autoplay = $this.data("swiper-autoplay");
                    }
                    if ($this.data("space-between")) {
                        $option.spaceBetween = $this.data("space-between");
                    }
                    if ($this.data("slides-per-view")) {
                        $option.slidesPerView = $this.data("slides-per-view");
                    } else {
                        $option.slidesPerView = 1;
                    }
                    if ($this.data("next-el")) {
                        $option.navigation.nextEl = $this
                                .parent()
                                .find($this.data("next-el"));
                    }
                    if ($this.data("prev-el")) {
                        $option.navigation.prevEl = $this
                                .parent()
                                .find($this.data("prev-el"));
                    }
                    if ($this.data("breakpoints")) {
                        $option.breakpoints = $this.data("breakpoints");
                    }
                    new Swiper($this, $option);
                }
            });
        }
    },
    hideModal: function (element) {
        var modal = jQuery(element).parents('.modal');
        if (modal.length) {
            modal.fadeOut(500);
        }
    },
    CountDown: function () {
        if (jQuery(".countdown-section").length) {
            jQuery(".countdown-section").each(function () {
                var container = jQuery(this);
                const selectDay = container.find(".day");
                const selectHour = container.find(".hour");
                const selectMinute = container.find(".minute");
                const selectSecound = container.find(".second");
                if (selectDay && selectHour && selectMinute && selectSecound) {
                    let showDate = "";
                    let showHour = "";
                    let showMinute = "";
                    let showSecound = "";
                    // count Down
                    const provideDate = new Date(container.data("date"));
                    // format date
                    const year = provideDate.getFullYear();
                    const month = provideDate.getMonth();
                    const date = provideDate.getDate();
                    const hours = provideDate.getHours();
                    const minutes = provideDate.getMinutes();
                    const seconds = provideDate.getSeconds();

                    // date calculation logic
                    const _seconds = 1000;
                    const _minutes = _seconds * 60;
                    const _hours = _minutes * 60;
                    const _date = _hours * 24;
                    const timer = setInterval(() => {
                        const now = new Date();
                        const distance =
                                new Date(year, month, date, hours, minutes, seconds).getTime() -
                                now.getTime();
                        if (distance < 0) {
                            clearInterval(timer);
                            return;
                        }
                        showDate = Math.floor(distance / _date);
                        showMinute = Math.floor((distance % _hours) / _minutes);
                        showHour = Math.floor((distance % _date) / _hours);
                        showSecound = Math.floor((distance % _minutes) / _seconds);
                        selectDay.text(showDate < 10 ? `0${showDate}` : showDate);
                        selectHour.text(showHour < 10 ? `0${showHour}` : showHour);
                        selectMinute.text(showMinute < 10 ? `0${showMinute}` : showMinute);
                        selectSecound.text(
                                showSecound < 10 ? `0${showSecound}` : showSecound
                                );
                    }, 1000);
                }
            });
        }
    },
    setCookie: function (cname, cvalue, min) {
        var d = new Date();
        d.setTime(d.getTime() + min * 60 * 1000);
        var expires = "expires=" + d.toUTCString();
        document.cookie = cname + "=" + cvalue + "; " + expires + "; path=/";
    },
    getCookie: function (cname) {
        var name = cname + "=";
        var ca = document.cookie.split(";");
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) === " ")
                c = c.substring(1);
            if (c.indexOf(name) === 0)
                return c.substring(name.length, c.length);
        }
        return "";
    },

    initStatistic: function () {
        if (typeof ssId == "string" && ssId) {
            var keys = ["utm_source", "utm_campaign", "utm_medium", "utm_content"];
            var pairs = window.location.search.substring(1).split("&"),
                    obj = {},
                    pair,
                    i;

            for (i in pairs) {
                if (pairs[i] === "")
                    continue;

                pair = pairs[i].split("=");
                if (keys.includes(decodeURIComponent(pair[0]))) {
                    App.setCookie(
                            decodeURIComponent(pair[0]),
                            decodeURIComponent(pair[1]),
                            15
                            );
                    obj[decodeURIComponent(pair[0])] = decodeURIComponent(pair[1]);
                }
            }
            for (i in keys) {
                var key = keys[i];
                if (typeof obj[key] === "undefined") {
                    obj[key] = App.getCookie(key);
                }
            }
            obj["ssId"] = ssId;
            obj["uri"] = location.origin + location.pathname;
            obj["pathname"] = location.pathname;
            obj["uriTitle"] = document.title;

            jQuery.ajax({
                type: "POST",
                url: "/statistic",
                data: obj,
                success: function (data) {
//                    console.log("data", data);
                },
            });
        }
    },
    redirect: function (element) {
        var $this = jQuery(element);
        var url = $this.data('url');
        if (url) {
            window.location.href = url;
        }
    },
    updateClock: function () {
        if (typeof (moment) != 'undefined') {
            const now = moment();
            var locale = jQuery('html').attr('lang');
            if (!locale) {
                locale = 'vi';
            }
            moment.locale(locale); // sử dụng tiếng Việt
            // Lấy thứ theo ngôn ngữ rồi viết hoa chữ cái đầu
            const weekday = now.format('dddd'); // vd: "thứ sáu"
            const weekdayCap = weekday.charAt(0).toUpperCase() + weekday.slice(1);

            const formatted = `${weekdayCap}, ${now.format('DD/MM/YYYY HH:mm:ss')}`;
            jQuery('#clock-realtime').html(formatted);
        }
    },
    initSlideAfter: function () {
        if (jQuery("[data-class='swiper-container']").length) {
            jQuery("[data-class='swiper-container']").each(function () {
                var $this = jQuery(this);
                var $moreClass = $this.data("class");
                $this.addClass($moreClass);
                $this.removeAttr('data-class');

                setTimeout(function () {
                    App.initSlide();
                    $this.find('.loading').remove();
                }, 300); // 15 phút

            });
        }
    },
    initTab: function () {
        if (jQuery('.tab-tailwind-panel').length) {
            jQuery('.tab-tailwind-panel').each(function () {
                var $this = jQuery(this);
                var activeClass = $this.data('active-class');
                var parent = $this.parents('.tab-container');
                $this.find('li').click(function () {
                    var _this = jQuery(this);

                    $this.find('span.cursor-pointer').removeClass(activeClass).addClass('opacity-50');
                    _this.find('span.cursor-pointer').addClass(activeClass).removeClass('opacity-50');
                    if (_this.data('click')) {
                        var fn = jQuery(this).data("click");
                        eval(fn);
                    }
                    var target = parent.find('.tab-panel-container .tab-pabel-content' + _this.data('target'));
                    if (target.length) {
                        parent.find('.tab-panel-container  .tab-pabel-content').fadeOut(0);
                        target.fadeIn(300);
                    }
                });
            });
        }
    },
    isInViewport: function ($el) {
        const elementTop = $el.offset().top;
        const elementBottom = elementTop + $el.outerHeight();
        const viewportTop = jQuery(window).scrollTop();
        const viewportBottom = viewportTop + jQuery(window).height();
        const visibleHeight = Math.min(elementBottom, viewportBottom) - Math.max(elementTop, viewportTop);
        const visibilityRatio = visibleHeight / $el.outerHeight();
        return visibilityRatio >= 0.5; // ít nhất 50% hiển thị
    },
    playYoutube: function () {
        var $list = jQuery('.youtube-list');
        if ($list.length) {
            $list.find('.youtube-item').click(function () {
                var $item = jQuery(this);
                const videoId = $item.data('id');
                const title = $item.data('title');
                $list.find('.play-button').removeClass('playing');
                $item.find('.play-button').addClass('playing');
                $list.find('.main-title').text(title);
                $list.find('.main-iframe').attr('src', `https://www.youtube-nocookie.com/embed/${videoId}?autoplay=1`);
            });
            jQuery(window).on('scroll resize', function () {
                const $iframe = $list.find('.main-iframe');
                const src = $iframe.attr('src');
                const hasAutoplay = src.includes('autoplay=1');

//                if (App.isInViewport($iframe)) {
//                    if (!hasAutoplay) {
//                        const newSrc = src.includes('?') ? src + '&autoplay=1&mute=1' : src + '?autoplay=1&mute=1';
//                        $iframe.attr('src', newSrc);
//                    }
//                } else {
//                    if (hasAutoplay) {
//                        const cleanSrc = src.replace('&autoplay=1', '').replace('?autoplay=1', '');
//                        $iframe.attr('src', cleanSrc);
//                    }
//                }
            });
        }
    },
    lightBox: function () {
        if (jQuery('.postphotosingle').length) {
            const $lightbox = jQuery('.postphotosingle #lightbox');
            const $lightboxImg = jQuery('.postphotosingle .lightboxImg');
            const $thumbnails = jQuery('.postphotosingle .thumbnail-active img');
            let currentIndex = 0;

            const images = $thumbnails.map(function () {
                return jQuery(this).attr('src');
            }).get();
            // Mở lightbox
            $thumbnails.on('click', function () {
                currentIndex = $thumbnails.index(this);
                $lightboxImg.attr('src', images[currentIndex]);
                $lightbox.removeClass('hidden hide').addClass('show');
                setTimeout(() => {
                    jQuery('body').css({'overflow': 'hidden'});
                    $lightboxImg.removeClass('hide').addClass('show');
                }, 100);
            });

            // Nút đóng
            $lightbox.find('.closeBtn').on('click', function () {
                jQuery('body').css({'overflow': 'auto'});
                $lightboxImg.removeClass('show').addClass('hide');
                $lightbox.removeClass('show').addClass('hide');
                setTimeout(() => $lightbox.addClass('hidden'), 300);
            });

            // Nút prev / next
            $lightbox.find('.prevBtn').on('click', function () {
                currentIndex = (currentIndex - 1 + images.length) % images.length;
                $lightboxImg.removeClass('show').addClass('hide');
                $lightboxImg.attr('src', images[currentIndex]);
                $lightboxImg.removeClass('hide').addClass('show');
            });

            $lightbox.find('.nextBtn').on('click', function () {
                currentIndex = (currentIndex + 1) % images.length;
                $lightboxImg.removeClass('show').addClass('hide');
                $lightboxImg.attr('src', images[currentIndex]);
                $lightboxImg.removeClass('hide').addClass('show');
            });

            // ESC / mũi tên
            jQuery(document).on('keydown', function (e) {
                if (e.key === 'Escape')
                    $lightbox.find('.closeBtn').click();
                if (e.key === 'ArrowLeft')
                    $lightbox.find('.prevBtn').click();
                if (e.key === 'ArrowRight')
                    $lightbox.find('.nextBtn').click();
            });

            // Click ra ngoài ảnh để đóng
            $lightbox.on('click', function (e) {
                if (e.target.id === 'lightbox') {
                    $lightbox.find('.closeBtn').click();
                }
            });
        }
    },
    initFanpage: function () {
        if (jQuery('#fb-container').length) {
            setTimeout(function () {
                // Thêm thẻ SDK
                const fbScript = document.createElement('script');
                fbScript.async = true;
                fbScript.defer = true;
                fbScript.crossOrigin = "anonymous";
                fbScript.src = "https://connect.facebook.net/vi_VN/sdk.js#xfbml=1&version=v23.0&appId=1136944690388135";
                document.body.appendChild(fbScript);

                var fanpage = jQuery('#fb-container').data('href');
                jQuery('#fb-container').html(`<div class="fb-page" data-href="${fanpage}" data-tabs="timeline" data-width="405" data-height="250" data-small-header="false" data-adapt-container-width="true" data-hide-cover="false" data-show-facepile="true"></div>`);
            }, 2000); // 1 giây
        }
    },
    updateFontAndContract: function (fontPercent, bgLevel) {
        const $article = jQuery('.article-detail');
        if (fontPercent) {
            $article.find('.content-wysiwyg').css('font-size', fontPercent + '%');
            localStorage.setItem('fontPercent', fontPercent);
        }
        if (bgLevel) {
            const color = `rgb(${bgLevel}, ${bgLevel}, ${bgLevel})`;
            $article.css('background-color', color);
            localStorage.setItem('bgLevel', bgLevel);
        }

    },
    changeFontSize: function (type = 'decrease') {
        var fontPercent = parseInt(localStorage.getItem('fontPercent')) || 100;
        if (type == 'decrease') {
            fontPercent = Math.max(fontPercent - 10, 50);
        } else if (type == 'increase') {
            fontPercent = Math.min(fontPercent + 10, 200);
        }
        App.updateFontAndContract(fontPercent, null);
    },
    changeContract: function (type = 'decrease') {
        var bgLevel = parseInt(localStorage.getItem('bgLevel')) || 255;
        if (type == 'decrease') {
            bgLevel = Math.max(bgLevel - 15, 175);
        } else if (type == 'increase') {
            bgLevel = Math.min(bgLevel + 15, 255);
        }
        App.updateFontAndContract(null, bgLevel);
    },
    playAudio: function (element) {
        var $audio = jQuery('#audioPlayer');
        var $this = jQuery(element);
        if ($audio[0].paused) {
            $audio[0].play();
            $this.addClass('playing');
        } else {
            $audio[0].pause();
            $this.removeClass('playing');
        }

    },
    sentences: [],
    reading: 0,
    readContent: function (element) {
        if(typeof(responsiveVoice)=='undefined'){
            return false;
        }
        var $this = jQuery(element);
        if (App.reading == 1) {
            $this.removeClass('playing');
            App.reading = 2;
            responsiveVoice.pause();
            return true;
        }
        if (App.reading == 2) {
            App.reading = 1;
            $this.addClass('playing');
            responsiveVoice.resume();
            return true;
        }

        var postSingle = $this.closest('.post.single');
        var title = postSingle.find('.headline').text();
        var excerpt = postSingle.find('.content-wysiwyg.post-excerpt').text();
        var content = postSingle.find('.content.content-wysiwyg').text();
        let index = 0;
        App.sentences = [title, excerpt, content];

        if (index < App.sentences.length) {
            $this.addClass('playing');
            App.reading = 1;
            App.speakNext(index);
        }
//        responsiveVoice.speak(title, 'Vietnamese Female');
//        responsiveVoice.speak(excerpt, 'Vietnamese Female');
//        responsiveVoice.speak(content,'Vietnamese Female');
    },
    speakNext: function (index) {
        if (typeof (App.sentences[index]) != 'undefined') {
            responsiveVoice.speak(App.sentences[index], "Vietnamese Female", {
                onend: () => {
                    App.speakNext(index + 1);
                }
            });
        } else {
            $this.removeClass('playing');
            App.reading = 0;
        }
    }

};

jQuery(document).ready(function (e) {
    App.datePicker();
    App.initCss();
    App.initEvent();
    App.initSlide();
    App.CountDown();
    App.initStatistic();
    App.updateClock();
    App.initTab();
    App.playYoutube();
    App.lightBox();
    setInterval(App.updateClock, 1000);
    setInterval(function () {
        App.initStatistic();
    }, 900000); // 15 phút
    App.initFanpage();
    var fontPercent = parseInt(localStorage.getItem('fontPercent')) || 100;
    var bgLevel = parseInt(localStorage.getItem('bgLevel')) || 255;
    App.updateFontAndContract(fontPercent, bgLevel);
});

