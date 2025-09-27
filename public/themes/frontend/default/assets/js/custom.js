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
                                scrollTop: jQuery($hash).offset().top - topnavHeight,
                            },
                            1000
                            );
                } else if (jQuery($class).length) {
                    jQuery("body,html").animate(
                            {
                                scrollTop: jQuery($class).offset().top - topnavHeight,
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
            console.log('xxx');
            var $default = jQuery(".custom-file-label").text();
            jQuery(".custom-file-input").change(function () {
                var parent = jQuery(this).parent();
                var files = jQuery(this)[0].files;
                if (files.length) {
                    for (var $i = 0; $i < files.length; $i++) {
                        var filetype = files[$i].type;
                        if (files[$i].size > 10 * 1024 * 1024) {
                            jQuery(this).val("");
                            parent.find(".custom-file-label").addClass("error");
                            return false;
                        }
                    }
                    parent.find(".custom-file-label").removeClass("error");
                    if (files.length == 1) {
                        parent.find(".custom-file-label").text(files[0].name);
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
    changeQtyCart: function ($this, $type) {
        var $_this = jQuery($this),
                $parent = $_this.parents("tr"),
                $input = $parent.find("input.qty-input"),
                $qty = $input.val();
        var $_qty = parseInt($qty.replace(/(?!^-)\D/g, ""));
        if ($type == "plus") {
            $_qty++;
        }
        if ($type == "minus") {
            if ($_qty <= 1) {
                $_qty = 0;
            } else {
                $_qty--;
            }
        }
        $input.val($_qty);
        App.updateCartTotal();
    },
    changeQty: function ($target) {
        var $data = jQuery($target).val();
        if ($data != "") {
            var $val = parseFloat($data.replace(/(?!^-)\D/g, ""));
            if (isNaN($val)) {
                $val = "";
            }
            if ($val != "" && $val >= 1000) {
                $val = $val.toLocaleString("en-US");
            }
            if ($val < 0) {
                $val = 0;
            }
        } else {
            $val = 0;
        }
        jQuery($target).val($val);
        App.changeQtyCart($target, "");
    },
    updateCartTotal: function () {
        var $etable = jQuery(".table-cart");
        if ($etable.length) {
            if (jQuery(".table-cart .subtotal-price").length) {
                var $total = 0;
                jQuery(".table-cart .subtotal-price").each(function () {
                    var $_this = jQuery(this),
                            $parent = $_this.parents("tr"),
                            $input = $parent.find("input.qty-input");
                    var $qty = $input.val();
                    var $_qty = parseInt($qty.replace(/(?!^-)\D/g, "")),
                            $price = $_this.data("price"),
                            subtotal = $price * $_qty;
                    $total += subtotal;

                    $_this.text(subtotal.toLocaleString("Vi"));
                });

                jQuery(".table-totals .subcart-total").text(
                        $total.toLocaleString("Vi")
                        );
                if (jQuery(".discount-total").length) {
                    $total -= parseFloat(jQuery(".discount-total").data("discount"));
                }
                if (jQuery(".shippingfee").length) {
                    $total += parseFloat(jQuery(".shippingfee").data("price"));
                }
                jQuery(".table-totals .cart-total").text($total.toLocaleString("Vi"));
            }
        } else if (jQuery(".table-mini-cart").length) {
            var $total = parseFloat(
                    jQuery(".table-mini-cart").find(".subcart-total").data("price")
                    );
            if (jQuery(".discount-total").length) {
                $total -= parseFloat(jQuery(".discount-total").data("discount"));
            }
            if (jQuery('[name="customDiscount"]').length) {
                var $customDiscount = jQuery('[name="customDiscount"]').val();
                var customDiscount = parseInt($customDiscount.replace(/(?!^-)\D/g, ""));
                if (customDiscount) {
                    $total -= customDiscount;
                    jQuery(".discount-custom").text(customDiscount.toLocaleString("Vi"));
                }
            }
            if (jQuery(".shippingfee").length) {
                $total += parseFloat(jQuery(".shippingfee").data("price"));
            }
            jQuery(".table-mini-cart .cart-total").text($total.toLocaleString("Vi"));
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
                        swiper: galleryThumbs,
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
                        $option.autoplay = $this.data("swiper-autoplay");
                        $option.autoplay = $this.data("swiper-autoplay");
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
    ScreenPreview: function (e) {
        if (
                jQuery("body").find(".header-page").hasClass("hidden") &&
                jQuery("body").find(".footer-page").hasClass("hidden")
                ) {
            jQuery("body").find(".header-page").removeClass("hidden");
            jQuery("body").find(".footer-page").removeClass("hidden");
            jQuery("body").find(".btn-hiddenHeader i").removeClass("rotate");
        } else {
            jQuery("body").find(".header-page").addClass("hidden");
            jQuery("body").find(".footer-page").addClass("hidden");
            jQuery("body").find(".btn-hiddenHeader i").addClass("rotate");
        }
    },
    hideModal: function (element) {
        var modal = jQuery(element).parents('.modal');
        if (modal.length) {
            modal.fadeOut(500);
        }
    },
    tabSwitch: function (element) {
        var i, tabcontent, tablinks;
        var $this = jQuery(element);
        var parent = $this.parents('.tab-wrapper');
        parent.find(".tabcontent").addClass('hidden');
        parent.find(".tablinks").removeClass('active');
        $this.addClass('active');
        parent.find(".tabcontent" + $this.data('target')).removeClass('hidden');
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
    searchProducts: function () {
        var timer;
        jQuery("input.product-search").keyup(function () {
            var $this = jQuery(this);
            var $value = jQuery.trim(jQuery(this).val());
            var url = jQuery(this).data("url");
            var categoryInput = jQuery(this)
                    .parents("form")
                    .find('[name="category"]');
            var category = categoryInput.length ? categoryInput.val() : "";
            if ($value.length > 2) {
                if (timer) {
                    clearTimeout(timer);
                }
                timer = setTimeout(function () {
                    jQuery.ajax({
                        method: "POST",
                        url: url,
                        data: {search: $value, category},
                        success: function (result) {
                            var list = $this
                                    .parents(".autocomplete-container")
                                    .find(".autocomplete-list");
                            var html = "";
                            var $length = result.products.length;
                            if ($length) {
                                for (var i = 0; i < $length; i++) {
                                    var $hasSaleprice = !!(
                                            result.products[i].saleprice &&
                                            result.products[i].price &&
                                            result.products[i].saleprice != result.products[i].price
                                            );
                                    html +=
                                            '<li><a href="' +
                                            result.products[i].link +
                                            '" title="' +
                                            result.products[i].name +
                                            '" class="d-flex">';
                                    if (result.products[i].image.length) {
                                        html +=
                                                '<img src="' +
                                                result.products[i].image +
                                                '" alt="' +
                                                result.products[i].name +
                                                '" class="img-prev img-fluid"/>';
                                    }

                                    html +=
                                            '<div class="flex-grow-1"><h4 class="productname">' +
                                            result.products[i].name +
                                            "</h4>";
                                    html += '<div class="price-box">';
                                    if ($hasSaleprice) {
                                        html +=
                                                '<span class="old-price">' +
                                                result.products[i].price +
                                                '</span><span class="product-price">' +
                                                result.products[i].saleprice +
                                                "</span>";
                                    } else {
                                        html +=
                                                '<span class="product-price">' +
                                                result.products[i].price +
                                                "</span>";
                                    }

                                    html += "</div></div></a></li>";
                                }
                            }
                            list.html(html).removeClass("d-none");
                        },
                        failure: function () {
                            console.log("Sorry something went wrong.");
                        },
                    });
                    //                    $.post("remote.php", {'partial': this.value}, function (data) {
                    //                        $("#gen_results").html(data);
                    //                    });
                }, 500);
            }
        });
    },
    checkShippingFee: function () {
        var shippingMethod = jQuery('[name="shippingMethod"]:checked');
        var eForm = shippingMethod.closest("form");
        var eCity = eForm.find("#list-city");
        var eDistrict = eForm.find("#list-district");
        var eSubmit = eForm.find('[name="submit"]');
        var eShippingfee = eForm.find(".shippingfee");

        if (shippingMethod.length) {
            var $sid = shippingMethod.val();
            var url = shippingMethod.data("url");
            jQuery.ajax({
                method: "POST",
                url: url,
                data: {sid: $sid, city: eCity.val(), district: eDistrict.val()},
                success: function (result) {
                    if (result && result.status == 200) {
                        eSubmit.prop("disabled", false);
                        eShippingfee.text(result.price.toLocaleString("Vi"));
                        eShippingfee.data("price", result.price);
                        App.updateCartTotal();
                    } else {
                        App.updateCartTotal();
                        eSubmit.prop("disabled", true);
                    }
                },
                failure: function () {
                    console.log("Sorry something went wrong.");
                },
            });
        }
    },
    applyVoucher: function (element) {
        var $this = jQuery(element);
        var coupon = jQuery('#coupon').val();
        if (coupon.length) {
            var url = $this.attr("formaction");
            jQuery.ajax({
                method: "POST",
                url: url,
                data: {coupon},
                success: function (result) {
                    console.log('result', result);
                    location.reload();
                    if (result && result.status == 200) {

                    } else {

                    }
                },
                failure: function () {
                    console.log("Sorry something went wrong.");
                },
            });
        }
    },
    chooseCity: function ($citySelector, $districtSelector) {
        var city = jQuery($citySelector).val();
        var eDistrict = jQuery($districtSelector);
        if (districts) {
            var html = "";
            if (city) {
                var selected = "";
                for (var i = 0; i < districts.length; i++) {
                    if (districts[i].city == city) {
                        selected = !i ? "selected" : "";
                        html +=
                                '<option value="' +
                                districts[i].value +
                                '" ' +
                                selected +
                                ">" +
                                districts[i].label +
                                "</option>";
                    }
                }
            }
            eDistrict.html(html).selectpicker("refresh");
            eDistrict.trigger("change");
        }
    },
    priceFilter: function () {
        if (jQuery(".price-filter-range").length) {
            jQuery(".price-filter-range").each(function () {
                var $this = jQuery(this);
                var wrapper = $this.closest(".price-range-wrapper");
                var min_price = Math.round(
                        parseInt(wrapper.find(".min_price").val()) / 1000000
                        );
                var max_price = Math.round(
                        parseInt(wrapper.find(".max_price").val()) / 1000000
                        );
                $this.slider({
                    range: true,
                    orientation: "horizontal",
                    min: 0,
                    max: 100,
                    values: [min_price, max_price],
                    step: 1,
                    slide: function (event, ui) {
                        if (ui.values[0] == ui.values[1]) {
                            return false;
                        }

                        wrapper.find(".min_price").val(ui.values[0] * 1000000);
                        wrapper.find(".max_price").val(ui.values[1] * 1000000);
                        wrapper
                                .find(".price_label .from")
                                .text((ui.values[0] * 1000000).toLocaleString("Vi"));
                        wrapper
                                .find(".price_label .to")
                                .text((ui.values[1] * 1000000).toLocaleString("Vi"));
                        //            " - $" + jQuery("#slider-range").slider("values", 1*1000000));
                    },
                });
            });
        }
    },
    loadProductComments: function () {
        if (jQuery(".product-single-tabs .comments-data").length) {
            App.loadComment(jQuery(".product-single-tabs .comments-data"));
        }
        if (jQuery(".post.single .comments-data").length) {
            App.loadComment(jQuery(".post.single .comments-data"));
        }
    },
    loadComment: function (element) {
        var $this = jQuery(element);
        var target = $this.data("target");
        var page = parseInt($this.data("page"));
        var type = $this.data("type");
        if (type == "product") {
            jQuery.ajax({
                method: "POST",
                url: "/get-product-comments",
                data: {target, page},
                success: function (result) {
                    if (page == 1) {
                        $this
                                .parent()
                                .find(".comments-data")
                                .html(result.html ?? "");
                        App.initEvent();
                    } else {
                        $this
                                .parents(".product-reviews-content")
                                .find("> .comment-list")
                                .append(result.html ?? "");
                        var $total = parseInt($this.data("total"));
                        if ($total <= 10 * page) {
                            $this.remove();
                        } else {
                            $this.data("page", page + 1);
                        }
                    }
                },
                failure: function () {
                    console.log("Sorry something went wrong.");
                },
            });
        }
        if (type == "post") {
            jQuery.ajax({
                method: "POST",
                url: "/get-post-comments",
                data: {target, page},
                success: function (result) {
                    if (page == 1) {
                        $this
                                .parent()
                                .find(".comments-data")
                                .html(result.html ?? "");
                        App.initEvent();
                    } else {
                        $this
                                .parents(".post-reviews-content")
                                .find("> .comment-list")
                                .append(result.html ?? "");
                        var $total = parseInt($this.data("total"));
                        if ($total <= 10 * page) {
                            $this.remove();
                        } else {
                            $this.data("page", page + 1);
                        }
                    }
                },
                failure: function () {
                    console.log("Sorry something went wrong.");
                },
            });
        }
    },
    showReply: function (element) {
        var $this = jQuery(element);
        var $target = jQuery($this.data("target"));
        if ($target.length) {
            $target.addClass("show").removeClass('hidden');
            jQuery("body,html").animate(
                    {scrollTop: $target.offset().top - 100},
                    1000
                    );
        }
    },
    sendReply: function (element) {
        var $this = jQuery(element);
        var data = $this.serializeArray();
        jQuery.ajax({
            method: "POST",
            url: "/gui-tra-loi",
            data: data,
            success: function (result) {
                $this[0].reset();
                if (result?.code == 200) {
                    var $cl = $this.parents(".comment-item").find(">.comment-list");
                    console.log("$cl", $cl);
                    if ($cl && result.html) {
                        $cl.append(result.html);
                    }
                } else {
                    alert(result?.msg || "Không thể gửi trả lời, vui lòng thử lại sau");
                    return false;
                }
            },
            failure: function () {
                console.log("Sorry something went wrong.");
            },
        });
        return false;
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
                    console.log("data", data);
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
    changeBlockTemplate: function (element) {
        var $this = jQuery(element);
        var $type = '';
        if ($this.attr('type') == 'radio') {
            if ($this.is(':checked')) {
                $type = $this.val();
                jQuery(".showbyblocktype").hide();
                jQuery(".showbyblocktype.blocktype-" + $type).show();
            }
        } else {
            $type = $this.val();
            jQuery(".showbyblocktype").hide();
            jQuery(".showbyblocktype.blocktype-" + $type).show();
        }

    },
    loadDataTable: function () {
        var $table = $("#table-old-product");
        if ($table.length) {
            $table.DataTable();
        }
    },
    ratingForm: function () {
        if (jQuery('.rating-form .rating-stars > a').length) {
            jQuery('.rating-form .rating-stars > a').click(function (e) {
                var $star = jQuery(this);
                $star.addClass("active").siblings().removeClass("active");
                $star.parent().addClass("selected");
                $star.closest(".rating-form").find("select").val($star.text());
                e.preventDefault();
            });
        }

    },
    chooseAmountToDeposit: function (element) {
        var $this = jQuery(element),
                amount = $this.data('amount'),
                target = jQuery($this.data('target'));
        target.val(amount);

    },
    addToCart: function (btnCart) {
        btnCart = jQuery(btnCart);
        // self.$btnView = self.$wrapper.find(".view-cart");
        // self.$cartMessage = self.$wrapper.find(".cart-message");
        if (!btnCart.hasClass("disabled")) {
            var url = btnCart.data("url");
            var id = btnCart.data("id");
            var attrid = btnCart.data("attrid");
            var qty = 1;
            if (jQuery('#product-count').length) {
                qty = jQuery('#product-count').val();
            }

            jQuery.ajax({
                method: "POST",
                url: url,
                data: {id, qty, attrid},
                success: function (result) {
                    if (result.code === 200) {
                         jQuery("body,html").animate({ scrollTop: 0 }, 1000);
                        jQuery(".mini-cart .mini-cart-content").html(result.shoppingcarthtml);
                        jQuery(".mini-cart .cart-count").html(
                                result.cartTotal > 99 ? "99+" : result.cartTotal
                                );

                        jQuery("body").toggleClass("cart-opened");

                        btnCart.addClass("added-to-cart");
                        // self.$btnView.removeClass("d-none");
                        // self.$cartMessage.removeClass("d-none");
                    } else {
//                        jQuery.toaster({
//                            priority: "danger",
//                            title: "Thông báo",
//                            message: result.msg,
//                        });
                    }
                },
                failure: function () {
                    console.log("Sorry something went wrong.");
                },
            });
        }
    }
};

jQuery(document).ready(function (e) {
    App.datePicker();
    App.initCss();
    App.initEvent();
//    App.initSlide();
    App.ratingForm();
    App.CountDown();
    App.searchProducts();
    App.priceFilter();
    App.loadDataTable();
    App.initStatistic();
    App.loadProductComments();
    setInterval(function () {
        App.initStatistic();
    }, 900000); // 15 phút
});

