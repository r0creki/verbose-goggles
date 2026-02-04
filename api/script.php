<?php
header("Content-Type: text/plain");
header("X-Content-Type-Options: nosniff");

$pid = $_GET["pid"] ?? null;
if (!$pid) {
    echo base64_encode("-- missing pid");
    exit;
}

/* MAP PLACEID KE SCRIPT */
$map = [
    "2788229376" => "aquamatrix",
    "default" => "universal"
];

/* SCRIPT ASLI (SERVER ONLY) */
$scripts = [
    "aquamatrix" => 'print("[Pevo] AquaMatrix Loaded")',
    "universal"  => 'print("[Pevo] Universal Script Loaded")'
];

$key = $map[$pid] ?? $map["default"];
$lua = $scripts[$key] ?? $scripts["universal"];

/* WRAP */
$output  = "-- Pevolution Protected Script\n";
$output .= "if not game:IsLoaded() then game.Loaded:Wait() end\n\n";
$output .= $lua;

/* ENCODE & SEND */
echo base64_encode($output);
exit;
