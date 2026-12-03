    function buttonProcess(isProcess = true) {
        const btnSimpanWithProcess = document.querySelector('.label-btn-simpan');
        if (isProcess) {
            if(btnSimpanWithProcess){
                btnSimpanWithProcess.style.setProperty('display', 'none');
                document.querySelector('.wait-save').style.setProperty('display', 'block');
                const button = document.querySelector('.btn-simpan');
                button.disabled = true;
            }
        } else {
            if(btnSimpanWithProcess){
                btnSimpanWithProcess.style.setProperty('display', 'block');
                document.querySelector('.wait-save').style.setProperty('display', 'none');
                const button = document.querySelector('.btn-simpan');
                button.disabled = false;
            }
        }
    }

    function swalWithConfirmation(title, text, confirmButton, fn, titleSuccess, textSuccess, callURL = false) {
        Swal.fire({
            title: title,
            text: text,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: confirmButton,
            reverseButtons: true
        }).then((result) => {
            if (result.isConfirmed) {
                if (!callURL) {
                    fn();
                    swalConfirmOK(titleSuccess, textSuccess, false)
                }
                if (callURL) {
                    (async () => {
                        buttonProcess();
                        let response = await fn();
                        console.log(response);
                        if (response.success) {
                            let nextUrl = response.data.nextURL ?? null
                            buttonProcess(false);
                            swalConfirmOK(titleSuccess, textSuccess, true, nextUrl)
                        } else {
                            buttonProcess(false);
                            if (response.code == 422) {
                                swalFailedOK("Gagal", response.message, response.data, true)
                            } else {
                                swalFailedOK("Gagal", response.message, null)
                            }
                        }
                    })()
                }
            }
        })
    }

    function swalConfirmOK(titleSuccess, textSuccess, refreshPage = true, nextUrl = null) {
        Swal.fire({
            title: titleSuccess,
            text: textSuccess,
            icon: 'success',
        }).then((result) => {
            if (result.isConfirmed) {
                if (nextUrl === null && refreshPage) {
                    location.assign(window.location.href);
                } else if (nextUrl !== null && refreshPage) {
                    location.assign(nextUrl);
                }
            }
        })
    }

    function swalFailedOK(titleFailed, textFailed, data, isValidation = false) {
        Swal.fire({
            title: titleFailed,
            text: textFailed,
            icon: 'error',
        }).then((result) => {
            if (result.isConfirmed) {
                if (data !== null && isValidation) {
                    showErrorForm(data)
                }
            }
        })
    }

    function showErrorForm(dataValidation) {
        // for (var i = 0; i < dataValidation.length; i++) {
        //     console.log(dataValidation[i]);
        // }
        // let el = document.querySelector(`[name=${index}]`)
        //     el.classList.add('is-invalid');
        //     el.afer(`<div class="invalid-feedback">${data[0]}</div>`)
    }

    async function serviceKeluar() {
        try {
            const token = "{{ csrf_token() }}"
            const response = await fetch(
                "{{ route('auth.logout') }}", {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": token
                    },
                });
            const data = await response.json();
            return data;
        } catch (err) {
            console.log(err);
        }
    }

    // document.querySelector('.sign-out').addEventListener('click', async (event) => {
    //     event.preventDefault();
    //     swalWithConfirmation("Keluar?",
    //         "Apakah Anda Yakin Keluar?",
    //         "Ya, Keluar",
    //         serviceKeluar,
    //         "Berhasil", "", true);

    // });

    var current = window.location.href;
    // console.log(current);
    // if (current === ""){
    //     return ""
    // };
    // var menuItems = document.querySelectorAll('.menu-item a');
    // console.log(menuItems);
    // for (var i = 0, len = menuItems.length; i < len; i++) {
    //     if (menuItems[i].getAttribute("href").indexOf(current) !== -1) {
    //         menuItems[i].className += " active";
    //         document.querySelector('.active').closest('.menu-accordion').classList.add('here');
    //         document.querySelector('.active').closest('.menu-accordion').classList.add('show');
    //     }
    // }
    let currentUrl = window.location.href;
    let listMenu = $("#kt_aside .menu-item a").each(function() {
        let href = $(this).attr("href");
        let isActive = currentUrl == href;
        if (isActive)
        {
            $(this).addClass("active");
            $(this).parents(".menu-sub-accordion").addClass("show");
            $(this).parents(".menu-accordion").addClass("show");
        }
    });

    function validation_form(error, form_id) {
        var errors = error.responseJSON.errors;

        var i = 1;
        for (var item in errors) {
            $("#" + form_id + " #fb_" + item).text(errors[item][0]);
            $("#" + form_id + " #fb_" + item).slideDown(i * 50 + 125);
            i++;
        }
    }

    function reset_form(form_id, is_reset = 1) {
        let i = 1;
        $("#" + form_id + " .form_feedback").each(function () {
            let id_feedback = $(this).attr("id");
            let id_input = id_feedback.substring(3);
            let input_type = $("#" + form_id + " #" + id_input).data("type");
            let is_skip = $("#" + form_id + " #" + id_input).data("skip");
            let is_hidden = $("#" + form_id + " #" + id_input).data("is-hidden");
            let default_value = $("#" + form_id + " #" + id_input).data("default-value");

            if (is_skip != undefined && is_skip == true) {
                return;
            }

            if (is_hidden != undefined && is_hidden == true && is_reset == 1) {
                $("#" + form_id + " #div_" + id_input).slideUp(250);
            }

            $("#" + form_id + " #" + id_feedback).slideUp(i * 50 + 125);
            $("#" + form_id + " #" + id_feedback).text("");

            if (is_reset) {
                let value = "";
                if (default_value != undefined) {
                    value = default_value;
                }
                switch (input_type) {
                    case "text":
                        $("#" + form_id + " #" + id_input).val(value).trigger("input");
                        break;

                    case "textarea":
                        $("#" + form_id + " #" + id_input).val(value);
                        break;

                    case "switch":
                    case "checkbox":
                        $("#" + form_id + " #" + id_input).prop("checked", false).trigger("change");
                        break;

                    case "select2":
                        $("#" + form_id + " #" + id_input)
                            .val(value)
                            .trigger("change");
                        break;

                    case "file":
                        $("#" + form_id + " #" + id_input)
                            .val(value);
                        break;
                }
            }

            i++;
        });
    }

    function search_object(_object, _key, _value) {
        let obj = _object.find((o) => o[_key] === _value);
        return obj;
    }

    function search_index_object(_object, _key, _value) {
        var index = -1;
        _object.find((o, i) => {
            if (o[_key] === _value) {
                // console.log(i);
                index = i;
                return;
            }
        });
        return index;
    }

    function helpCurrency(value='', logo_currency='', pemisah='.', pemisah_sen=',', end='') {
        value = String(value);
        if(value == '' || value == 'null'){
            value = '0';
        }

        var split_value = value.split(".");

        if(end != ''){
            end = pemisah_sen+end;
        }

        if(split_value.length > 1){
            if(split_value[1].length == 1){
                end = pemisah_sen+split_value[1]+'0';
            }else{
                end = pemisah_sen+split_value[1];
            }
        }

        return logo_currency + split_value[0].split("").reverse().reduce(function(acc, value, i, orig) {
            return  value=="-" ? acc : value + (i && !(i % 3) ? pemisah : "") + acc;
        }, "") + end;
    }

    function sortArray(object_name, keyName) {
        if (object_name.length < 2) {
            return object_name;
        }
        let byName = object_name.slice(0);
        byName.sort(function(a, b) {
            var x = a[keyName].toLowerCase();
            var y = b[keyName].toLowerCase();
            return x < y ? -1 : x > y ? 1 : 0;
        });
        return byName;
    }
