import ApexCharts from "apexcharts";
import { route } from "ziggy-js";

// getDataDashboard();
// getYear();

function commaSeparateNumber(val) {
    // remove sign if negative
    var sign = 1;

    if (val === undefined) {
        return 0;
    } else {
        if (val < 0) {
            sign = -1;
            val = -val;
        }

        // trim the number decimal point if it exists
        let num = val.toString().includes(".")
            ? val.toString().split(".")[0]
            : val.toString();

        while (/(\d+)(\d{3})/.test(num.toString())) {
            // insert comma to 4th last position to the match number
            num = num.toString().replace(/(\d+)(\d{3})/, "$1" + "," + "$2");
        }

        // add number after decimal point
        if (val.toString().includes(".")) {
            num = num + "." + val.toString().split(".")[1];
        }

        // return result with - sign if negative
        return sign < 0 ? "-" + num : num;
    }
}

getYear(); // Ambil list tahun saat halaman dimuat
// Trigger fetch data saat select berubah
$(document).on("change", "#year-select", function () {
    const selectedYear = $(this).val();
    if (selectedYear) {
        getDataDashboard(selectedYear);
    }
});

function getYear() {
    $.ajax({
        type: "GET",
        url: route("dashboard.admin.monitoring.getYear"),
        dataType: "json",
        success: function (response) {
            if (response && response.years) {
                let years = response.years;
                let currentYear = new Date().getFullYear();
                let html = "<option value='' disabled>Pilih Tahun</option>";
                years.forEach((year) => {
                    html += `<option value="${year.tahun}" ${
                        year.tahun == currentYear ? "selected" : ""
                    }>${year.tahun}</option>`;
                });

                $("#year-select").html(html);

                // Langsung load data berdasarkan tahun sekarang
                getDataDashboard(currentYear);
            }
        },
        error: function (xhr) {
            console.error("Gagal memuat data tahun:", xhr.responseText);
        },
    });
}

function getDataDashboard(year) {
    const spinner = () =>
        `<div class="w-8 h-8 border-4 border-t-transparent border-white rounded-full animate-spin"></div>`;
    const smallSpinner = `<div class="w-6 h-6 md:w-8 md:h-8 border-4 border-t-transparent border-primary rounded-full animate-spin mx-auto" id="chart-loading"></div>`;
    $("#title-grafik").text("Grafik Pengaduan Masyarakat Tahun " + year);
    const fields = [
        "#total-pengaduan",
        "#belum-direspon",
        "#sedang_ditindak",
        "#data-belum-lengkap",
        "#sedang-ditindaklanjuti",
        "#pengaduan-selesai",
        "#sudah-ditindaklanjuti",
        "#direspon-lebih-24jam",
        "#selesai-berdasarkan-hari",
    ];
    fields.forEach((id) => $(id).html(spinner()));

    $("#myChart").html(smallSpinner);

    $.ajax({
        url: route("dashboard.admin.monitoring.getDataDashboardPenganduan"),
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content"),
        },
        data: { tahun: year },
        success: function (response) {
            if (response && response.data) {
                const data = response.data;
                const pengaduanByDay = data.pengaduanByDay || [];
                const dataGrafik = data.topPengaduan || [];

                $("#total-pengaduan").text(
                    commaSeparateNumber(data.total || 0)
                );
                $("#belum-direspon").text(
                    commaSeparateNumber(data.belum_direspon || 0)
                );
                $("#sedang_ditindak").text(
                    commaSeparateNumber(data.sedang_ditindak || 0)
                );
                $("#data-belum-lengkap").text(
                    commaSeparateNumber(data.pengaduan_tunda || 0)
                );
                $("#sedang-ditindaklanjuti").text(
                    commaSeparateNumber(data.sedang_ditindak || 0)
                );
                $("#pengaduan-selesai").text(
                    commaSeparateNumber(data.selesai || 0)
                );
                $("#sudah-ditindaklanjuti").text(
                    commaSeparateNumber(data.sudah_ditindak || 0)
                );
                $("#direspon-lebih-24jam").text(
                    commaSeparateNumber(data.lebih_24jam || 0)
                );

                let render = "";
                pengaduanByDay.forEach((p) => {
                    render += `
                        <div class="flex-1 bg-white/10 rounded-lg p-3 md:p-4">
                            <div class="count text-center text-white font-bold text-2xl md:text-3xl mb-1">
                                ${commaSeparateNumber(p.count || 0)}
                            </div>
                            <div class="text-center text-white font-medium text-xs md:text-sm">
                                ${p.group_hari_respon_keluhan}
                            </div>
                        </div>`;
                });
                $("#selesai-berdasarkan-hari").html(render);

                chartTopPengaduan(dataGrafik);
            } else {
                console.warn("Data dashboard tidak ditemukan.");
            }
        },
        error: function (xhr, status, error) {
            console.error("Gagal memuat data dashboard:", error);
            console.log(xhr.responseText);

            const errorHtml = `<span class="text-red-500">Error</span>`;
            fields.forEach((id) => $(id).html(errorHtml));
        },
    });
}

function chartTopPengaduan(data) {
    let seriesData = data.map((d) => d.count);
    let categories = data.map((d) => d.instansi); // Define categories from data
    let wrappedCategories = categories.map((instansi) => {
        const words = instansi.split(" ");
        const mid = Math.ceil(words.length / 2);
        return [
            words.slice(0, mid).join(" "),
            words.slice(mid).join(" ")
        ];
    });

    // Kemudian gunakan wrappedCategories langsung sebagai categories di chart
    categories = wrappedCategories;

    console.log(categories);



    if (document.querySelector("#myChart")) {
        document.querySelector("#myChart").innerHTML = ""; // clear chart container
    }

    const options = {
        series: [
            {
                name: "Jumlah Pengaduan",
                data: seriesData,
            },
        ],
        chart: {
            type: "bar",
            height: 400,
        },
        plotOptions: {
            bar: {
                borderRadius: 6,
                borderRadiusApplication: "end",
                horizontal: true,
                barHeight: "70%",
            },
        },
        dataLabels: {
            enabled: true,
            formatter: (val) => commaSeparateNumber(val),
            style: {
                fontSize: "12px",
            },
        },
        xaxis: {
            categories: categories,
            title: {
                text: "Jumlah Pengaduan",
            },
            labels: {
                style: {
                    fontSize: "10px",
                    fontFamily: "Arial",
                    fontWidth: 600,
                },
            },
        },
        yaxis: {
            title: {
                text: "Instansi/OPD",
                style: {
                    fontSize: "14px",
                    fontWeight: 600,
                },
            },
            labels: {
                maxWidth: 360,
                style: {
                    fontSize: "10px",
                    fontFamily: "Arial",
                },
            },
        },
        tooltip: {
            y: {
                formatter: (val) => commaSeparateNumber(val),
                title: {
                    formatter: () => "Jumlah",
                },
            },
        },
        colors: ["#3b82f6"],
        title: {
            text: "TOP 10 Pengaduan Terbanyak berdasarkan OPD",
            align: "center",
            style: {
                fontSize: "16px",
                fontWeight: 600,
            },
        },
    };

    const chart = new ApexCharts(document.querySelector("#myChart"), options);
    chart.render();
}
