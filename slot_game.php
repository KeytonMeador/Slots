<?php
// slot_game.php

// 1. Initialize Game Variables
$symbols = ["A", "B", "C"];
$totalWinnings = 0;
$spins = [];
$spinCount = 0;

// 2. Run the Game Loop
while ($totalWinnings < 500 && $spinCount < 20) {
    $spinCount++;
    $spinResult = "";

    // Generate Each Spin (3 random symbols)
    for ($i = 0; $i < 3; $i++) {
        $randKey = array_rand($symbols);
        $spinResult .= $symbols[$randKey];
    }

    // Determine Payout
    $payout = match (true) {
        $spinResult === "AAA",
        $spinResult === "BBB",
        $spinResult === "CCC" => 100,

        // Two identical and one different
        in_array($spinResult, ["AAB", "ABA", "BAA",
                               "ABB", "BAB", "BBA",
                               "BCC", "CBC", "CCB",
                               "ACC", "CAC", "CCA"]) => 50,

        default => 0,
    };

    // Update winnings and store result
    $totalWinnings += $payout;
    $spins[] = "$spinResult Payoff $payout";
}

// 3. Output Results
foreach ($spins as $spin) {
    echo $spin . PHP_EOL;
}

echo "Total Winnings: $totalWinnings" . PHP_EOL;
?>
