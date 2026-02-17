<?php
header('Content-Type: application/json');

$counterFile = 'counter.txt';
$cooldownHours = 2;
$cooldownSeconds = $cooldownHours * 3600;

$userIdentifier = md5($_SERVER['REMOTE_ADDR'] . $_SERVER['HTTP_USER_AGENT']);
$cookieName = 'visitor_counted_' . $userIdentifier;

$shouldCount = true;
$lastVisitTime = 0;
$remainingMinutes = 0;

if (isset($_COOKIE[$cookieName])) {
    $lastVisitTime = (int)$_COOKIE[$cookieName];
    $timeSinceLastVisit = time() - $lastVisitTime;
    
    if ($timeSinceLastVisit < $cooldownSeconds) {
        $shouldCount = false;
        $remainingMinutes = ceil(($cooldownSeconds - $timeSinceLastVisit) / 60);
    }
}

if (file_exists($counterFile)) {
    $count = (int)file_get_contents($counterFile);
} else {
    $count = 0;
}

if ($shouldCount) {
    $count++;
    
    file_put_contents($counterFile, $count);
    
    setcookie($cookieName, time(), time() + 315360000, '/');
}

$response = [
    'count' => $count,
    'counted' => $shouldCount,
    'cooldown_hours' => $cooldownHours,
    'remaining_minutes' => $remainingMinutes,
    'next_count_time' => $shouldCount ? 'now' : date('H:i', time() + $remainingMinutes * 60)
];

echo json_encode($response);
?> 