<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="description" content="<?php echo $main_description; ?>">
    <meta name="keywords" content="<?php echo $main_keywords; ?>">
    <meta name="author" content="<?php echo $main_author; ?>">
    <title>Print Report Boat - <?php echo $main_title; ?></title>
    <link rel="apple-touch-icon" href="app-assets/images/ico/favicon.png">
    <link rel="shortcut icon" type="image/x-icon" href="app-assets/images/ico/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700;800&display=swap" rel="stylesheet">

    <!-- BEGIN: Theme CSS-->
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/bootstrap-extended.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/colors.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/components.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/dark-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/bordered-layout.css">
    <link rel="stylesheet" type="text/css" href="app-assets/css/themes/semi-dark-layout.css">
    <link rel="stylesheet" type="text/css" href="assets/css/style.css?v=<?php echo filemtime(__DIR__ . "/../../assets/css/style.css"); ?>">

    <style type="text/css" media="print">
        <?php if (isset($_GET['action']) && $_GET['action'] == "customer") { ?>@page {
            size: A4;
            margin: 0;
            padding: 0;
        }

        <?php } elseif (isset($_GET['action']) && $_GET['action'] == "print") { ?>@page {
            size: A4 portrait;
            margin: 7mm;
        }

        <?php } else { ?>@page {
            size: A4 landscape;
            margin: 0;
            padding: 0;
        }

        <?php } ?>@media print {
            .pagebreak {
                page-break-after: always;
            }
        }
    </style>

    <style>
        .tableprint,
        td,
        th {
            border: 1px solid #333;
            font-size: 20px;
            padding: 5px 5px;
        }

        .tableprint th {
            /* background-color: #333; */
            color: #FFF;
        }

        .tableprint {
            width: 100%;
        }

        /* Pace loader (from vendors.min.js) has no CSS on this page: its bar overflows 2x page width
           and makes the browser shrink the whole printout to fit */
        .pace {
            display: none !important;
        }

        .table-noline th,
        .table-noline td {
            border: none !important;
        }
    </style>
</head>
<!-- END: Head-->

<!-- BEGIN: Body-->

<body class="job-sheet vertical-layout vertical-menu-modern blank-page navbar-floating footer-static  " data-open="click" data-menu="vertical-menu-modern" data-col="blank-page" style="background-color: #FFF; color: #000;">

    <!-- BEGIN: Content-->
    <?php include 'pages/' . $_GET['pages'] . '.php'; ?>
    <!-- END: Content-->

    <!-- BEGIN: Vendor JS-->
    <script src="app-assets/vendors/js/vendors.min.js"></script>
    <!-- BEGIN Vendor JS-->

    <script>
        function startTime() {
            const today = new Date();
            let h = today.getHours();
            let m = today.getMinutes();
            let s = today.getSeconds();
            m = checkTime(m);
            s = checkTime(s);
            const timeEl = document.getElementById('span-time');
            if (!timeEl) return;
            timeEl.innerHTML = h + ":" + m + ":" + s;
            setTimeout(startTime, 1000);
        }

        function checkTime(i) {
            if (i < 10) {
                i = "0" + i
            }; // add zero in front of numbers < 10
            return i;
        }

        $(window).on('load', function() {
            startTime();

            document.title = document.getElementById('name_img').value;

            // Boat sheet (action=print) paginates itself: wait for fonts, build pages, then print
            if (window.orderBoatPrint && typeof window.orderBoatPrint.build === 'function') {
                window.orderBoatPrint.ready().then(() => {
                    window.orderBoatPrint.build();
                    setTimeout(() => window.print(), 60);
                });
                return;
            }
            window.print(document.getElementById('div-boat-job-image'));
        });
    </script>

    <script>
        $(window).on('load', function() {
            if (feather) {
                feather.replace({
                    width: 14,
                    height: 14
                });
            }
        })
    </script>
</body>
<!-- END: Body-->