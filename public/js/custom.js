(function ($) {
    "use strict";

    // Page loading animation
    $(window).on("load", function () {
        $("#js-preloader").addClass("loaded");
    });

    // Navbar berubah bentuk (sudut bawah membulat) pas di-scroll ngelewatin
    // tinggi Hero -- CUMA berlaku di halaman yang ada ".header-text" (Hero),
    // yaitu landing page. Di halaman lain otomatis nggak ngefek apa-apa,
    // soalnya .header-text emang nggak ada di situ.
    $(window).scroll(function () {
        var scroll = $(window).scrollTop();
        var box = $(".header-text").height();
        var header = $("header").height();

        if (box && scroll >= box - header) {
            $("header").addClass("header-scrolled");
        } else {
            $("header").removeClass("header-scrolled");
        }
    });

    var width = $(window).width();
    $(window).resize(function () {
        if (width > 767 && $(window).width() < 767) {
            location.reload();
        } else if (width < 767 && $(window).width() > 767) {
            location.reload();
        }
    });

    // Category Apps Filter (Navbar And Search)

    const elem = document.querySelector(".event_box");
    const filtersElem = document.querySelector(".event_filter");
    const searchInput = document.getElementById("searchInput");
    let timeout,
        inactivityTimeout,
        currentIndex = 0,
        autoSwitching = true;

    if (elem && filtersElem && searchInput) {
        // CATATAN: dulu di sini ada Isotope buat efek masonry (posisi card
        // pakai position:absolute), tapi itu sering numpuk/berantakan kalau
        // tinggi card berubah-ubah (misal box deskripsi yang bisa di-scroll).
        // Diganti pakai grid CSS biasa (di HTML-nya, class "grid" di #card-app)
        // -- browser yang atur layout-nya, jauh lebih stabil, nggak perlu JS.

        const filterLinks = filtersElem.querySelectorAll("a");

        function updateFilter(filterValue = "", index = 0) {
            filtersElem
                .querySelector(".is_active")
                .classList.remove("is_active");
            filterLinks[index].classList.add("is_active");
            loadApplication(searchInput.value, filterValue);
            currentIndex = index;
        }

        function resetAutoSwitchingTimer() {
            // untuk mengecek apabila tidak ada aktifitas oleh user maka autoSwitching akan diaktifkan
            autoSwitching = false;
            clearTimeout(inactivityTimeout);
            inactivityTimeout = setTimeout(() => {
                autoSwitching = true;

                // mengosongkan input search
                if (searchInput) {
                    searchInput.value = "";
                }
            }, 10000);
        }

        filtersElem.addEventListener("click", (event) => {
            if (event.target.matches("a")) {
                event.preventDefault();
                const filterValue = event.target.getAttribute("data-filter");
                updateFilter(
                    filterValue,
                    Array.from(filterLinks).indexOf(event.target)
                );
                resetAutoSwitchingTimer();
            }
        });

        searchInput.addEventListener("keyup", () => {
            clearTimeout(timeout);
            // memberikan delay untuk melakukan pencarian (agar tidak melakukan search per huruf)
            timeout = setTimeout(() => {
                updateFilter("", 0);
                resetAutoSwitchingTimer();
            }, 500);
        });

        // setInterval(() => {
        //     if (autoSwitching) {
        //         currentIndex = (currentIndex + 1) % filterLinks.length;
        //         const nextLink = filterLinks[currentIndex];
        //         const filterValue = nextLink.getAttribute("data-filter");
        //         updateFilter(filterValue, currentIndex);
        //     }
        // }, 5000);
    }

    function loadApplication(layanan = "", categories = "") {
        $.ajax({
            url: "/app-list",
            method: "GET",
            data: { search: layanan, categories: categories },
            success: (data) => {
                const filtersElem = document.querySelector(".event_filter");
                if (filtersElem === null) {
                    return;
                }
                const filterLinks = filtersElem.querySelectorAll("a");

                if (data.length === 1) {
                    let idCategory = data[0].id;
                    filterLinks.forEach((link) => {
                        if (
                            link.getAttribute("id-category") ===
                            idCategory.toString()
                        ) {
                            filtersElem
                                .querySelector(".is_active")
                                .classList.remove("is_active");
                            link.classList.add("is_active");
                        }
                    });
                } else {
                    filtersElem
                        .querySelector(".is_active")
                        .classList.remove("is_active");
                    filterLinks[0].classList.add("is_active");
                }

                elem.innerHTML = data.length
                    ? data
                          .map((category) =>
                              category.applications
                                  .map(
                                      (app) => `
                                    <div class="event_outer ${category.name.toLowerCase()}">
                                        ${app.auth_url}
                                            <div class="hover-scale relative flex h-full items-start gap-4 rounded-3xl p-4" style="background-color: ${category.bg_color}1A; border: 1.5px solid ${category.bg_color}66;">
                                                <span class="absolute -top-3 right-4 rounded-full px-3 py-1 text-[11px] font-bold text-white shadow-sm" style="background-color: ${category.bg_color}">${category.name}</span>
                                                ${
                                                    data[0].is_logged_in == true
                                                        ? `<button class="btn-bookmark" style="position:absolute; top:1.6rem; right:2rem; background:transparent; border:0;" data-id="${app.id}">
                                                    <i class="${
                                                        app.is_bookmark
                                                            ? "fa-solid fa-bookmark"
                                                            : "fa-regular fa-bookmark"
                                                    }" style="color:#4B5563; font-size:1.4rem;"></i>
                                                </button>`
                                                        : ``
                                                }
                                                <div class="flex h-32 w-32 shrink-0 items-center justify-center rounded-xl bg-white">
                                                    <img src="${app.image}" alt="" style="max-height:96px; max-width:96px; object-fit:contain;">
                                                </div>
                                                <div style="min-width:0; flex:1; ${
                                                    data[0].is_logged_in == true
                                                        ? "padding-right:2.75rem;"
                                                        : ""
                                                }">
                                                    <h4 class="mb-2 text-base font-bold text-black-2" style="display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">${app.name}</h4>
                                                    <p class="desc-scroll mb-0 text-xs text-body" style="max-height:80px; overflow-y:auto; padding-right:4px;">${
                                                        app.description || ""
                                                    }</p>
                                                </div>
                                            </div>
                                        </a>
                                    </div>
                    `
                                  )
                                  .join("")
                          )
                          .join("")
                    : '<p class="text-center">Tidak ada hasil ditemukan.</p>';
            },
        });
    }
    $("#card-app").on("click", ".btn-bookmark", function (e) {
        e.preventDefault();

        let id_application = $(this).data("id");
        let icon = $(this).find("i");

        console.log(`Application ID: ${id_application}`);

        // Toggle bookmark icon
        if (icon.hasClass("fa-regular")) {
            icon.removeClass("fa-regular fa-bookmark").addClass(
                "fa-solid fa-bookmark"
            );
        } else {
            icon.removeClass("fa-solid fa-bookmark").addClass(
                "fa-regular fa-bookmark"
            );
        }

        // Optionally, send a request to the server to save/remove the bookmark
        $.ajax({
            type: "POST",
            url: "/set-bookmark", // Replace with your endpoint
            data: {
                application_id: id_application,
                _token: $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                console.log(response.message);
            },
            error: function (xhr) {
                console.error("Error toggling bookmark:", xhr);
            },
        });
    });

    const bannerCount = $(".owl-banner .item").length;
    $(".owl-banner").owlCarousel({
        center: true,
        items: 1,
        loop: bannerCount > 1,
        nav: false,
        dots: bannerCount > 1,
        autoplay: bannerCount > 1,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        margin: 30,
        responsive: {
            992: {
                items: 1,
            },
            1200: {
                items: 1,
            },
        },
    });

    $(".owl-testimonials").owlCarousel({
        center: true,
        items: 1,
        loop: true,
        nav: true,
        navText: [
            '<i class="fa fa-angle-left" aria-hidden="true"></i>',
            '<i class="fa fa-angle-right" aria-hidden="true"></i>',
        ],
        margin: 30,
        responsive: {
            992: {
                items: 1,
            },
            1200: {
                items: 1,
            },
        },
    });

    // Menu Dropdown Toggle
    if ($(".menu-trigger").length) {
        $(".menu-trigger").on("click", function () {
            $(this).toggleClass("active");
            $(".header-area .nav").slideToggle(200);
        });
    }

    // Menu elevator animation
    $(".scroll-to-section a[href*=\\#]:not([href=\\#])").on(
        "click",
        function () {
            if (
                location.pathname.replace(/^\//, "") ==
                    this.pathname.replace(/^\//, "") &&
                location.hostname == this.hostname
            ) {
                var target = $(this.hash);
                target = target.length
                    ? target
                    : $("[name=" + this.hash.slice(1) + "]");
                if (target.length) {
                    var width = $(window).width();
                    if (width < 767) {
                        $(".menu-trigger").removeClass("active");
                        $(".header-area .nav").slideUp(200);
                    }
                    $("html,body").animate(
                        {
                            scrollTop: target.offset().top - 80,
                        },
                        700
                    );
                    return false;
                }
            }
        }
    );

    $(document).ready(function () {
        // Kalau URL bawa ?kategori=... (dipakai link Kesehatan/Pendidikan/dll di footer),
        // langsung filter dari awal -- jangan load "tampilkan semua" dulu baru ganti,
        // soalnya itu bikin keliatan kedip/pindah sekilas.
        const urlParams = new URLSearchParams(window.location.search);
        const kategoriParam = urlParams.get("kategori");
        let handledByFilter = false;

        if (kategoriParam && filtersElem) {
            const target = Array.from(filtersElem.querySelectorAll("a")).find(
                function (a) {
                    const filterAttr = (
                        a.getAttribute("data-filter") || ""
                    )
                        .replace(".", "")
                        .toLowerCase();
                    return filterAttr.includes(kategoriParam.toLowerCase());
                }
            );
            if (target) {
                target.click();
                handledByFilter = true;
            }
        }

        if (!handledByFilter) {
            loadApplication();
        }
        loadPertanyaanSurvey();
        showConfirmationKuesioner();

        $(document).on("scroll", onScroll);

        //smoothscroll
        $('.scroll-to-section a[href^="#"]').on("click", function (e) {
            e.preventDefault();
            var target = this.hash;
            var $target = $(target);

            // Pastikan target adalah elemen DOM

            if ($target.length) {
                $("html, body")
                    .stop()
                    .animate(
                        {
                            scrollTop: $target.offset().top - 79,
                        },
                        500,
                        "swing",
                        function () {
                            // Set window location hash jika target adalah string, bukan objek
                            if (typeof target === "string") {
                                window.location.hash = target;
                            } else {
                                console.error(
                                    "Invalid target for hash:",
                                    target
                                );
                            }
                        }
                    );
            }
        });
    });

    function loadPertanyaanSurvey() {
        $.ajax({
            type: "post",
            url: "/list-pertanyaan-survey",
            dataType: "json",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                console.log(response);
                $("#form-survey").html(response.html);
            },
        });
    }

    $("#isiSurveyBtn").click(function (e) {
        e.preventDefault();

        $("#surveyModal").modal("show");
        $("#surveyModalConfirmation").modal("hide");
    });

    function showConfirmationKuesioner() {
        $.ajax({
            type: "post",
            url: "/cek-nik-survey",
            dataType: "json",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            success: function (response) {
                if (response.status == true) {
                    $("#surveyModalConfirmation").modal("show");
                }
            },
        });
    }

    function onScroll(event) {
        var scrollPos = $(document).scrollTop();
        $(".nav a").each(function () {
            var currLink = $(this);
            var href = currLink.attr("href"); // Ambil nilai href

            // Cek hanya untuk href yang diawali dengan #
            if (href.startsWith("#")) {
                var refElement = $(href); // Dapatkan elemen referensi berdasarkan href

                if (refElement.length) {
                    if (
                        refElement.position().top <= scrollPos &&
                        refElement.position().top + refElement.height() >
                            scrollPos
                    ) {
                        $(".nav a").removeClass("active");
                        currLink.addClass("active");
                    } else {
                        currLink.removeClass("active");
                    }
                } else {
                    console.warn("Reference element not found:", href);
                }
            } else {
                // console.log(`${href} tidak diproses, tidak menggunakan #.`);
            }
        });
    }

    // Pastikan untuk memanggil fungsi ini saat terjadi scroll
    $(document).on("scroll", onScroll);

    // Pastikan untuk memanggil fungsi ini saat terjadi scroll
    $(document).on("scroll", onScroll);

    // Page loading animation
    $(window).on("load", function () {
        if ($(".cover").length) {
            $(".cover").parallax({
                imageSrc: $(".cover").data("image"),
                zIndex: "1",
            });
        }

        $("#preloader").animate(
            {
                opacity: "0",
            },
            600,
            function () {
                setTimeout(function () {
                    $("#preloader").css("visibility", "hidden").fadeOut();
                }, 300);
            }
        );
    });

    const dropdownOpener = $(".main-nav ul.nav .has-sub > a");

    // Open/Close Submenus
    if (dropdownOpener.length) {
        dropdownOpener.each(function () {
            var _this = $(this);

            _this.on("tap click", function (e) {
                var thisItemParent = _this.parent("li"),
                    thisItemParentSiblingsWithDrop =
                        thisItemParent.siblings(".has-sub");

                if (thisItemParent.hasClass("has-sub")) {
                    var submenu = thisItemParent.find("> ul.sub-menu");

                    if (submenu.is(":visible")) {
                        submenu.slideUp(450, "easeInOutQuad");
                        thisItemParent.removeClass("is-open-sub");
                    } else {
                        thisItemParent.addClass("is-open-sub");

                        if (thisItemParentSiblingsWithDrop.length === 0) {
                            thisItemParent
                                .find(".sub-menu")
                                .slideUp(400, "easeInOutQuad", function () {
                                    submenu.slideDown(250, "easeInOutQuad");
                                });
                        } else {
                            thisItemParent
                                .siblings()
                                .removeClass("is-open-sub")
                                .find(".sub-menu")
                                .slideUp(250, "easeInOutQuad", function () {
                                    submenu.slideDown(250, "easeInOutQuad");
                                });
                        }
                    }
                }

                e.preventDefault();
            });
        });
    }
    $("#card-app").on("click", "#cekGamis", function (e) {
        e.preventDefault();
        $("#gamis-text").html("Mohon tunggu beberapa saat.");
        $("#modalGamisLogin").addClass("d-none");

        let url = "/dashboard/cek-gamis";

        $.ajax({
            type: "GET",
            url: url,
            dataType: "json",
            success: function (response) {
                if (response && response.data) {
                    const statusMiskin = response.data.status_miskin
                        ? "Keluarga Miskin"
                        : "Non Keluarga Miskin";
                    const html = `NIK <b>${response.data.nik}</b> Termasuk <b>${statusMiskin}</b>.`;
                    $("#gamis-text").html(html);
                } else {
                    console.error("Unexpected data structure:", response);
                    $("#gamis-text").html(
                        "Data tidak ditemukan atau struktur data tidak sesuai."
                    );
                }
            },
            error: function (xhr, status, error) {
                $("#gamis-text").html("Silahkan login terlebih dahulu.");
                $("#modalGamisLogin").removeClass("d-none");
            },
        });
    });

    $("#surveyForm").submit(function (e) {
        e.preventDefault();

        const $form = $(this);
        const $btnSubmit = $("#btnSubmit");
        const $btnLoading = $("#btnLoading");

        $btnSubmit.addClass("d-none");
        $btnLoading.removeClass("d-none");

        $.ajax({
            url: "/save-survey",
            method: "POST",
            dataType: "json",
            headers: {
                "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
            },
            data: $form.serialize(),
            success: function (response) {
                if (response.status === true) {
                    $("#surveyModal").modal("hide");
                    $("#feedbackModal").modal("show");
                } else {
                    Swal.fire({
                        icon: "error",
                        title: "Gagal",
                        text:
                            response.message ||
                            "Terjadi kesalahan saat menyimpan data.",
                    });
                }
            },
            error: function () {
                Swal.fire({
                    icon: "error",
                    title: "Error",
                    text: "Terjadi kesalahan saat mengirim data survei.",
                });
            },
            complete: function () {
                // Kembalikan tombol ke kondisi awal
                $btnLoading.addClass("d-none");
                $btnSubmit.removeClass("d-none");
            },
        });
    });
})(window.jQuery);