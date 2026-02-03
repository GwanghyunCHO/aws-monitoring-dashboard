<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

function get_memory_usage() {
    $free = shell_exec('free');
    if (!$free) return 0;
    $free = (string)trim($free);
    $free_arr = explode("\n", $free);
    if (count($free_arr) < 2) return 0;
    $mem = explode(" ", $free_arr[1]);
    $mem = array_filter($mem);
    $mem = array_merge($mem);
    if (count($mem) < 3) return 0;
    $memory_usage = ($mem[2] / $mem[1]) * 100;
    return round($memory_usage, 1);
}

function get_cpu_load() {
    $load = sys_getloadavg();
    return $load[0];
}

function get_disk_usage() {
    $disktotal = disk_total_space('/');
    $diskfree = disk_free_space('/');
    $diskusage = (($disktotal - $diskfree) / $disktotal) * 100;
    return round($diskusage, 1);
}

function get_uptime() {
    $uptime = shell_exec('uptime -p');
    return trim(str_replace('up ', '', $uptime));
}

$response = [
    'status' => 'success',
    'data' => [
        'uptime' => get_uptime(),
        'cpu' => get_cpu_load(),
        'memory' => get_memory_usage(),
        'disk' => get_disk_usage(),
        'hostname' => gethostname(),
        'os' => php_uname('s') . ' ' . php_uname('r'),
        'server_time' => date('Y-m-d H:i:s')
    ]
];

echo json_encode($response);
