<?php
include 'header.html';

$flights = [

    [
        "flightNo" => "PR 101",
        "airline" => "Philippine Airlines",
        "origin" => "MNL",
        "destination" => "CEB",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-01-25 08:00",
        "duration" => 90,
        "type" => "Cebu"
    ],
    [
        "flightNo" => "5J 210",
        "airline" => "Cebu Pacific",
        "origin" => "MNL",
        "destination" => "DVO",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-01-25 09:30",
        "duration" => 120,
        "type" => "Davao"
    ],
    [
        "flightNo" => "Z2 345",
        "airline" => "AirAsia PH",
        "origin" => "CRK",
        "destination" => "ILO",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-01-25 11:00",
        "duration" => 80,
        "type" => "Ilo"
    ],
    [
        "flightNo" => "PR 420",
        "airline" => "Philippine Airlines",
        "origin" => "MNL",
        "destination" => "BCD",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-01-25 13:00",
        "duration" => 75,
        "type" => "Bacolod"
    ],
    [
        "flightNo" => "5J 678",
        "airline" => "Cebu Pacific",
        "origin" => "MNL",
        "destination" => "PPS",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Manila",
        "dep" => "2026-01-25 15:30",
        "duration" => 85,
        "type" => "Palawan"
    ],

    // INTERNATIONAL
    [
        "flightNo" => "PR 425",
        "airline" => "Philippine Airlines",
        "origin" => "MNL",
        "destination" => "NRT",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Tokyo",
        "dep" => "2026-01-26 07:00",
        "duration" => 300,
        "type" => "NRT"
    ],
    [
        "flightNo" => "SQ 919",
        "airline" => "Singapore Airlines",
        "origin" => "MNL",
        "destination" => "SIN",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Singapore",
        "dep" => "2026-01-26 10:00",
        "duration" => 220,
        "type" => "SIN"
    ],
    [
        "flightNo" => "JL 078",
        "airline" => "Japan Airlines",
        "origin" => "MNL",
        "destination" => "HND",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Tokyo",
        "dep" => "2026-01-26 12:00",
        "duration" => 290,
        "type" => "HND"
    ],
    [
        "flightNo" => "CX 906",
        "airline" => "Cathay Pacific",
        "origin" => "MNL",
        "destination" => "HKG",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Hong_Kong",
        "dep" => "2026-01-26 14:30",
        "duration" => 150,
        "type" => "HKG"
    ],
    [
        "flightNo" => "KE 622",
        "airline" => "Korean Air",
        "origin" => "MNL",
        "destination" => "ICN",
        "originTZ" => "Asia/Manila",
        "destTZ" => "Asia/Seoul",
        "dep" => "2026-01-26 18:00",
        "duration" => 260,
        "type" => "ICN"
    ],
];
?>

<main class="container">

<?php foreach ($flights as $flight): ?>

<?php
    $depTime = new DateTime($flight['dep'], new DateTimeZone($flight['originTZ']));
    $arrTime = clone $depTime;
    $arrTime->add(new DateInterval('PT' . $flight['duration'] . 'M'));
    $arrTime->setTimezone(new DateTimeZone($flight['destTZ']));

    $duration = $depTime->diff($arrTime);
?>

<div class="card">
    <img src="img/<?php echo $flight['type']; ?>.jpg" alt="Flight">
    <div class="card-body">
        <h3><?php echo $flight['flightNo']; ?></h3>
        <p class="airline"><?php echo $flight['airline']; ?></p>

        <p><strong><?php echo $flight['origin']; ?></strong> → <strong><?php echo $flight['destination']; ?></strong></p>

        <p>
            Departure: <?php echo $depTime->format('M d, Y h:i A'); ?><br>
            <small><?php echo $flight['originTZ']; ?></small>
        </p>

        <p>
            Arrival: <?php echo $arrTime->format('M d, Y h:i A'); ?><br>
            <small><?php echo $flight['destTZ']; ?></small>
        </p>

        <p class="duration">
            Duration: <?php echo $duration->h . 'h ' . $duration->i . 'm'; ?>
        </p>

        <span class="badge <?php echo $flight['type']; ?>">
            <?php echo ucfirst($flight['type']); ?>
        </span>
    </div>
</div>

<?php endforeach; ?>

</main>

<?php include 'footer.html'; ?>
