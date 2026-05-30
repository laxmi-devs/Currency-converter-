<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$rates = [
    "USD" => ["rate" => 1.0,     "symbol" => "$",   "flag" => "🇺🇸", "name" => "US Dollar"],
    "INR" => ["rate" => 83.50,   "symbol" => "₹",   "flag" => "🇮🇳", "name" => "Indian Rupee"],
    "EUR" => ["rate" => 0.92,    "symbol" => "€",   "flag" => "🇪🇺", "name" => "Euro"],
    "GBP" => ["rate" => 0.79,    "symbol" => "£",   "flag" => "🇬🇧", "name" => "British Pound"],
    "JPY" => ["rate" => 149.50,  "symbol" => "¥",   "flag" => "🇯🇵", "name" => "Japanese Yen"],
    "CAD" => ["rate" => 1.36,    "symbol" => "C$",  "flag" => "🇨🇦", "name" => "Canadian Dollar"],
    "AUD" => ["rate" => 1.53,    "symbol" => "A$",  "flag" => "🇦🇺", "name" => "Australian Dollar"],
    "CNY" => ["rate" => 7.24,    "symbol" => "¥",   "flag" => "🇨🇳", "name" => "Chinese Yuan"],
    "CHF" => ["rate" => 0.90,    "symbol" => "Fr",  "flag" => "🇨🇭", "name" => "Swiss Franc"],
    "SGD" => ["rate" => 1.34,    "symbol" => "S$",  "flag" => "🇸🇬", "name" => "Singapore Dollar"],
    "AED" => ["rate" => 3.67,    "symbol" => "د.إ", "flag" => "🇦🇪", "name" => "UAE Dirham"],
    "KRW" => ["rate" => 1325.0,  "symbol" => "₩",   "flag" => "🇰🇷", "name" => "South Korean Won"],
];

$amount  = floatval($_GET['amount'] ?? 1);
$from    = strtoupper($_GET['from'] ?? 'USD');
$toList  = isset($_GET['to']) ? explode(',', strtoupper($_GET['to'])) : [];

if (!isset($rates[$from])) {
    echo json_encode(["error" => "Invalid base currency"]); exit;
}
if ($amount <= 0) {
    echo json_encode(["error" => "Amount must be greater than 0"]); exit;
}
if (empty($toList)) {
    echo json_encode(["error" => "Please select at least one target currency"]); exit;
}

$inUSD   = $amount / $rates[$from]["rate"];
$results = [];

foreach ($toList as $code) {
    $code = trim($code);
    if (!isset($rates[$code]) || $code === $from) continue;
    $converted = $inUSD * $rates[$code]["rate"];
    $results[] = [
        "code"   => $code,
        "name"   => $rates[$code]["name"],
        "flag"   => $rates[$code]["flag"],
        "symbol" => $rates[$code]["symbol"],
        "result" => round($converted, 4),
        "rate"   => round($rates[$code]["rate"] / $rates[$from]["rate"], 6)
    ];
}

echo json_encode([
    "from"    => $from,
    "amount"  => $amount,
    "results" => $results
]);
?>
