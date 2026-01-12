<?php
$caseStr = "HOLY ANGEL UNIVERSITY";
$countStr = "John Kenjie L. Tizon";
$rrStr = "  Welcome to AK SCOOT Motorcycle Modifications  ";

$other = [
    "email" => "info@akscoot.com, support@akscoot.com",
    "services" => "Engine Upgrade,Custom Fairings,Performance Exhaust,ECU Tuning",
    "trim" => ":::AK SCOOT PERFORMANCE PARTS:::",
    "find" => "AK SCOOT provides premium motorcycle modifications",
    "lastFind" => "Red and black themes define AK SCOOT brand",
    "pad" => "AK SCOOT GARAGE",
    "rev" => "Reverse: AKScoot",
    "shuf" => "Shuffle: AKMODS",
    "wrap" => "AK SCOOT specializes in motorcycle performance upgrades and custom builds",
    "escape" => "<b>High Performance Mods</b> & <script>alert('AK SCOOT')</script>"
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AK SCOOT: PHP STRINGS</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>AK SCOOT: PHP STRINGS</h1>

    <h2>Changing the Case of Characters</h2>
    <table>
        <tr><th>Function</th><th>Output</th></tr>
        <tr><td>strtolower()</td><td><?= strtolower($caseStr) ?></td></tr>
        <tr><td>strtoupper()</td><td><?= strtoupper($caseStr) ?></td></tr>
        <tr><td>ucwords()</td><td><?= ucwords(strtolower($caseStr)) ?></td></tr>
    </table>

    <h2>Counting Characters and Words</h2>
    <table>
        <tr><th>Function</th><th>Output</th></tr>
        <tr><td>strlen()</td><td><?= strlen($countStr) ?></td></tr>
        <tr><td>str_word_count()</td><td><?= str_word_count($countStr) ?></td></tr>
    </table>

    <h2>Removing and Replacing Characters</h2>
    <table>
        <tr><th>Function</th><th>Output</th></tr>
        <tr><td>ltrim()</td><td><?= ltrim($rrStr) ?></td></tr>
        <tr><td>rtrim()</td><td><?= rtrim($rrStr) ?></td></tr>
        <tr><td>trim()</td><td><?= trim($rrStr) ?></td></tr>
        <tr><td>str_replace()</td><td><?= str_replace("Motorcycle", "Moto", $rrStr) ?></td></tr>
        <tr><td>str_ireplace()</td><td><?= str_ireplace("welcome", "Experience", $rrStr) ?></td></tr>
        <tr><td>str_repeat()</td><td><?= str_repeat("AK SCOOT ", 3) ?></td></tr>
    </table>

    <h2>Other Built-in String Functions</h2>
    <table>
        <tr><th>Function</th><th>Output</th></tr>
        <tr>
            <td>preg_match_all()</td>
            <td>
                <?php
                preg_match_all(
                    "/[a-z0-9._%+-]+@[a-z0-9.-]+\.[a-z]{2,}/i",
                    $other["email"],
                    $matches
                );
                echo implode(", ", $matches[0]);
                ?>
            </td>
        </tr>
        <tr><td>explode()</td><td><?= implode(" | ", explode(",", $other["services"])) ?></td></tr>
        <tr><td>trim(chars)</td><td><?= trim($other["trim"], ":") ?></td></tr>
        <tr><td>strpos()</td><td><?= strpos(strtolower($other["find"]), "ak scoot") ?></td></tr>
        <tr><td>strrpos()</td><td><?= strrpos(strtolower($other["lastFind"]), "black") ?></td></tr>
        <tr><td>str_pad()</td><td><?= str_pad($other["pad"], 25, "-", STR_PAD_BOTH) ?></td></tr>
        <tr><td>strrev()</td><td><?= strrev(substr($other["rev"], 8)) ?></td></tr>
        <tr><td>str_shuffle()</td><td><?= str_shuffle(substr($other["shuf"], 8)) ?></td></tr>
        <tr><td>wordwrap()</td><td><?= wordwrap($other["wrap"], 35, "<br>") ?></td></tr>
        <tr><td>htmlspecialchars()</td><td><?= htmlspecialchars($other["escape"]) ?></td></tr>
    </table>
</div>

</body>
</html>
