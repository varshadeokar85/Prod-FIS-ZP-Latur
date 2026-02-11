<?php
// Include the database connection file
include('include/conn.php');

// Fetch department names from the departments table
$departmentsQuery = mysqli_query($conn, "SELECT DISTINCT department FROM departments");
if ($departmentsQuery) {
    while ($row = mysqli_fetch_assoc($departmentsQuery)) {
        $categories[] = $row['department'];
        $totalToursData[] = 0; // Initialize tour count for each department
    }
} else {
    echo "Error in departments query: " . mysqli_error($conn);
    exit;
}

// Query to get tour counts from each table
// 1. School Visit (शिक्षण विभाग)

// $get_school = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit");
$get_school = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM school_visit");
if ($get_school) {
    $row_school = mysqli_fetch_assoc($get_school);
    $totalToursData[0] = $row_school['cnt'] ?? 0; // Assign to शिक्षण विभाग
} else {
    echo "Error in school_visit query: " . mysqli_error($conn);
    exit;
}

// 2. Anganwadi Inspection (महिला व बाल विकास कल्याण विभाग)
$get_anganwadi = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM anganwadi_inspection");
if ($get_anganwadi) {
    $row_anganwadi = mysqli_fetch_assoc($get_anganwadi);
    $totalToursData[1] = $row_anganwadi['cnt'] ?? 0; // Assign to महिला व बाल विकास कल्याण विभाग
} else {
    echo "Error in anganwadi_inspection query: " . mysqli_error($conn);
    exit;
}

// 3. Arogya Kendra Visit and Health Subcenter Inspection (आरोग्य विभाग)
$get_arogya = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM arogya_kendra_visit");
$get_upkendra = mysqli_query($conn, "SELECT COUNT(id) as 'cnt' FROM health_subcenter_inspection");
if ($get_arogya && $get_upkendra) {
    $row_arogya = mysqli_fetch_assoc($get_arogya);
    $row_upkendra = mysqli_fetch_assoc($get_upkendra);
    $totalToursData[2] = ($row_arogya['cnt'] ?? 0) + ($row_upkendra['cnt'] ?? 0); // Sum for आरोग्य विभाग
} else {
    echo "Error in arogya_kendra_visit or health_subcenter_inspection query: " . mysqli_error($conn);
    exit;
}

// Close the database connection
mysqli_close($conn);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <style>
        .container {
            margin: 20px auto;
            max-width: 800px;
        }
    </style>
    <title>विभाग निहाय ग्राफ</title>
</head>
<body>
    <div class="container">
        <div id="chart"></div>
    </div>

    <script>
        // PHP data passed to JavaScript
        var categories = <?php echo json_encode($categories); ?>;
        var totalToursData = <?php echo json_encode($totalToursData); ?>;

        // Get current time and date for custom filename
        var currentDate = new Date();
        var formattedDate = currentDate.getFullYear() + '-' +
            (currentDate.getMonth() + 1).toString().padStart(2, '0') + '-' +
            currentDate.getDate().toString().padStart(2, '0') + '_' +
            currentDate.getHours().toString().padStart(2, '0') + '-' +
            currentDate.getMinutes().toString().padStart(2, '0') + '-' +
            currentDate.getSeconds().toString().padStart(2, '0');
        var customFilename = 'विभाग_निहाय_ग्राफ_' + formattedDate;

        // ApexCharts options
        var options = {
            series: [
                {
                    name: 'Total Tours',
                    data: totalToursData
                }
            ],
            chart: {
                height: 350,
                type: 'bar',
                toolbar: {
                    show: true,
                    tools: {
                        download: true
                    },
                    export: {
                        csv: { filename: customFilename },
                        svg: { filename: customFilename },
                        png: { filename: customFilename }
                    }
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 5,
                    dataLabels: {
                        position: 'top',
                    },
                }
            },
            dataLabels: {
                enabled: true,
                formatter: function (val) {
                    return val;
                },
                offsetY: -20,
                style: {
                    fontSize: '12px',
                    colors: ["#304758"]
                }
            },
            xaxis: {
                categories: categories,
                position: 'bottom',
                axisBorder: { show: false },
                axisTicks: { show: false },
                crosshairs: {
                    fill: {
                        type: 'gradient',
                        gradient: {
                            colorFrom: '#D8E3F0',
                            colorTo: '#BED1E6',
                            stops: [0, 100],
                            opacityFrom: 0.4,
                            opacityTo: 0.5,
                        }
                    }
                },
                tooltip: { enabled: true },
            },
            yaxis: {
                title: {
                    text: 'टूर संख्या'
                }
            },
            title: {
                text: 'विभाग निहाय ग्राफ',
                align: 'center',
                style: {
                    fontSize: '16px',
                    color: '#444'
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#chart"), options);
        chart.render();
    </script>
</body>
</html>