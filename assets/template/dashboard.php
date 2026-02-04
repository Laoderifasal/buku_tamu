<script>
<?php
$hari = [];
$jumlah_tamu = [];


for ($i = 6; $i >= 0; $i--) {
    $tanggal = date('m-d', strtotime(date('Y-m-d') . " -$i days"));
    $hari[] = $tanggal;
}

$query = "SELECT
    DATE_FORMAT(waktu, '%m-%d') AS tanggal,
    SUM(jumlah) AS jumlah_tamu
FROM
    tamu
WHERE
    waktu >= CURDATE() - INTERVAL 6 DAY
GROUP BY
    tanggal
ORDER BY
    tanggal DESC
";

$sql = mysqli_query($conn, $query);

while($data = mysqli_fetch_array($sql)){
  $resultArray[] = $data;
}

foreach ($hari as $tanggal) {
    $data_tanggal = array_filter($resultArray, function ($item) use ($tanggal) {
        return $item['tanggal'] == $tanggal;
    });

    if (!empty($data_tanggal)) {
        $jumlah_tamu[$tanggal] = reset($data_tanggal)['jumlah_tamu'];
    } else {
        $jumlah_tamu[$tanggal] = 0;
    }
}

?>
var dailyData = [<?= "\"".implode('", "', $jumlah_tamu)."\""?>];
var dailyLabel = [<?= "\"".implode('", "', $hari)."\"" ?>];
var maxDataDaily = <?= max($jumlah_tamu)?>;

<?php
$tahun = date('Y');
$bulan = [];

for ($i = 1; $i <= 12; $i++) {
    $bulan[] = $tahun . '-' . sprintf('%02d', $i);
}

$jumlah_tamu1 = [];

$query1 = "SELECT
    DATE_FORMAT(waktu, '%Y-%m') AS bulan,
    SUM(jumlah) AS jumlah_tamu
FROM
    tamu
WHERE
    waktu >= CURDATE() - INTERVAL 12 MONTH
GROUP BY
    bulan
ORDER BY
    bulan DESC
";

$sql1 = mysqli_query($conn, $query1);

while($data1 = mysqli_fetch_array($sql1)){
  $resultArray1[] = $data1;
}

foreach ($bulan as $tanggal1) {
    $data_tanggal1 = array_filter($resultArray1, function ($item1) use ($tanggal1) {
        return $item1['bulan'] == $tanggal1;
    });

    if (!empty($data_tanggal1)) {
        $jumlah_tamu1[$tanggal1] = reset($data_tanggal1)['jumlah_tamu'];
    } else {
        $jumlah_tamu1[$tanggal1] = 0;
    }
}
?>

var monthlyData = [<?= "\"".implode('", "', $jumlah_tamu1)."\""?>];
var monthlyLabel = [
    "Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"
];
var maxDataMonthly = <?= max($jumlah_tamu1) ?>;

var chartData = {
    series: [{
        name: "Jumlah tamu hari ini",
        data: dailyData
    }],
    chart: {
        type: "bar",
        height: 345,
        offsetX: -15,
        toolbar: {
            show: true
        },
        foreColor: "#adb0bb",
        fontFamily: 'inherit',
        sparkline: {
            enabled: false
        },
    },


    colors: ["#025198", "#49BEFF"],


    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: "35%",
            borderRadius: [6],
            borderRadiusApplication: 'end',
            borderRadiusWhenStacked: 'all'
        },
    },
    markers: {
        size: 0
    },

    dataLabels: {
        enabled: false,
    },


    legend: {
        show: false,
    },


    grid: {
        borderColor: "rgba(0,0,0,0.1)",
        strokeDashArray: 3,
        xaxis: {
            lines: {
                show: false,
            },
        },
    },

    xaxis: {
        type: "category",
        categories: dailyLabel,
        labels: {
            style: {
                cssClass: "grey--text lighten-2--text fill-color"
            },
        },
    },


    yaxis: {
        show: true,
        min: 0,
        max: maxDataDaily,
        tickAmount: 4,
        labels: {
            style: {
                cssClass: "grey--text lighten-2--text fill-color",
            },
        },
    },
    stroke: {
        show: true,
        width: 3,
        lineCap: "butt",
        colors: ["transparent"],
    },


    tooltip: {
        theme: "light"
    },

    responsive: [{
        breakpoint: 600,
        options: {
            plotOptions: {
                bar: {
                    borderRadius: 3,
                }
            },
        }
    }]
};

var chart = new ApexCharts(document.querySelector("#chart"), chartData);
chart.render();

function updateChart() {
    console.log("updateChart called");
    var selectedValue = document.getElementById("grafik").value;

    if (selectedValue === "1") {
        updateChartData(dailyData, dailyLabel, "Jumlah tamu hari ini", maxDataDaily);
    } else if (selectedValue === "2") {
        updateChartData(monthlyData, monthlyLabel, "Jumlah tamu bulan ini", maxDataMonthly);
    }

    console.log("Check yaxis.max after update:", chart.yaxis.max);
}

function updateChartData(data, label, name, max) {
    console.log("Updating chart data");
    console.log("Updated yaxis.max:", chartData.yaxis.max);

    console.log("Updating chart options");
    chart.updateOptions({

        series: [{
            name: name,
            data: data
        }],
        xaxis: {
            categories: label,
        },
        yaxis: {
            max: max
        }
    });
}


$(function() {
    // =====================================
    // Profit
    // =====================================



    // =====================================
    // Breakup
    // =====================================
    var breakup = {
        color: "#adb5bd",
        series: [38, 40, 25],
        labels: ["2022", "2021", "2020"],
        chart: {
            width: 180,
            type: "donut",
            fontFamily: "Plus Jakarta Sans', sans-serif",
            foreColor: "#adb0bb",
        },
        plotOptions: {
            pie: {
                startAngle: 0,
                endAngle: 360,
                donut: {
                    size: '75%',
                },
            },
        },
        stroke: {
            show: false,
        },

        dataLabels: {
            enabled: false,
        },

        legend: {
            show: false,
        },
        colors: ["#025198", "#ecf2ff", "#F9F9FD"],

        responsive: [{
            breakpoint: 991,
            options: {
                chart: {
                    width: 150,
                },
            },
        }, ],
        tooltip: {
            theme: "dark",
            fillSeriesColor: false,
        },
    };

    var chart = new ApexCharts(document.querySelector("#breakup"), breakup);
    chart.render();

    // =====================================
    // Earning
    // =====================================
    var earning = {
        chart: {
            id: "sparkline3",
            type: "area",
            height: 60,
            sparkline: {
                enabled: true,
            },
            group: "sparklines",
            fontFamily: "Plus Jakarta Sans', sans-serif",
            foreColor: "#adb0bb",
        },
        series: [{
            name: "Earnings",
            color: "#49BEFF",
            data: [25, 66, 20, 40, 12, 58, 20],
        }, ],
        stroke: {
            curve: "smooth",
            width: 2,
        },
        fill: {
            colors: ["#f3feff"],
            type: "solid",
            opacity: 0.05,
        },

        markers: {
            size: 0,
        },
        tooltip: {
            theme: "dark",
            fixed: {
                enabled: true,
                position: "right",
            },
            x: {
                show: false,
            },
        },
    };
    new ApexCharts(document.querySelector("#earning"), earning).render();
})
</script>