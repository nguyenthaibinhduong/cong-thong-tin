var App = {
    setLocalStorage: function (key, value) {
        if (typeof Storage !== "undefined") {
            localStorage.setItem(key, value);
        }
    },
    getLocalStorage: function (key) {
        if (typeof Storage !== "undefined") {
            return localStorage.getItem(key);
        } else {
            return App.getCookie(key);
        }
    },
    initValidate: function () {
        if (jQuery("form.validate").length > 0) {
            var forms = jQuery("form.validate");
            forms.each(function () {
                var form = jQuery(this);
                var inputEmails = form.find("input.validateEmail");
                var types = ["Number", "Email", "Url"];
                var inputElements = form.find("input.required");
                var content = form.find("textarea.required");
                var selectbox = form.find("select.required");
                var radiobox = form.find("input.radrequired");
                jQuery(".btn-submit", form).on("click touchend", function () {
                    var error = 0;
                    if (!App.validatePhone()) {
                        error++;
                    }
                    if (inputElements.length > 0) {
                        inputElements.each(function () {
                            var inputElement = jQuery(this);
                            if (!App.validateElement(inputElement, true)) {
                                error++;
                            }
                        });
                    }
                    if (content.length) {
                        content.each(function () {
                            if (!App.isNotOnlySpace(jQuery(this).val())) {
                                error++;
                                jQuery(this).addClass("error");
                                jQuery(this).parent().find("label.error").remove();
                                jQuery(this)
                                        .parent()
                                        .append(
                                                '<label class="error">' +
                                                applang.invalid_required_field +
                                                "</label>"
                                                );
                            }
                        });
                    }
                    if (radiobox.length) {
                        var groupName = new Array();
                        radiobox.each(function () {
                            var name = jQuery(this).attr("name");
                            if (jQuery.inArray(name, groupName) < 0) {
                                groupName.push(name);
                            }
                        });
                        for (var i = 0; i < groupName.length; i++) {
                            var radBox = jQuery('input[name="' + groupName[i] + '"]');
                            if (!App.validateRadiobox(groupName[i])) {
                                error++;
                                radBox.parents(".wrapper-input").find("label.error").remove();
                                radBox
                                        .parents(".wrapper-input")
                                        .append(
                                                '<label class="error">' +
                                                applang.invalid_required_field +
                                                "</label>"
                                                );
                            } else {
                                radBox.parents(".wrapper-input").remove("label.error");
                            }
                        }
                    }

                    if (selectbox.length) {
                        selectbox.each(function () {
                            if (!App.validateSelectbox(jQuery(this))) {
                                error++;
                            } else {
                                jQuery(this).removeClass("error");
                                jQuery(this).parent().remove("label.error");
                            }
                        });
                    }

                    for (var i = 0; i < types.length; i++) {
                        var inputTypes = form.find("input.validate" + types[i]);
                        if (inputTypes.length > 0) {
                            inputTypes.each(function () {
                                var inputType = jQuery(this);
                                if (jQuery.trim(inputType.val()) !== "") {
                                    if (!App.validateElement(inputType, false, types[i])) {
                                        error++;
                                    }
                                }
                            });
                        }
                    }

                    if (error > 0) {
                        return false;
                    }
                });
                for (var i = 0; i < types.length; i++) {
                    var inputTypes = form.find("input.validate" + types[i]);
                    if (inputTypes.length > 0) {
                        inputTypes.each(function () {
                            var inputType = jQuery(this);
                            var error = 0;
                            inputType.keyup(function () {
                                if (inputType.val().length > 0) {
                                    if (!App.validateElement(inputType, false, types[i])) {
                                        error++;
                                    }
                                }
                            });
                            if (error > 0) {
                                return false;
                            }
                        });
                    }
                }
                if (selectbox.length) {
                    var error = 0;
                    selectbox.change(function () {
                        if (!App.validateSelectbox(jQuery(this))) {
                            error++;
                        } else {
                            error = 0;
                            jQuery(this).removeClass("error");
                            jQuery(this).parent().find("label.error").remove();
                        }
                    });
                    if (error > 0) {
                        return false;
                    }
                }
                if (radiobox.length) {
                    var error = 0;
                    radiobox.change(function () {
                        if (!App.validateRadiobox(jQuery(this).attr("name"))) {
                            error++;
                            jQuery(this)
                                    .parents(".wrapper-input")
                                    .find("label.error")
                                    .remove();
                            jQuery(this)
                                    .parents(".wrapper-input")
                                    .append(
                                            '<label class="error">' +
                                            applang.invalid_required_field +
                                            "</label>"
                                            );
                        } else {
                            jQuery(this)
                                    .parents(".wrapper-input")
                                    .find("label.error")
                                    .remove();
                        }
                    });
                }
                inputElements.each(function () {
                    var inputElement = jQuery(this);
                    var error = 0;
                    inputElement.keyup(function () {
                        if (!App.validateElement(inputElement, true)) {
                            error++;
                        }
                    });
                    if (error > 0) {
                        return false;
                    }
                });
                content.each(function () {
                    var inputElement = jQuery(this);
                    var error = 0;
                    inputElement.keyup(function () {
                        if (!App.validateElement(inputElement, true)) {
                            error++;
                        }
                    });
                    if (error > 0) {
                        return false;
                    }
                });
            });
        }
    },
    isNotOnlySpace: function (sString) {
        return /\S/.test(sString);
    },
    validateSelectbox: function (selectBoxElement) {
        selectBoxElement.parent().find("div.tooltip").remove();
        if (jQuery.trim(selectBoxElement.val()) === "") {
            selectBoxElement.addClass("error");
            selectBoxElement
                    .parent()
                    .append(
                            '<div class="tooltip in bottom" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner">' +
                            applang.invalid_required_field +
                            "</div></div>"
                            );
            return false;
        }
        return true;
    },
    validateRadiobox: function (radioBoxName) {
        var radioBox = jQuery('input[name="' + radioBoxName + '"]');
        var check = 0;
        radioBox.each(function () {
            if (jQuery(this).is(":checked")) {
                check = 1;
            }
        });
        return check;
    },
    isEmail: function (val) {
        var regEmail =
                /^((([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+(\.([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+)*)|((\x22)((((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(([\x01-\x08\x0b\x0c\x0e-\x1f\x7f]|\x21|[\x23-\x5b]|[\x5d-\x7e]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(\\([\x01-\x09\x0b\x0c\x0d-\x7f]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))))*(((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(\x22)))@((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)+(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))$/i;
        return regEmail.test(val);
    },
    isUrl: function (val) {
        var regUrl =
                /(http|https|ftp|mailto):\/\/([\w-]+\.)+[\w-]+(\/[\w- .\/?%&=]*)?/;
        return regUrl.test(val);
    },
    validateElement: function (inputElement, required, type, minlength) {
        if (!type) {
            type = "";
        }
        inputElement.parent().find("div.tooltip").remove();
        inputElement.removeClass("error");
        if (required) {
            if (jQuery.trim(inputElement.val()) === "") {
                if (jQuery(inputElement).attr("type") !== "hidden") {
                    inputElement
                            .parent()
                            .append(
                                    '<div class="tooltip in bottom" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner"> ' +
                                    applang.invalid_required_field +
                                    " </div></div>"
                                    );
                    inputElement.addClass("error");
                }
                return false;
            }
        }
        var inputType = "text";
        if (typeof inputElement.attr("type") !== "undefined") {
            inputType = inputElement.attr("type").toLowerCase();
        }
        if (
                inputElement.hasClass("validateEmail") ||
                inputType === "email" ||
                type.toLowerCase() === "email"
                ) {
            if (!App.isEmail(inputElement.val())) {
                inputElement
                        .parent()
                        .append(
                                '<div class="tooltip in bottom" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner"> ' +
                                applang.invalid_email_field +
                                " </div></div>"
                                );
                inputElement.addClass("error");
                return false;
            }
        }
        if (
                inputElement.hasClass("validateUrl") ||
                inputType === "url" ||
                type.toLowerCase() === "url"
                ) {
            if (!App.isUrl(inputElement.val())) {
                inputElement
                        .parent()
                        .append(
                                '<div class="tooltip in bottom" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner">' +
                                applang.invalid_url_field +
                                "</div></div> "
                                );
                inputElement.addClass("error");
                App.scrollToTop(jQuery("body,html"), inputElement.offset().top);
                return false;
            }
        }
        if (
                inputElement.hasClass("validateNumber") ||
                inputType === "number" ||
                type.toLowerCase() === "number"
                ) {
            if (/\D/g.test(inputElement.val())) {
                inputElement.val(inputElement.val().replace(/\D/g, ""));
            }
        }
        return true;
    },
    validatePhone: function () {
        var phone = jQuery("input.validmobile");
        if (phone.length) {
            var filter = /^[0-9- +]+$/;
            phone.parent().find("div.tooltip").remove();
            var numberonly = phone
                    .val()
                    .replace("-", "")
                    .replace("+", "")
                    .replace(/\s/g, "");
            if (
                    filter.test(phone.val()) &&
                    numberonly.length > 7 &&
                    numberonly.length < 20
                    ) {
                phone.removeClass("error");
                App.scrollToTop(jQuery("body,html"), phone.offset().top);
                return true;
            } else {
                phone.addClass("error");
                if (phone.val() === "") {
                    phone
                            .parent()
                            .append(
                                    '<div class="tooltip in bottom" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner">' +
                                    applang.invalid_required_field +
                                    "</div></div>"
                                    );
                } else {
                    phone
                            .parent()
                            .append(
                                    '<div class="tooltip in bottom" role="tooltip"><div class="tooltip-arrow"></div><div class="tooltip-inner">' +
                                    applang.invalid_phone_field +
                                    "</div></div>"
                                    );
                }
                App.scrollToTop(jQuery("body,html"), phone.offset().top);
                return false;
            }
        } else {
            return true;
        }
    },
    validateEmail: function (email) {
        var pattern = new RegExp(
                /^((([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+(\.([a-z]|\d|[!#\$%&'\*\+\-\/=\?\^_`{\|}~]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])+)*)|((\x22)((((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(([\x01-\x08\x0b\x0c\x0e-\x1f\x7f]|\x21|[\x23-\x5b]|[\x5d-\x7e]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(\\([\x01-\x09\x0b\x0c\x0d-\x7f]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF]))))*(((\x20|\x09)*(\x0d\x0a))?(\x20|\x09)+)?(\x22)))@((([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|\d|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.)+(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])|(([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])([a-z]|\d|-|\.|_|~|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])*([a-z]|[\u00A0-\uD7FF\uF900-\uFDCF\uFDF0-\uFFEF])))\.?$/i
                );
        return pattern.test(email);
    },
    validateAge: function () {
        var submit = jQuery('.box-text button[type="submit"]');
        submit.click(function () {
            var fromAge = jQuery("#form_fromAge").val();
            var toAge = jQuery("#form_toAge").val();
            var expired = jQuery("#form_expired").val();
            var curr_date = new Date().getDate();
            var curr_month = new Date().getMonth();
            var curr_year = new Date().getFullYear();
            if (expired) {
                var year = expired.slice(-4);
                var date = expired.slice(0, 2);
                var month = expired.slice(3, 5);
                if (year < curr_year) {
                    App.messageAlert.basic(applang.invalid_field_jobExpired);
                    return false;
                } else {
                    if (month < curr_month) {
                        App.messageAlert.basic(applang.invalid_field_jobExpired);
                        return false;
                    } else {
                        if (date < curr_date) {
                            App.messageAlert.basic(applang.invalid_field_jobExpired);
                            return false;
                        }
                    }
                }
            }
            if (toAge && fromAge && toAge < fromAge) {
                App.messageAlert.basic(applang.invalid_field_fromage_toage);
                return false;
            }
        });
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
    getAttributesByAttributeset: function (element) {
        var $values = jQuery(element).val();
        var $product = jQuery(element).data("product");
        var $attributeOptionsElement = jQuery(".attribute-options");
        var selectedOptions = $(element)
                .find("option:selected")
                .map(function () {
                    return {
                        value: $(this).val(),
                        text: $(this).text()
                    };
                })
                .get();
        if (selectedOptions && selectedOptions.length > 0) {
            let attributesetelm = $(".attributeset-import");
            let elmStr = ''
            attributesetelm.append('');
            selectedOptions.forEach((element) => {
                elmStr = elmStr + `      
        <div class="">
          <div class="form-group text mb-1">
              <label for="${element.text}">${element.text}</label> <input data-title=${element.text}  data-id =${element.value}  type="text" name="attributes-${element.value}" class="form-control" data-class="col-xs-12 col-sm-12"  placeholder="${element.text}" value="">
          </div>
          <div class="text-muted">Danh sách ${element.text} cách nhau bởi dấu ","</div>
      </div>`;
            });
            attributesetelm.html(elmStr);

        }
        if (!$values || !$values.length) {
            $attributeOptionsElement.html("");
        } else {
            jQuery.ajax({
                url: "/admin/attributes/get-attributes",
                method: "POST",
                data: {attributeset: $values, product: $product},
                success: function (data) {
                    console.log(data.html);
                    if (data && data.code == 200) {
                        $attributeOptionsElement.html(data.html);
                    } else {
                        $attributeOptionsElement.html("");
                    }
                },
                error: function () {
                    console.log("xx");
                },
            });
        }
    },
    chooseProductPromotion: function (element) {
        var $values = jQuery(element).val();
        var $promotion = jQuery(element).data("promotion");
        var $prodOptionsElement = jQuery(".product-options");
        if (!$values || !$values.length) {
            $prodOptionsElement.html("");
        } else {
            jQuery.ajax({
                url: "/admin/products/get-product-promotions",
                method: "POST",
                data: {products: $values, promotion: $promotion},
                success: function (data) {
                    if (data && data.code == 200) {
                        $prodOptionsElement.html(data.html);
                    } else {
                        $prodOptionsElement.html("");
                    }
                },
                error: function () {
                    console.log("xx");
                },
            });
        }
    },
    changeMenutype: function (element) {
        var $this = jQuery(element);
        var $url = jQuery(".url-combined").find("input");
        var $type = $this.val();
        jQuery(".menutype").hide();
        if ($type === "") {
            $url.prop("readonly", false);
            //            $url.val('');
        } else {
            $url.prop("readonly", true);

            jQuery(".menutype.menutype-" + $type).show();
            jQuery(".menutype.menutype-" + $type)
                    .find("select")
                    .trigger("change");
        }
    },
    changeBlockTemplate: function (element) {
        var $this = jQuery(element);
        var $type = $this.val();
//        console.log('$type',$type);
        jQuery(".showbyblocktype").hide();
        jQuery(".showbyblocktype.blocktype-" + $type).show();
    },
    changeCategory: function (element, selected) {
        var $this = jQuery(element);
        var category = $this.val();
        jQuery.ajax({
            url: "/admin/products/get-product-options",
            method: "POST",
            data: {category},
            success: function (data) {
                var html = "";
                var $selected = "";
                var select = jQuery("#products-in-category");
                var _selected = selected ? selected.split(",") : [];
                if (data.code == 200 && data.items.length) {
                    var i;
                    for (i = 0; i < data.items.length; i++) {
                        $selected = _selected.includes(`${data.items[i].id}`)
                                ? "selected"
                                : "";
                        html +=
                                '<option value="' +
                                data.items[i].id +
                                '" ' +
                                $selected +
                                ">" +
                                data.items[i].name +
                                "</option>";
                    }
                }
                select.html(html).selectpicker("refresh");
            },
        });
    },
    changeMenuUrl: function ($type, element) {
        var $this = jQuery(element);
        var $url = jQuery(".url-combined").find("input");
        $url.val($this.val());
        var str = App.menu_editor.getString();
        //        jQuery("#out").text(str);
        if (!jQuery(".menu-title").val().length) {
            var title =
                    $this.find("option:selected").data("name") ||
                    $this.find("option:selected").text();
            jQuery(".menu-title").val(title);
        }
    },
    scrollToTop: function (element, top, speed) {
        if (!top) {
            top = 0;
        }
        if (!speed) {
            speed = 1000;
        }
        element.animate({scrollTop: top}, speed);
    },
    scrollToElement: function (element, top, speed) {
        if (!top) {
            top = 0;
        }
        if (!speed) {
            speed = 1000;
        }
        element.animate({scrollTop: top}, speed);
    },
    initEvent: function () {
        // scrollto
        if (jQuery(".scrollto").length) {
            jQuery(".scrollto").click(function () {
                var $this = jQuery(this),
                        target = jQuery($this.data("target"));
                if (target.length) {
                    App.scrollToElement(jQuery("body,html"), target.offset().top);
                }
            });
        }
        if (jQuery(".link-check a").length) {
            jQuery(".link-check a,.link-check label").click(function (e) {
                var $this = jQuery(this),
                        $parent = jQuery($this.parents("form"));
                $this.find("input").prop("checked", true);
                $parent.submit();
            });
        }
        if (jQuery(".countchar").length) {
            jQuery(".countchar").each(function () {
                var $this = jQuery(this),
                        label = $this.parent().find("label"),
                        $counter = label.find(".counter"),
                        $text = $this.val().length + " ký tự ",
                        $hasCountkeyword = $this.hasClass("countkeyword");
                if ($hasCountkeyword) {
                    $text += $this.val()
                            ? $this.val().split(",").length + " từ khoá"
                            : "";
                }
                if ($counter.length) {
                    $counter.text("( " + $text + ")");
                } else {
                    label.append('<b class="text-danger counter"> ( ' + $text + ")</b>");
                }
                $this.keyup(function () {
                    (label = $this.parent().find("label")),
                            ($counter = label.find(".counter"));

                    $text = $this.val().length + " ký tự ";
                    if ($hasCountkeyword) {
                        $text += $this.val()
                                ? $this.val().split(",").length + " từ khoá"
                                : "";
                    }
                    if ($counter.length) {
                        $counter.text(" (" + $text + ")");
                    } else {
                        label.append(
                                '<b class="text-danger counter"> ( ' + $text + ")</b>"
                                );
                    }
                });
            });
        }
        if (jQuery("#checkAll").length) {
            jQuery("#checkAll").change(function () {
                var checkboxes = jQuery(this)
                        .closest("form")
                        .find(":checkbox.ck:not([disabled])");
                if (jQuery(this).is(":checked")) {
                    checkboxes.prop("checked", true);
                } else {
                    checkboxes.prop("checked", false);
                }
            });
        }

        if (jQuery(".selectpicker").length) {
            jQuery(".selectpicker").selectpicker({
                noneSelectedText: applang.noneSelectedText,
            });
        }
        if (jQuery("body.nav-sm").length) {
            setTimeout(function () {
                jQuery(".nav-sm ul.nav.child_menu").stop().slideUp(0);
                jQuery(".nav.side-menu > li.active").addClass("current-page");
                jQuery(".nav.side-menu > li.active > a").trigger("click");
            }, 300);
            if (jQuery(".custom-active-menu").length) {
                var $a = jQuery(
                        'a[href="' + jQuery(".custom-active-menu").text() + '"]'
                        );
                if ($a.length && $a.parent("li").length) {
                    $a.parent("li").addClass("current-page");
                    if ($a.parent("li").parent().parent("li").length) {
                        $a.parent("li").parent().parent("li").addClass("current-page");
                    }
                }
            }
        }
        if (jQuery("table.workflows").length) {
            var $input = jQuery("table.workflows").find('input[type="checkbox"]');
            if ($input.length) {
                $input.each(function () {
                    var $this = jQuery(this);
                    if ($this.is(":checked")) {
                        $this.parents("td").addClass("success");
                    }
                    $this.change(function () {
                        if ($this.is(":checked")) {
                            $this.parents("td").addClass("success");
                        } else {
                            $this.parents("td").removeClass("success");
                        }
                    });
                });
            }
        }
        if (jQuery(".datatable").length) {
            jQuery(".datatable").each(function () {
                var $this = jQuery(this);
                var option = {
                    order: [[1, "asc"]],
                    columnDefs: [{orderable: false, targets: [0]}],
                    ordering: false,
                    searching: false,
                    paging: false,
                    info: false,
                };
                if (
                        $this.height() >
                        jQuery(window).height() - $this.offset().top - 20
                        ) {
                    option["scrollY"] = jQuery(window).height() - $this.offset().top - 20;
                }
                var $name = $this.data("name");
                if ($name) {
                    App[$name] = $this.DataTable(option);
                } else {
                    $this.DataTable(option);
                }
            });
        }
        if (jQuery(".requestype").length) {
            jQuery(".requestype").change(function () {
                var $this = jQuery(this);
                if (!$this.is(":disabled")) {
                    jQuery(".requestype").prop("checked", false);
                    $this.prop("checked", true);
                }
            });
        }
        if (jQuery(".tag-input").length) {
            var elt = jQuery(".tag-input");
            jQuery(".bootstrap-tagsinput input").keypress(function (e) {
                if (e.keyCode == 13) {
                    e.keyCode = 188;
                    e.preventDefault();
                }
            });
            elt.tagsinput({
                itemValue: "value",
                itemText: "text",
                confirmKeys: [13, 44, 188],
                trimValue: true,
            });
        }
    },

    customAlert: function () {
        if (
                jQuery(".alert-msg").length &&
                jQuery.trim(jQuery(".alert-msg").text()) != ""
                ) {
            var $type = "info";
            var title = "Warning!";
            if (jQuery(".alert-msg").find(".danger_alert").length) {
                $type = "error";
                title = "Opp!";
            } else if (jQuery(".alert-msg").find(".warning_alert").length) {
                $type = "warning";
            } else if (jQuery(".alert-msg").find(".success_alert").length) {
                $type = "success";
                title = "Success!";
            }
            var $option = {
                type: $type,
                title: title,
                html: jQuery(".alert-msg").html(),
            };
            if ($type == "success") {
                $option["timer"] = 5000;
            }
            swal($option);
        }
    },
    changeAddress: function ($element) {
        var $this = jQuery($element),
                $parent = $this.parent(),
                latitude = $this.data("lat"),
                longitude = $this.data("lng"),
                address = $this.data("address");
        $this.find("input").prop("checked", true);
        $this.prependTo($parent);
        if (jQuery(".show-full.active").length) {
            jQuery(".show-full.active").click();
        }
        var map = App.showGmap(
                latitude,
                longitude,
                $this.parents(".jobline").next().find(".mapshow")
                );
        var marker = new google.maps.Marker({
            map: map,
            draggable: false,
            position: new google.maps.LatLng(latitude, longitude),
        });
        var infoWindow = new google.maps.InfoWindow();
        var i = 0;
        google.maps.event.addListener(
                marker,
                "click",
                (function (marker, i) {
                    return function () {
                        infoWindow.setContent(address);
                        infoWindow.open(map, marker);
                    };
                })(marker, i)
                );
    },
    parse_query_string: function (query) {
        var vars = query.split("&");
        var query_string = {};
        for (var i = 0; i < vars.length; i++) {
            var pair = vars[i].split("=");
            // If first entry with this name
            if (typeof query_string[pair[0]] === "undefined") {
                query_string[pair[0]] = decodeURIComponent(pair[1]);
                // If second entry with this name
            } else if (typeof query_string[pair[0]] === "string") {
                var arr = [query_string[pair[0]], decodeURIComponent(pair[1])];
                query_string[pair[0]] = arr;
                // If third or later entry with this name
            } else {
                query_string[pair[0]].push(decodeURIComponent(pair[1]));
            }
        }
        return query_string;
    },
    datetimePicker: function () {
        if (jQuery(".datepicker").length) {
            if (jQuery(".datepicker.daterange").length) {
                var $wrapper = jQuery(".daterange-wrap");
                var $dateFormat = "dd-mm-yyyy";
                var $from = [],
                        $to = [];
                $wrapper.each(function ($index) {
                    var $parent = jQuery(this);
                    $parent.find(".daterange.datefrom").datepicker({
                        changeMonth: true,
                        changeYear: true,
                        dateFormat: $dateFormat,
                        format: $dateFormat,
                        beforeShow: function ($val) {
                            var date = jQuery.datepicker.parseDate(
                                    $dateFormat,
                                    $parent.find(".daterange.dateto").val()
                                    );
                            jQuery(this).datepicker("option", "maxDate", date);
                        },
                    });
                    $parent.find(".daterange.dateto").datepicker({
                        changeMonth: true,
                        changeYear: true,
                        dateFormat: $dateFormat,
                        format: $dateFormat,
                        beforeShow: function ($val) {
                            var date = jQuery.datepicker.parseDate(
                                    $dateFormat,
                                    $parent.find(".daterange.datefrom").val()
                                    );
                            jQuery(this).datepicker("option", "minDate", date);
                        },
                    });
                });
            }
            jQuery(".datepicker")
                    .not(".daterange")
                    .each(function () {
                        var $option = {dateFormat: "dd-mm-yyyy", keyBinds: null},
                                $this = jQuery(this),
                                $changeMonth = $this.data("changemonth"),
                                $changeYear = $this.data("changeyear"),
                                $future = $this.data("future"),
                                $format = $this.data("format");

                        if ($this.data("yearrange")) {
                            $option.yearRange = $this.data("yearrange");
                        } else {
                            $option.yearRange = "-50:+50";
                        }
                        if ($future) {
                            $option.minDate = new Date();
                        }
                        if ($format) {
                            $option.dateFormat = $format;
                            $option.format = $format;
                        } else {
                            $option.dateFormat = "dd-mm-yyyy";
                            $option.format = "dd-mm-yyyy";
                        }
                        if (
                                typeof $changeMonth != "undefined" &&
                                typeof $changeYear != "undefined"
                                ) {
                            $option.changeMonth = true;
                            $option.changeYear = true;
                        }
                        $this.datepicker($option);
                    });
        }
        if (jQuery(".datepickertime").length) {
            if (jQuery(".datepickertime.daterange").length) {
                var $option = {format: "DD-MM-YYYY H:mm", keyBinds: null};
                if (jQuery(".datepickertime.datefrom").data("future")) {
                    $option["minDate"] = new Date();
                }
                jQuery(".datepickertime.datefrom").datetimepicker($option);
                $option["useCurrent"] = false;
                jQuery(".datepickertime.dateto").datetimepicker($option);
                jQuery(".datepickertime[data-countchange]").each(function () {
                    var $this = jQuery(this);
                    $this.on("dp.show", function (e) {
                        if (!$this.data("countchange")) {
                            $this.data("countchange", 1);
                            $this.data("DateTimePicker").hide();
                            $this.data("DateTimePicker").show();
                        }
                    });
                });
                jQuery(".datepickertime.datefrom").on("dp.change", function (e) {
                    if (jQuery(this).data("countchange") == "0") {
                        var $default = jQuery(this).data("default");
                        var $arr = $default.split(":");
                        e.date._d.setHours($arr[0], $arr[1], 0);
                        jQuery(this).data("DateTimePicker").date(e.date);
                        jQuery(".datepickertime.datefrom").trigger("blue");
                    }

                    //                    console.log(Object.getOwnPropertyNames(jQuery('.datepickertime.dateto').data("DateTimePicker")));
                    jQuery(".datepickertime.dateto")
                            .data("DateTimePicker")
                            .minDate(e.date);
                    if (jQuery(this).hasClass("calchour")) {
                        App.beginhour = e.date;
                        App.calcHour();
                    }
                });
                jQuery(".datepickertime.dateto").on("dp.change", function (e) {
                    if (jQuery(this).data("countchange") == "0") {
                        var $default = jQuery(this).data("default");
                        var $arr = $default.split(":");
                        e.date._d.setHours($arr[0], $arr[1], 0);
                        jQuery(this).data("DateTimePicker").date(e.date);
                        jQuery(this).data("countchange", 1);
                    }
                    jQuery(".datepickertime.datefrom")
                            .data("DateTimePicker")
                            .maxDate(e.date);
                    if (jQuery(this).hasClass("calchour")) {
                        App.endhour = e.date;
                        App.calcHour();
                    }
                });
            }
            jQuery(".datepickertime")
                    .not(".daterange")
                    .each(function () {
                        jQuery(this).datetimepicker({
                            format: "DD-MM-YYYY HH:mm",
                            keyBinds: null,
                            debug: false,
                        });
                    });
        }
        if (jQuery(".timepicker").length) {
            if (jQuery(".timepicker.daterange").length) {
                jQuery(".timepicker.datefrom").datetimepicker({
                    format: "HH:mm",
                    stepping: 15,
                    keyBinds: null,
                });
                jQuery(".timepicker.dateto").datetimepicker({
                    useCurrent: false,
                    format: "HH:mm",
                    stepping: 15,
                    keyBinds: null,
                });
                jQuery(".timepicker.datefrom").on("dp.change", function (e) {
                    //                    jQuery('.timepicker.dateto').data("DateTimePicker").minDate(e.date);
                    jQuery(".timepicker.datefrom").data("DateTimePicker").stepping(15);
                    jQuery(".timepicker.datefrom").data("DateTimePicker").format("HH:mm");
                    if (jQuery(this).hasClass("calchour")) {
                        App.beginhour = e.date;
                        App.calcHour();
                    }
                });
                jQuery(".timepicker.dateto").on("dp.change", function (e) {
                    //                    jQuery('.timepicker.datefrom').data("DateTimePicker").maxDate(e.date);
                    jQuery(".timepicker.dateto").data("DateTimePicker").stepping(15);
                    jQuery(".timepicker.dateto").data("DateTimePicker").format("HH:mm");
                    if (jQuery(this).hasClass("calchour")) {
                        App.endhour = e.date;
                        App.calcHour();
                    }
                });
                App.beginhour = jQuery(".timepicker.datefrom")
                        .data("DateTimePicker")
                        .date();
                App.endhour = jQuery(".timepicker.dateto")
                        .data("DateTimePicker")
                        .date();
                App.calcHour();
            } else {
                jQuery(".timepicker").datetimepicker({
                    format: "HH:mm",
                    stepping: 15,
                    keyBinds: null,
                });
            }
        }
    },
    calcHour: function () {
        var $inputs = jQuery(".calc_to_hour");
        if ($inputs.length > 1) {
            $inputs.each(function () {
                var $input = jQuery(this);
                var $wrapper = $input.parents(".daterange-wrap");
                var beginhour = $wrapper
                        .find(".datefrom")
                        .data("DateTimePicker")
                        .date();
                var endhour = $wrapper.find(".dateto").data("DateTimePicker").date();
                if (beginhour && endhour) {
                    var $second = endhour - beginhour,
                            $hour = Math.round(($second * 10) / 3600000) / 10;
                    if ($hour > 0.5) {
                        $input.parent().removeClass("has-error");
                    } else {
                        $input.parent().addClass("has-error");
                    }

                    $input.val($hour);
                }
            });
        } else {
            var $input = $inputs;
            if ($input.length && App.beginhour && App.endhour) {
                var $second = App.endhour - App.beginhour,
                        $hour = Math.round(($second * 10) / 3600000) / 10;
                if ($hour > 0.5) {
                    $input.parent().removeClass("has-error");
                } else {
                    $input.parent().addClass("has-error");
                }
                $input.val($hour);
            }
        }
    },
    toggleShowHideElement: function (element) {
        var selector1 = jQuery(element).data("selector1");
        var selector2 = jQuery(element).data("selector2");
        if (jQuery(element).val() == 1) {
            jQuery(selector1).hide();
            jQuery(selector2).show();
        } else {
            jQuery(selector1).show();
            jQuery(selector2).hide();
        }
    },
    getLocation: function () {
        var $city = App.getLocalStorage("clientcity");
        if (!$city) {
            $city = App.getCookie("clientcity");
        }
        if (!$city) {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                        function (position) {
                            App.getAddress(position);
                        },
                        function (error) {
                            if (error.PERMISSION_DENIED) {
                                $city = "PERMISSION_DENIED";
                                App.setCookie("clientcity", $city, 60 * 24);
                                App.setLocalStorage("clientcity", $city);
                            }
                        }
                );
            }
        } else {
            App.setCookie("clientcity", $city, 60 * 24);
            App.setLocalStorage("clientcity", $city);
        }
    },
    getAddress: function ($position) {
        if (App.location != 1) {
            App.location = 1;
            var $location = new google.maps.LatLng(
                    $position.coords.latitude,
                    $position.coords.longitude
                    );
            geocoder = new google.maps.Geocoder();
            geocoder.geocode({latLng: $location}, function (results, status) {
                if (status == google.maps.GeocoderStatus.OK) {
                    if (results[1]) {
                        var city;
                        for (var i = 0; i < results[0].address_components.length; i++) {
                            for (
                                    var b = 0;
                                    b < results[0].address_components[i].types.length;
                                    b++
                                    ) {
                                if (
                                        results[0].address_components[i].types[b] ==
                                        "administrative_area_level_1"
                                        ) {
                                    city = results[0].address_components[i];
                                    break;
                                }
                            }
                        }
                        var $_city = {
                            name: city.short_name,
                            lat: $position.coords.latitude,
                            lon: $position.coords.longitude,
                        };
                        var $citydata = JSON.stringify($_city);
                        App.setCookie("clientcity", $citydata, 60 * 24);
                        App.setLocalStorage("clientcity", $citydata);
                    } else {
                        console.log("No results found");
                    }
                } else {
                    console.log("Geocoder failed due to: " + status);
                }
            });
        }
    },
    initEditor: function () {
        //        tinymce.init({
        //            selector: '.editor',
        //            menubar: "file,format",
        //            content_css: "/themes/webapp/default/assets/plugins/tinymce/tinymce_custom.css",
        //            setup: function (ed) {
        //                ed.on('init', function () {
        //                    //disables editing for non admins
        //                    if (jQuery('.editor').prop('disabled')) {
        //                        this.setMode('readonly');
        //                    }
        //
        //                });
        //            }
        //        });
        if (jQuery("#editor").length) {
            App.initEditorById("editor");
        } else if (jQuery("textarea.editor").length) {
            jQuery("textarea.editor").each(function () {
                App.initEditorById(jQuery(this).attr("id"));
            });
        }
    },
    initEditorById: function ($id) {
        if (CKEDITOR.env.ie && CKEDITOR.env.version < 9)
            CKEDITOR.tools.enableHtml5Elements(document);

        // The trick to keep the editor in the sample quite small
        // unless user specified own height.
        CKEDITOR.config.height = 500;
        CKEDITOR.config.width = "auto";
        //CKEDITOR.editorConfig = function (config) {
        CKEDITOR.config.toolbarGroups = [
            {name: "document", groups: ["mode", "document", "doctools"]},
            {name: "clipboard", groups: ["clipboard", "undo"]},
            {
                name: "editing",
                groups: ["find", "selection", "spellchecker", "editing"],
            },
            {name: "forms", groups: ["forms"]},
            "/",
            {name: "basicstyles", groups: ["basicstyles", "cleanup"]},
            {
                name: "paragraph",
                groups: ["list", "indent", "blocks", "align", "bidi", "paragraph"],
            },
            {name: "links", groups: ["links"]},
            {name: "insert", groups: ["insert"]},
            "/",
            {name: "styles", groups: ["styles"]},
            {name: "colors", groups: ["colors"]},
            {name: "tools", groups: ["tools"]},
            {name: "others", groups: ["others"]},
            {name: "about", groups: ["about"]},
        ];

        //            CKEDITOR.config.removeButtons = 'Source,Save,NewPage,Preview,Print,Templates,Find,Replace,Scayt,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,Outdent,Indent,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Anchor,Flash,Iframe,Format,Maximize,ShowBlocks,About';
        CKEDITOR.config.removeButtons =
                "Save,NewPage,Preview,Print,Templates,Find,Replace,Scayt,Form,Checkbox,Radio,TextField,Textarea,Select,Button,ImageButton,HiddenField,Outdent,Indent,Blockquote,CreateDiv,BidiLtr,BidiRtl,Language,Anchor,Flash,Format,Maximize,ShowBlocks,About";
        //};
        CKEDITOR.config.removePlugins = "elementspath,save,font,style";
        CKEDITOR.config.extraPlugins = "youtube,html5audio";
        var wysiwygareaAvailable = isWysiwygareaAvailable(),
                isBBCodeBuiltIn = !!CKEDITOR.plugins.get("bbcode");

        var editorElement = CKEDITOR.document.getById($id);
        // :(((
        if (isBBCodeBuiltIn) {
            editorElement.setHtml(
                    "Hello world!\n\n" +
                    "I'm an instance of [url=https://ckeditor.com]CKEditor[/url]."
                    );
        }

        // Depending on the wysiwygare plugin availability initialize classic or inline editor.
        if (wysiwygareaAvailable) {
            var editor = CKEDITOR.replace($id);
            CKFinder.setupCKEditor(editor);
        } else {
            editorElement.setAttribute("contenteditable", "true");
            CKEDITOR.inline("editor");

            // TODO we can consider displaying some info box that
            // without wysiwygarea the classic editor may not work.
        }
    },
    validateNumberFloatOnly: function ($target) {
        var $data = jQuery($target).val();
        if ($data) {
            var $val;
            var $prices = $data.toString().split(".", 2);
            if ($prices.length == 2) {
                var $index = $prices[0].length + 1;
                var price2 = $data.substring($index);
                if ($prices[0] == "") {
                    $prices[0] = "0";
                }
                var price1 = parseFloat($prices[0].replace(/(?!^-)\D/g, ""));
                if (isNaN(price1)) {
                    price1 = 0;
                }
                price2 = parseFloat(price2.replace(/\D/g, ""));
                if (isNaN(price2)) {
                    price2 = "";
                }
                if (price2 == "" || price2 == 0) {
                    $val = price1.toLocaleString("en-US") + ".";
                } else {
                    $val = price1.toLocaleString("en-US") + "." + price2;
                }
                //                if (isNaN($val)) {
                //                    $val = '';
                //                }
                if ($val != "" && $val >= 1000) {
                    $val = $val.toLocaleString("en-US");
                }
                jQuery($target).val($val);
            } else {
                $val = parseFloat($prices[0].replace(/(?!^-)\D/g, ""));
                if (isNaN($val)) {
                    $val = "";
                }
                if ($val != "" && $val >= 1000) {
                    $val = $val.toLocaleString("en-US");
                }
                if ($val < 0) {
                    $val = 0;
                }
            }

            return $val;
        }
    },
    numberFloatOnly: function ($target) {
        var $val = App.validateNumberFloatOnly($target);
        jQuery($target).val($val);
    },
    popover: function () {
        if (jQuery('[data-toggle="popover"]').length) {
            jQuery('[data-toggle="popover"]').each(function () {
                var $this = jQuery(this);
                $this.popover();
                $this.on("shown.bs.popover", function () {
                    jQuery(".dataTables_wrapper > .row").addClass("visible");
                });
                $this.on("hidden.bs.popover", function () {
                    jQuery(".dataTables_wrapper > .row").removeClass("visible");
                });
            });
        }
    },
    AddAnswer: function ($this) {
        var $parent = jQuery($this).parents(".answer-list");
        var $parentContent = jQuery($this).parents(".answer-wrapper").clone();
        $parentContent.find(".thumbnail").remove();
        $parentContent
                .find(".number-answer")
                .text($parent.find(".answer-wrapper").length + 1);
        $parentContent.find(".form-control").val("");
        $parentContent.find("input").val("");
        $parentContent.find("select").prop("selectedIndex", 0);
        $parentContent.find(".selectpicker").selectpicker("refresh");

        $parent.append($parentContent);
    },
    addLevelCommission: function ($this) {
        var row = jQuery($this).parents(".row_commission").clone();
        row.find("input").val("");
        jQuery(".commissioncontainer").append(row);
        jQuery(".row_commission").each(function (index, elem) {
            jQuery(this)
                    .find(".level_commission")
                    .text(index + 1);
        });
    },
    addOrderProduct: function ($this) {
        var row = jQuery($this).parents(".row_orderdetail").clone();
        row.find("input").val("");
        row.find("textarea").val("");
        row.find("select").val("");
        jQuery(".orderdetailcontainer").append(row);
    },
    addVariationProduct: function ($this) {
        var $clone = jQuery(".default-element").find(".row_orderdetail").clone();
        if ($clone.find("[data-class]").length) {
            $clone.find("[data-class]").each(function () {
                var $moreClass = jQuery(this).data("class");
                jQuery(this).find(".thumbnail").removeClass("d-none");
                jQuery(this).addClass($moreClass);
            });
        }

        var $card = jQuery(".orderdetailcontainer");
        $clone.find("input,textarea,select").each(function () {
            jQuery(this).attr("name", jQuery(this).data("name"));
            jQuery(this).attr(
                    "required",
                    jQuery(this).data("required") == "1" ? "true" : "false"
                    );
        });
        $card.append($clone);
        $card.find(".selectpicker").selectpicker("refresh");
        //        this.datePicker();
    },
    updateRowLanguage: function ($elem, e) {
        e.stopPropagation();
        e.preventDefault();

        var $form = jQuery($elem);
        var submitter = jQuery(e.submitter);
        var $data = $form.serialize();
        if (submitter.attr("name")) {
            $data += "&" + submitter.attr("name");
            if (
                    submitter.attr("name") == "delete" &&
                    $form.find('[name="new"]').length
                    ) {
                $form.remove();
                return false;
            }
        }

        jQuery.ajax({
            url: $form.attr("action"),
            method: "POST",
            data: $data,
            success: function (data) {
                data = JSON.parse(data);
                if (data.code == 200) {
                    if (submitter.attr("name") == "delete") {
                        $form.remove();
                    } else {
                        $form.find('[name="new"]').remove();
                    }
                    var $option = {
                        type: "success",
                        html: data.msg,
                        timer: 1000,
                    };
                    swal($option);
                }
            },
        });
    },
    addRowLanguage: function ($this) {
        var row = jQuery($this).parent().find(".row_orderdetail").clone();
        row.find("input").val("");
        row.find("textarea").val("");
        row.find("select").val("");
        row.find(".dropdown-menu").removeClass("show");
        row.removeClass("hidden");
        row.removeClass("d-none");
        jQuery(".orderdetailcontainer").append(row);
    },
    removeLevelCommission: function ($this) {
        jQuery($this).parents(".row_commission").remove();
    },
    removeOrderProduct: function ($this) {
        jQuery($this).parents(".row_orderdetail").remove();
    },
    changeUnits: function ($this) {
        if (jQuery($this).val()) {
            jQuery(".lessoncontainer").addClass("hidden");
        } else {
            jQuery(".lessoncontainer").removeClass("hidden");
        }
    },
    stickyFooter: function () {
        if (jQuery(".sticky-footer").length) {
            var top =
                    jQuery(".sticky-footer").offset().top - jQuery(window).height() + 100;

            jQuery(window).scroll(function () {
                if (jQuery(this).scrollTop() < top) {
                    jQuery(".sticky-footer").addClass("sticky-fix");
                    //                    jQuery('.nk-content').css('background', 'red');
                } else {
                    jQuery(".sticky-footer").removeClass("sticky-fix");
                    //                    jQuery('.nk-content').css('background', '#fff');
                }
            });
            jQuery(window).trigger("scroll");
        }
    },
    preview: function () {
        if (jQuery('[name="preview"]').length) {
            var form = jQuery('[name="preview"]').parents("form");
            var count = 0;
            jQuery('[name="preview"]').click(function (e) {
                e.preventDefault();
                var data = form.serialize();
                data += "&preview=1";
                jQuery.ajax({
                    url: form.attr("action"),
                    method: "POST",
                    data: data,
                    success: function (res) {
                        var url = location.origin + res;
                        //                        window.open(url, "_blank");
                        //                        location.href = url;
                        let newTab = window.open();
                        newTab.location.href = url;
                    },
                    error: function () {
                        console.log("xx");
                    },
                });
            });
        }
    },
    readNoti: function (e, $this) {
        e.preventDefault();
        jQuery.ajax({
            url: "/admin/notifications/read",
            method: "POST",
            data: {id: jQuery($this).data("id")},
            success: function (data) {
                var href = (e.target.tagName == 'A') ? jQuery(e.target).attr("href") : jQuery($this).data("href");
                if (href) {
                    location.href = href;
                } else {
                    return true;
                }
//        
            },
            error: function () {
                console.log("xx");
            },
        });
    },
    exCalc: function ($this) {
        var $val = App.validateNumberFloatOnly($this);
        jQuery($this).val($val);
        var $percent = jQuery('input[name="commission"]').val();
        if (isNaN(parseFloat($percent))) {
            $percent = 0;
        } else {
            $percent = parseFloat($percent);
        }
        if ($percent > 100 || $percent < 0) {
            jQuery(".errorcalc").text("Lỗi: % chiết khẩu từ 0-100");
            return false;
        }
        jQuery(".errorcalc").text("");
        var totalCom = (1000000 * $percent) / 100;
        jQuery(".mlmtotal").text(totalCom.toLocaleString("en-US"));
        var totalsplit = 0;
        var html = "";
        jQuery(".exlevel").html("");
        jQuery(".row_commission").each(function (index) {
            var level = jQuery(this).find("input").val();

            if (isNaN(parseFloat(level))) {
                level = 0;
            } else {
                level = parseFloat(level);
            }
            var com = (totalCom * level) / 100;
            html +=
                    "<p><b>Tầng " +
                    (index + 1) +
                    ': </b><span class="text-danger">' +
                    com.toLocaleString("en-US") +
                    "</span> điểm</p>";
            totalsplit += level;
        });

        if (totalsplit > 100) {
            jQuery(".errorcalc").text("Lỗi: Không thể vượt quá 100%");
            return false;
        }
        jQuery(".exlevel").html(html);
    },

    loadCity: function ($this) {
        var $_this = jQuery($this);
        var $city = $_this.data("city");
        jQuery.ajax({
            url: "/g/load-city",
            method: "POST",
            data: {country: $_this.val(), city: $city, html: true},
            success: function (data) {
                if (data.code == 200) {
                    jQuery('select[name*="city"],select[name*="City"]').html(data.html);
                    jQuery('select[name*="city"],select[name*="City"]')
                            .selectpicker("refresh")
                            .trigger("change");
                }
            },
        });
    },
    loadDistrict: function ($this) {
        var $_this = jQuery($this);
        var $district = $_this.data("district");
        jQuery.ajax({
            url: "/g/load-district",
            method: "POST",
            data: {city: $_this.val(), district: $district, html: true},
            success: function (data) {
                if (data.code == 200) {
                    jQuery('select[name*="district"],select[name*="District"]').html(
                            data.html
                            );
                    jQuery(
                            'select[name*="district"],select[name*="District"]'
                            ).selectpicker("refresh");
                }
            },
        });
    },
    changeCodeType: function ($elem) {
        if (jQuery($elem).val() == 0) {
            jQuery(".freecode").removeClass("hidden");
            jQuery(".normalcode").addClass("hidden");
        } else {
            jQuery(".freecode").addClass("hidden");
            jQuery(".normalcode").removeClass("hidden");
        }
    },
    changeOrderType: function ($elem) {
        if (jQuery($elem).val() == 1) {
            jQuery(".specialorder").removeClass("hidden");
        } else {
            jQuery(".specialorder").addClass("hidden");
        }
        if (jQuery($elem).val() == 0) {
            jQuery(".normalorder").removeClass("hidden");
            jQuery(".special_order").addClass("hidden");
        } else {
            jQuery(".normalorder").addClass("hidden");
            jQuery(".special_order").removeClass("hidden");
        }
    },
    updateMenuEditor: function () {
        var str = App.menu_editor.getString();
        jQuery("#out").text(str);
    },
    menuEditor: function ($id, $listOptions, arrayjson) {
        App.menu_editor = new MenuEditor($id, {listOptions: $listOptions});
        App.menu_editor.setForm(jQuery("#frmEdit"));
        App.menu_editor.setUpdateButton(jQuery("#btnUpdate"));
        if (arrayjson.length) {
            App.menu_editor.setData(arrayjson);
        }
        jQuery(".menueditor #btnOutput").on("click", function () {
            var str = App.menu_editor.getString();
            jQuery("#out").text(str);
        });

        jQuery(".menueditor #btnUpdate").click(function () {
            App.menu_editor.update();
            App.updateMenuEditor();
        });
        jQuery(".menueditor #btnAdd").click(function () {
            App.menu_editor.add();
            App.updateMenuEditor();
        });
        jQuery(document).on("click", "#myEditor .btnRemove", function () {
            App.menu_editor.update();
            App.updateMenuEditor();
        });
    },
    changeClientInfo: function ($elem) {
        var $option = jQuery($elem).find("option:selected");
        if ($option.length) {
            jQuery('[name="contactName"]').val($option.data("contact"));
            jQuery('[name="contactPhone"]').val($option.data("phone"));
            jQuery('[name="contactEmail"]').val($option.data("email"));
            jQuery('[name="contactAddress"]').val($option.data("address"));
        }
    },
    changeTotalType: function ($elem) {
        var $option = jQuery($elem).val();
        if ($option == 1) {
            jQuery(".totalType").removeClass("d-none").removeClass("hidden");
        } else {
            jQuery(".totalType").addClass("d-none").addClass("hidden");
        }
    },
    deleteGallery: function (e, $em, $id) {
        e.stopPropagation();
        e.preventDefault();
        if (confirm("Bạn chắc chắn muốn xoá?")) {
            jQuery.ajax({
                url: "/api/v1/g/deleteImage",
                method: "POST",
                data: {id: $id},
                success: function (data) {
                    if (data.code) {
                        jQuery($em).parents(".thumbnail").remove();
                    }
                },
            });
        }
    },
    fileManagerObj: null,
    BrowseServer: function (obj) {
        App.fileManagerObj = obj;
        var accept = jQuery(obj).data('accept');
        var source = jQuery(obj).data('source');
        var url = window.location.origin + "/filemanager";
        var query = [];
        if (accept) {
            query.push("ext=" + accept);
        }
        if (source) {
             query.push("source=" + source);
        }
        if(query.length){
            url+='?'+query.join('&');
        }
        App.OpenServerBrowser(
                url,
                screen.width * 0.7,
                screen.height * 0.7
                );
    },
    OpenServerBrowser: function (url, width, height) {
        var iLeft = (screen.width - width) / 2;
        var iTop = (screen.height - height) / 2;
        var sOptions =
                "scrollbars=yes,toolbar=no,status=no,resizable=yes,dependent=yes";
        sOptions += ",width=" + width;
        sOptions += ",height=" + height;
        sOptions += ",left=" + iLeft;
        sOptions += ",top=" + iTop;
        var oWindow = window.open(url, "BrowseWindow", sOptions);
    },
    initEditorTinymce: function () {
        var editor_config = {
            path_absolute: "",
            //           language : 'en',
            selector: "textarea.editor",
            content_css: "/themes/webapp/dashlite/assets/plugins/tinymce/tinymce_custom.css",
            theme: "modern",
            plugins: [
                "advlist autolink lists link image charmap print preview hr anchor pagebreak",
                "searchreplace wordcount visualblocks visualchars code fullscreen",
                "insertdatetime media nonbreaking save table contextmenu directionality",
                "emoticons template paste textcolor colorpicker textpattern bootstrap"
            ],
            toolbar1:
                    "insertfile undo redo | styleselect | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | link image",
            toolbar2:
                    "print preview media | forecolor backcolor emoticons | minaraseo",
            toolbar3: "bootstrap",
            extended_valid_elements: "+iframe[src|width|height|name|align|class],style[*]",
            valid_children: "+body[style]",
            image_advtab: false,
            fontsize_formats: "8px 10px 12px 14px 18px 24px 36px 48px 60px 72px",
            branding: false,
            image_class_list: [
                {title: "None", value: ""},
                {title: "Image Responsive (bootstrap 3)", value: "img-responsive"},
                {title: "Image Fluid (bootstrap 4)", value: "img-fluid"}
            ],
            bootstrapConfig: {
                imagesPath: "/filemanager/userfiles/" // replace with your images folder path
                        //                    'bootstrapIconFont': 'materialdesign'
            },
            templates: [
                {
                    title: "Block",
                    content: '[block id="1"]',
                    description: 'Có thể thêm các params type="posts", catid="1", ids="1,2,3", "css-class"="customclass"'
                },
                {
                    title: "Banner",
                    content: '[position id="1" template="default"]',
                    description: 'Dùng 1 trong những mẫu: template="default/slide-small/slide/slide-big"'
                },
                {
                    title: "Button",
                    content: '[button content="content" iconclass="" href="/" buttonclass=""]',
                    description: 'content="Xem thêm" iconclass="fa fa-arrow-right" buttonclass="customclass" href="/"'
                }
            ],
            valid_styles: {
                '*': 'color,text-align'
            },
            setup: function (editor) {
                editor.on('GetContent', function (e) {
                    e.content = e.content.replace(/font-family:[^;"]*;?/gi, '');
                    e.content = e.content.replace(/<span[^>]*>(.*?)<\/span>/gi, '$1');
                });
                editor.on('PastePreProcess', function (e) {
                    e.content = e.content.replace(/font-family:[^;"]*;?/gi, '');
                    e.content = e.content.replace(/<font[^>]*>/gi, '');

                });
                editor.on('PastePostProcess', function (e) {
                    // Tạo node tạm để duyệt
                    const tmp = document.createElement('div');
                    tmp.innerHTML = e.node.innerHTML;

                    // Chọn tất cả các thẻ liên quan đến table
                    tmp.querySelectorAll('table, tr, td, th, col, colgroup').forEach(el => {
                        // Xóa style width/height nếu có
                        if (el.style) {
                            el.style.width = null;
                            el.style.height = null;
                        }

                        // Xóa luôn thuộc tính width/height nếu tồn tại
                        el.removeAttribute('width');
                        el.removeAttribute('height');
                    });

                    e.node.innerHTML = tmp.innerHTML;
                });
            },
            relative_urls: false,
            remove_script_host: false,

            // convert_urls : true,
            document_base_url: window.location.origin,
            file_browser_callback: function (field_name, url, type, win) {
                // from http://andylangton.co.uk/blog/development/get-viewport-size-width-and-height-javascript
                var w = window,
                        d = document,
                        e = d.documentElement,
                        g = d.getElementsByTagName("body")[0],
                        x = w.innerWidth || e.clientWidth || g.clientWidth,
                        y = w.innerHeight || e.clientHeight || g.clientHeight;
                // Url absolute
                // var cmsURL = 'http://localhost/filemanager/show?&field_name='+field_name+'&lang='+tinymce.settings.language;
                // var cmsURL = 'http://localhost/otherfolder/filemanager/show?&field_name='+field_name+'&lang='+tinymce.settings.language;
                var cmsURL =
                        editor_config.path_absolute +
                        "?field_name=" +
                        field_name +
                        "&lang=" +
                        tinymce.settings.language;

                if (type == "image") {
                    cmsURL = cmsURL + "&type=images";
                }

                tinyMCE.activeEditor.windowManager.open({
                    file: cmsURL,
                    title: "Filemanager",
                    width: x * 0.8,
                    height: y * 0.8,
                    resizable: "yes",
                    close_previous: "no"
                });
            }
        };

        editor_config.path_absolute = window.location.origin + "/filemanager";
        var selectors = jQuery("textarea.editor");
        if (selectors.length) {
            selectors.each(function () {
                var id = jQuery(this).attr('id');
                var readonly = jQuery(this).prop('disabled') || jQuery(this).prop('readonly');
                editor_config.selector = "textarea.editor#" + id;
                editor_config.readonly = readonly;
                if (readonly) {
                    editor_config.toolbar1 = false;
                    editor_config.toolbar2 = false;
                    editor_config.toolbar3 = false;
                    editor_config.toolbar = false;
                    editor_config.menubar = false;
                    editor_config.statusbar = false;
                    editor_config.resize = false;
                }
                tinymce.init(editor_config);
            });
        }


    },
    createAlias: function ($str) {
        //       var $str = 'Vì sao các doanh nghiệp nên sử dụng dịch vụ Facebook Ads';
        var searchRegExp = new RegExp(
                /(à|á|ạ|ả|ã|â|ầ|ấ|ậ|ẩ|ẫ|ă|ằ|ắ|ặ|ẳ|ẵ|À|Á|Ạ|Ả|Ã|Â|A|Ầ|Ấ|Ậ|Ẩ|Ẫ|Ă|Ằ|Ắ|Ặ|Ẳ|Ẵ)/g
                );
        $str = $str.replace(searchRegExp, "a");
        $str = $str.replace(new RegExp(/(B)/g), "b");
        $str = $str.replace(new RegExp(/(C)/g), "c");
        $str = $str.replace(new RegExp(/(đ|D|Đ)/g), "d");
        $str = $str.replace(
                new RegExp(/(è|é|ẹ|ẻ|ẽ|ê|ề|ế|ệ|ể|ễ|È|É|Ẹ|E|Ẻ|Ẽ|Ê|Ề|Ế|Ệ|Ể|Ễ)/g),
                "e"
                );
        $str = $str.replace(new RegExp(/(F)/g), "f");
        $str = $str.replace(new RegExp(/(G)/g), "g");
        $str = $str.replace(new RegExp(/(H)/g), "h");
        $str = $str.replace(new RegExp(/(ì|í|ị|ỉ|ĩ|Ì|Í|Ị|Ỉ|Ĩ)/g), "i");
        $str = $str.replace(new RegExp(/(J)/g), "j");
        $str = $str.replace(new RegExp(/(K)/g), "k");
        $str = $str.replace(new RegExp(/(L)/g), "l");
        $str = $str.replace(new RegExp(/(M)/g), "m");
        $str = $str.replace(new RegExp(/(N)/g), "n");
        $str = $str.replace(
                new RegExp(
                        /(ò|ó|ọ|ỏ|õ|ô|ồ|ố|ộ|ổ|ỗ|ơ|ờ|ớ|ợ|ở|ỡ|Ò|Ó|Ọ|Ỏ|Õ|Ô|Ồ|Ố|Ộ|Ổ|Ỗ|O|Ơ|Ờ|Ớ|Ợ|Ở|Ỡ)/g
                        ),
                "o"
                );
        $str = $str.replace(new RegExp(/(P)/g), "p");
        $str = $str.replace(new RegExp(/(Q)/g), "q");
        $str = $str.replace(new RegExp(/(R)/g), "r");
        $str = $str.replace(new RegExp(/(S)/g), "s");
        $str = $str.replace(new RegExp(/(T)/g), "t");
        $str = $str.replace(
                new RegExp(/(ù|ú|ụ|ủ|ũ|ư|ừ|ứ|ự|ử|ữ|Ù|Ú|Ụ|Ủ|Ũ|Ư|Ừ|Ứ|Ự|Ử|Ữ)/g),
                "u"
                );
        $str = $str.replace(new RegExp(/(V)/g), "v");
        $str = $str.replace(new RegExp(/(W)/g), "w");
        $str = $str.replace(new RegExp(/(X)/g), "x");
        $str = $str.replace(new RegExp(/(ỳ|ý|ỵ|ỷ|ỹ|Ỳ|Ý|Ỵ|Ỷ|Ỹ)/g), "y");
        $str = $str.replace(new RegExp(/(Z)/g), "z");

        $str = $str.replace("&#212;", "o");
        $str = $str.replace("&*#39;", "");
        $str = $str.replace("&amp;", "");

        $str = $str.replace("́", "");
        $str = $str.replace("̀", "");
        $str = $str.replace("̉", "");
        $str = $str.replace("̣", "");
        $str = $str.replace("̃", "");
        $str = $str.replace("$", "");
        $str = $str.replace("(*)", "");

        $str = $str.replace(new RegExp(/(\[|\]|\(|\))/g), " "); // truong hop ky tu nay nam o cuoi tranh repace thanh dau - o vi tri cuoi cung
        $str = jQuery.trim($str);
        $str = $str.split(" ").join("-");
        $str = $str.replace(
                new RegExp(
                        /(\!|\@|\#|\%|\^|\&|\*|\_|\+|\=|\<|\>|\?|\/|\,|\.|\;|\÷\:|\'|\"|\“|\”|\~|\`|\{|\}|\|)/g
                        ),
                "-"
                );

        return $str.toLocaleLowerCase();
    },
    getBranches: function ($elem) {
        var $this = jQuery($elem);

        var company = $this.val() ? $this.val() : 0,
                selectedBranch = $this.data("branch")
                ? parseInt($this.data("branch"))
                : 0;
        jQuery.ajax({
            url: "/api/v1/g/get-branches",
            method: "POST",
            data: {company: company, source: "admin"},
            success: function (data) {
                var html = '<option value="">Chọn chi nhánh</option>';
                if (data.items.length) {
                    var selelected = "";
                    for (var $i = 0; $i < data.items.length; $i++) {
                        selelected = data.items[$i].id == selectedBranch ? "selected" : "";
                        html +=
                                '<option value="' +
                                data.items[$i].id +
                                '" ' +
                                selelected +
                                ">" +
                                data.items[$i].name +
                                "</option>";
                    }
                }
                jQuery('select[name="branch"]').html(html);
                jQuery('select[name="branch"]')
                        .trigger("change")
                        .selectpicker("refresh");
            },
        });
    },
    getDepartments: function ($elem) {
        var $this = jQuery($elem);

        var branch = $this.val() ? $this.val() : 0,
                selectedDepartment = $this.data("department")
                ? parseInt($this.data("department"))
                : 0;
        jQuery.ajax({
            url: "/api/v1/g/get-departments",
            method: "POST",
            data: {branch: branch, source: "admin"},
            success: function (data) {
                var html = '<option value="">Chọn phòng ban</option>';
                if (data.items.length) {
                    var selelected = "";
                    for (var $i = 0; $i < data.items.length; $i++) {
                        selelected =
                                data.items[$i].id == selectedDepartment ? "selected" : "";
                        html +=
                                '<option value="' +
                                data.items[$i].id +
                                '" ' +
                                selelected +
                                ">" +
                                data.items[$i].name +
                                "</option>";
                    }
                }
                jQuery('select[name="department"]').html(html);
                jQuery('select[name="department"]').selectpicker("refresh");
            },
        });
    },
    viewAssignment() {
        var $month = jQuery('[name="month"]').val();
        if (!$month) {
            jQuery(".assignment-staff").text("Chọn vui lòng chọn tháng");
            return false;
        }
        var $branch = jQuery('[name="branch"]').val();
        if (!$branch) {
            jQuery(".assignment-staff").text("Chọn vui lòng chọn chi nhánh");
            return false;
        }
        var $itemid = jQuery('[name="id"]').val();
        jQuery.ajax({
            url: "/admin/assignment/load-assignment",
            method: "POST",
            data: {
                branch: $branch,
                month: $month,
                source: "admin",
                itemid: $itemid,
            },
            success: function (data) {
                jQuery(".assignment-staff").html(data.html);
                jQuery(".assignment-staff").find(".selectpicker").selectpicker();
            },
            error: function (data) {
                console.log("error", data);
            },
        });
    },
    changeActionForm: function () {
        var $action = jQuery("#bulkaction").val();
        if ($action) {
            jQuery("#bulkaction")
                    .parents("form")
                    .attr({action: $action, method: "post"})
                    .submit();
            return true;
        }
        return false;
    },
    minicolors: function () {
        if (jQuery('input.minicolors').length) {
            jQuery('input.minicolors').each(function () {
                var $this = jQuery(this);
                $this.minicolors({
                    control: $this.attr('data-control') || 'hue',
                    defaultValue: $this.attr('data-defaultValue') || '',
                    format: $this.attr('data-format') || 'hex',
                    keywords: $this.attr('data-keywords') || '',
                    inline: $this.attr('data-inline') === 'true',
                    letterCase: $this.attr('data-letterCase') || 'lowercase',
                    opacity: $this.attr('data-opacity'),
                    position: $this.attr('data-position') || 'bottom',
                    swatches: $this.attr('data-swatches') ? $this.attr('data-swatches').split('|') : [],
                    change: function (value, opacity) {
                        if (!value)
                            return;
                        if (opacity)
                            value += ', ' + opacity;
                        if (typeof console === 'object') {
                            console.log(value);
                        }
                    },
                    theme: 'bootstrap'
                });

            });
        }
    },
};
function removeItemGallery($elem) {
    var $fieldset = jQuery($elem).parents(".form-group");
    jQuery($elem).parent(".thumbnail-inner").remove();
    var allimage = [];
     $fieldset.find(".thumbnail.thumbnailmultiple img").each(function () {
        allimage.push(jQuery(this).attr("src"));
    });
    $fieldset.find(".mediafilename").val(JSON.stringify(allimage));
    if (!$fieldset.find(".thumbnail.thumbnailmultiple").find(".thumbnail-inner").length) {
        $fieldset.find(".thumbnail.thumbnailmultiple").remove();
    }
}
function setData(data) {
    // ham bat buoc cua filemanager
    if (data.length > 0) {
        var fileManagerObj = jQuery(App.fileManagerObj);
        if (fileManagerObj.data("is-multiple") == 1) {
            var allow = fileManagerObj.data("accept").split(",");
            var filetype = fileManagerObj.data("file-type");
            for (var $i = 0; $i < data.length; $i++) {
                var $file = data[$i];
                var $index = jQuery.inArray($file.filetype, allow);
                if ($index >= 0) {
                    if (filetype == "image") {
                        console.log(
                                fileManagerObj
                                .parents(".form-group")
                                .find(".thumbnail.thumbnailmultiple").length
                                );
                        if (
                                fileManagerObj
                                .parents(".form-group")
                                .find(".thumbnail.thumbnailmultiple").length
                                ) {
                            fileManagerObj
                                    .parents(".form-group")
                                    .find(".thumbnail.thumbnailmultiple")
                                    .append(
                                            '<div class="thumbnail-inner"><a class="close" onclick="removeItemGallery(this)"><i class="fa fa-times"></i></a><img class="img-responsive img-fluid" alt="" src="' +
                                            $file.url +
                                            '" /></div>'
                                            );
                        } else {
                            fileManagerObj
                                    .parents(".form-group")
                                    .find(".checktoremove")
                                    .before(
                                            '<div class="thumbnail thumbnailmultiple"><div class="thumbnail-inner" ><a class="close" onclick="removeItemGallery(this)"><i class="fa fa-times"></i></a><img class="img-responsive img-fluid" alt="" src="' +
                                            $file.url +
                                            '" /></div></div>'
                                            );
                            sortListGallaries();
                        }
                    }
                }
            }
            var allimage = [];
            fileManagerObj.parents(".form-group").find(".thumbnail.thumbnailmultiple img").each(function () {
                allimage.push(jQuery(this).attr("src"));
            });
            fileManagerObj
                    .parents(".form-group")
                    .find(".mediafilename")
                    .val(JSON.stringify(allimage));
            fileManagerObj
                    .parents(".form-group")
                    .find(".checktoremove")
                    .removeClass("hidden")
                    .addClass("btn-block");
        } else {
            var $file = data[0];
            var allow = fileManagerObj.data("accept")
                    ? fileManagerObj.data("accept").split(",")
                    : "*";
            var filetype = fileManagerObj.data("file-type");
            var $index = allow == "*" ? 0 : jQuery.inArray($file.filetype, allow);
            if ($index >= 0) {
                var viewfile = fileManagerObj.parent().find(".viewfile");

                if (viewfile.length) {
                    if (filetype == "image") {
                        if (viewfile.find(".thumbnail").length) {
                            viewfile.find(".thumbnail img").attr("src", $file.url);
                        } else {
                            viewfile.append(
                                    '<div class="thumbnail"><img class="img-responsive img-fluid" width="150" alt="" src="' +
                                    $file.url +
                                    '"></div>'
                                    );
                        }
                    } else {
                        var $a =
                                '<a href="/' +
                                $file.url +
                                '" target="_blank">' +
                                $file.filename +
                                " (" +
                                $file.filesize +
                                ")" +
                                "</a>";
                        if (viewfile.find(".downloadfile").length) {
                            viewfile.find(".downloadfile").html($a);
                        } else {
                            viewfile.append('<div class="downloadfile">' + $a + "</div>");
                        }
                    }
                    console.log(viewfile.find(".mediafilename"));
                    viewfile.find(".mediafilename").val($file.url);
                } else {
                    if (filetype == "image") {
                        if (
                                fileManagerObj.parents(".form-group").find(".thumbnail").length
                                ) {
                            fileManagerObj
                                    .parents(".form-group")
                                    .find(".thumbnail img")
                                    .attr("src", $file.url);
                        } else {
                            fileManagerObj
                                    .parents(".form-group")
                                    .find(".checktoremove")
                                    .before(
                                            '<div class="thumbnail"><img class="img-responsive img-fluid" alt="" src="' +
                                            $file.url +
                                            '"></div>'
                                            );
                        }
                    } else {
                        var $a =
                                '<a href="/' +
                                $file.url +
                                '" target="_blank">' +
                                $file.filename +
                                " (" +
                                $file.filesize +
                                ")" +
                                "</a>";
                        if (
                                fileManagerObj.parents(".form-group").find(".downloadfile").length
                                ) {
                            fileManagerObj
                                    .parents(".form-group")
                                    .find(".downloadfile")
                                    .html($a);
                        } else {
                            fileManagerObj
                                    .parents(".form-group")
                                    .find(".checktoremove")
                                    .before('<div class="downloadfile">' + $a + "</div>");
                        }
                    }
                    fileManagerObj
                            .parents(".form-group")
                            .find(".mediafilename")
                            .val($file.url);
                    fileManagerObj
                            .parents(".form-group")
                            .find(".checktoremove")
                            .removeClass("hidden")
                            .addClass("btn-block");
                }
            }
        }
    }
    oWindow = null;
}
function isWysiwygareaAvailable() {
    // If in development mode, then the wysiwygarea must be available.
    // Split REV into two strings so builder does not replace it :D.\
    if (CKEDITOR.revision == "%RE" + "V%") {
        return true;
    }

    return !!CKEDITOR.plugins.get("wysiwygarea");
}
var autosave = false;
function catchSubmit() {
    jQuery("#Form").submit(function (event) {
        var $this = jQuery(this);
        if (autosave) {
            event.preventDefault();
            var data = $this.serialize();
            data += "&autosave=1";
            if (!jQuery('[name="name"]').val().length) {
                return false;
            }
            jQuery.ajax({
                url: window.location.href,
                method: "POST",
                data: data,
                success: function (res) {
                    jQuery('input[name="id"]').val(res);
                },
                error: function () {
                    console.log("xx");
                },
            });
            autosave = false;
        } else {
            return submitForm("#Form");
        }
    });
}
function submitForm(form) {
    if (typeof removeHightlight != "undefined") {
        return removeHightlight();
    }
}

function sortListGallaries() {

    var el = jQuery(".thumbnailmultiple");
    var _el = null;
    el.each((key, element) => {
        _el = element;
    });
    if (el.parents('.form-group').hasClass('disabled')) {
        return false
    }
    var elem = _el ?? el;
    if (elem.length) {
        var sortable = new Sortable(_el ?? el, {
            onChange: function (evt) {

                var imageUrls = [];
                jQuery(".thumbnailmultiple")
                        .find("img")
                        .each(function () {
                            var src = jQuery(this).attr("src");
                            imageUrls.push(src);
                        });
                var cleanedUrls = imageUrls.map(function (url) {
                    return url.replace(/^\//, "");
                });
                var jsonValue = JSON.stringify(cleanedUrls);

                var $input = $(".sort-gallery .mediafilename");

                $input.val(jsonValue);
            },
        });
    }
}

function removeField(button) {
    var cardBody = button.closest(".card-body");

    var fieldContainers = cardBody.querySelectorAll(".field-container");

    if (fieldContainers.length > 1) {
        var fieldContainer = button.closest(".field-container");
        if (fieldContainer) {
            fieldContainer.parentNode.removeChild(fieldContainer);
        }
    }
}

function toggleSortList(element) {
    $(`.${element}`).find('.content-body').toggle();
}

function toggleAction() {
    $(".attributeset-config .card-body").toggle();
}

function showRenameInput(element) {

    var container = $(element).closest('.container-title');
    console.log($(container));
    var input = container.find('input[type="text"]');
    var title = container.find('.title-cate');

    input.removeClass('d-none');
    title.addClass('d-none')
}




jQuery(document).ready(function () {
    // jQuery(".conversation_detail").mCustomScrollbar();
    App.initValidate();
    App.initEvent();
    App.customAlert();
    App.datetimePicker();
    App.preview();
    App.stickyFooter();
    //    App.initEditor(); //add on
    App.initEditorTinymce(); //add on
    App.popover(); //add on
    App.minicolors();
    if (jQuery("[data-trigger]").length) {
        jQuery("[data-trigger]").each(function () {
            jQuery(this).trigger(jQuery(this).data("trigger"));
        });
    }
    catchSubmit();
    if (jQuery(".lightgallery").length) {
        jQuery(".lightgallery").lightGallery();
    }
    sortListGallaries();



    //    if (jQuery('#editor1').length) {
    //
    //        function savecomtent() {
    //
    //            autosave = true;
    //            jQuery('#Form').submit();
    //        }
    //        setInterval(function () {
    //            var doc = tinymce.get("editor1").getContent();
    //            tinymce.get("editor1").setContent(doc);
    //            jQuery('#editor1').val(doc);
    //            savecomtent();
    //        }, 30000);
    //    }
    jQuery("video, audio").each(function () {
        jQuery(this).mediaelementplayer({
            // Configuration
            success: function (media) {
                var isNative = /html5|native/i.test(media.rendererName);
                var isYoutube = ~media.rendererName.indexOf("youtube");
                // etc.
            },
        });
    });
});
