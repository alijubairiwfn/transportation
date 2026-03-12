<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transportation Platform Dashboard</title>
    <link rel="stylesheet" href="/css/admin.css">
</head>
<body>
<div class="dashboard">
    <h1>Transportation Platform</h1>
    <p>Operational snapshot for dispatch and logistics leadership.</p>

    <div class="cards">
        <div class="card">
            <h2>Total Shipments</h2>
            <p>{{ $totalShipments }}</p>
        </div>
        <div class="card">
            <h2>In Transit</h2>
            <p>{{ $inTransitShipments }}</p>
        </div>
        <div class="card">
            <h2>Delivered</h2>
            <p>{{ $deliveredShipments }}</p>
        </div>
    </div>
</div>
<script src="/js/admin.js"></script>
</body>
</html>
