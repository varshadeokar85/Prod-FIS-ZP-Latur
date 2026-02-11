<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Taluka Visit Chart</title>
    <script src="https://cdn.anychart.com/releases/8.11.0/js/anychart-bundle.min.js"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        #chartContainer {
            width: 100%;
            height: 500px;
            margin: 0 auto;
        }
        .anychart-credits{
            display:none !important;
        }
    </style>
</head>
<body>

    <div id="chartContainer"></div>

    <script>
        let chart; // Global chart instance

        function fetchData(month) {
            let url = month ? `datewisegraph_db.php?month=${month}` : `datewisegraph_db.php`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (!data || typeof data !== 'object') {
                        console.error("Invalid data received:", data);
                        return;
                    }

                 var dataset = anychart.data.set([
    ["शाळा", data.school?.total_visits ?? 0, data.school?.completed_visits ?? 0],
    ["महिला व बाल विकास", data.anganwadi?.total_visits ?? 0, data.anganwadi?.completed_visits ?? 0],
    ["आरोग्य केंद्र", data.ArogyaKendra?.total_visits ?? 0, data.ArogyaKendra?.completed_visits ?? 0],
    ["आरोग्य उपकेंद्र", data.HealthSubcenter?.total_visits ?? 0, data.HealthSubcenter?.completed_visits ?? 0],
    ["ग्रामपंचायत", data.gp?.total_visits ?? 0, data.gp?.completed_visits ?? 0],
    ["पशुसंवर्धन", data.veterinary?.total_visits ?? 0, data.veterinary?.completed_visits ?? 0]
]);


                    var totalVisitsSeries = dataset.mapAs({ x: 0, value: 1 });
                    var completedVisitsSeries = dataset.mapAs({ x: 0, value: 2 });

                    if (!chart) {
                        // Create chart only once
                       chart = anychart.column();
chart.title("निवडलेल्या महिन्यातील भेटींचा आढावा");

chart.padding(10, 20, 90, 20);
chart.barGroupsPadding(0.3);
chart.barsPadding(0.1);

chart.yScale().minimum(0);
chart.yAxis().title("भेटी");

chart.xAxis().labels().enabled(true);
chart.xAxis().labels().rotation(-35);
chart.xAxis().labels().wordWrap("break-word");
chart.xAxis().overlapMode("allowOverlap");

chart.column(totalVisitsSeries).name("एकूण भेटी").fill("#2196F3");
chart.column(completedVisitsSeries).name("पूर्ण भेटी").fill("#4CAF50");

chart.container("chartContainer");
chart.draw();

                    } else {
                        // Update chart dynamically
                        chart.removeAllSeries();
                        chart.column(totalVisitsSeries).name("एकूण भेटी").fill("#2196F3");
                        chart.column(completedVisitsSeries).name("पूर्ण भेटी").fill("#4CAF50");
                    }
                })
                .catch(error => console.error('Error fetching data:', error));
        }

        // Get Taluka from URL (if exists)
        const urlParams = new URLSearchParams(window.location.search);
        const selectedMonth = urlParams.get('month') || "";

        fetchData(selectedMonth);
    </script>

</body>
</html>
