<?php
session_start();
require_once __DIR__ . '/../config.php';
if (!isset($_SESSION['access_token']) || empty($_SESSION['access_token'])) {
    header('Location: ../login.php');
    exit;
}
$fullName = isset($_SESSION['user']['employee']['full_name']) ? $_SESSION['user']['employee']['full_name'] : '';
$position = isset($_SESSION['user']['employee']['position']['name']) ? $_SESSION['user']['employee']['position']['name'] : '';

// Sample travel data - replace with database data
$travelData = [
    [
        'id' => 1,
        'title' => 'CAJ - Masbate Assessment',
        'start' => '2025-07-28',
        'end' => '2025-07-30',
        'personnel' => 'Christian A. Jaquilmo',
        'initials' => 'CAJ',
        'location' => 'Masbate City',
        'color' => '#ef6c00'
    ],
    [
        'id' => 2,
        'title' => 'JML - Network Setup',
        'start' => '2025-07-25',
        'end' => '2025-07-26',
        'personnel' => 'Jay M. Labrador',
        'initials' => 'JML',
        'location' => 'Sorsogon City',
        'color' => '#2196f3'
    ],
    [
        'id' => 3,
        'title' => 'JPB - Hardware Maintenance',
        'start' => '2025-07-20',
        'end' => '2025-07-22',
        'personnel' => 'Jozar P. Barbacena',
        'initials' => 'JPB',
        'location' => 'Catanduanes',
        'color' => '#4caf50'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Calendar | DSWD FO5 ICTMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css' rel='stylesheet'>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&display=swap" rel="stylesheet">
    <style>
        html, body {
            background: #f8fafc;
            font-family: 'Figtree', Arial, sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: #fff;
            border-right: 1px solid #eee;
        }
        .sidebar .nav-link.active {
            background: #ffa726;
            color: #fff !important;
        }
        .sidebar .nav-link {
            color: #333;
        }
        .sidebar .nav-link:hover {
            background: #ffe0b2;
            color: #ef6c00 !important;
        }
        .header {
            background: #fff;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #eee;
        }
        .material-icons { 
            vertical-align: middle; 
            color: #ef6c00; 
        }
        .btn-primary {
            background-color: #ef6c00;
            border-color: #ef6c00;
        }
        .btn-primary:hover {
            background-color: #ffa726;
            border-color: #ffa726;
        }
        .card {
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            border: none;
            border-radius: 8px;
        }
        .fc {
            font-family: 'Figtree', Arial, sans-serif;
        }
        .fc-button-primary {
            background-color: #ef6c00 !important;
            border-color: #ef6c00 !important;
        }
        .fc-button-primary:hover {
            background-color: #ffa726 !important;
            border-color: #ffa726 !important;
        }
        .fc-daygrid-day {
            cursor: pointer;
        }
        .fc-event {
            border: none;
            padding: 2px 4px;
            margin: 1px 0;
            cursor: pointer;
        }
        .legend {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 1rem;
            margin-bottom: 1.5rem;
        }
        .legend-item {
            display: inline-flex;
            align-items: center;
            margin-right: 1.5rem;
        }
        .legend-color {
            width: 16px;
            height: 16px;
            border-radius: 4px;
            margin-right: 8px;
        }
        .legend-text {
            font-size: 0.9rem;
            color: #444;
        }
        .active .material-icons {
            color: #fff;
        }
        @font-face {
            font-family: 'Sulok';
            src: url('../assets/fonts/TD-Sulog.woff2') format('truetype');
        }
        .empowerex {
            font-family: 'Sulok', sans-serif;
            font-size: 1.75rem;
            background: linear-gradient(125deg, #ef6c00, #ffffff, #ef6c00);
            background-size: 200% auto;
            color: transparent;
            -webkit-background-clip: text;
            background-clip: text;
            animation: shimmer 2s linear infinite;
        }
        @keyframes shimmer {
            0% {
                background-position: 200% center;
            }
            100% {
                background-position: 0% center;
            }
        }
    </style>
</head>
<body>
    <div class="header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center">
            <img src="../assets/bear/dswd bear-removebg.png" alt="DSWD Bear" style="height: 48px; margin-right: 16px;">
            <span style="font-size: 1.25rem; font-weight: 600; color: #ef6c00;">DSWD FO5 ICTMS - Travel Records</span>
        </div>
        <?php if ($fullName): ?>
            <div class="text-end" style="min-width: 200px;">
                <div style="font-weight: 600; color: #ef6c00; font-size: 1rem;">
                    Welcome, <?php echo htmlspecialchars($fullName); ?>
                </div>
                <?php if ($position): ?>
                    <div style="font-size: 0.95rem; color: #444; font-weight: 400;">
                        <?php echo htmlspecialchars($position); ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="container-fluid">
        <div class="row">
            <nav class="col-md-2 d-none d-md-block sidebar py-4">
                <div class="position-sticky">
                    <ul class="nav flex-column">
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="index.php">
                                <span class="material-icons me-1">list</span> Travel List
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="add_travel.php">
                                <span class="material-icons me-1">add</span> Add Travel
                            </a>
                        </li>
                        <li class="nav-item mb-2">
                            <a class="nav-link active" href="#">
                                <span class="material-icons me-1">calendar_month</span> Calendar View
                            </a>
                        </li>
                        <hr>
                        <li class="nav-item mb-2">
                            <a class="nav-link" href="../home/">
                                <span class="material-icons me-1">house</span> Home
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link text-danger" href="../logout.php">
                                <span class="material-icons me-1">logout</span> Logout
                            </a>
                        </li>
                    </ul>
                    <hr>
                    <span class="text-center" style="font-size: 0.700rem; color: #666;">powered by</span>
                    <div class="text-center mb-4">
                        <a class="empowerex-footer" target="_blank" href="https://empowerex.dswd5.com/">EMPOWEREX</a>
                    </div>
                </div>
            </nav>

            <main class="col-md-10 ms-sm-auto px-4 py-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Travel Calendar</h1>
                    <a href="add_travel.php" class="btn btn-primary">
                        <span class="material-icons" style="color: #fff;">add</span>
                        New Travel Record
                    </a>
                </div>

                <div class="legend">
                    <?php foreach ($travelData as $data): ?>
                    <div class="legend-item">
                        <div class="legend-color" style="background: <?php echo $data['color']; ?>"></div>
                        <span class="legend-text"><?php echo $data['initials'] . ' - ' . $data['personnel']; ?></span>
                    </div>
                    <?php endforeach; ?>
                </div>

                <div class="card">
                    <div class="card-body p-4">
                        <div id="calendar"></div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');
            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay'
                },
                events: <?php echo json_encode($travelData); ?>,
                eventClick: function(info) {
                    alert(
                        'Personnel: ' + info.event.extendedProps.personnel + '\n' +
                        'Location: ' + info.event.extendedProps.location + '\n' +
                        'Date: ' + info.event.start.toLocaleDateString() + ' to ' + 
                                 info.event.end.toLocaleDateString()
                    );
                }
            });
            calendar.render();
        });
    </script>
</body>
</html>