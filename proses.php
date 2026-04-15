<?php
$cc = $_POST['cc'];
$cc = str_replace(' ', '', $cc);

$sum = 0;
$double = false;

for ($i = strlen($cc) - 1; $i >= 0; $i--) {
    $digit = $cc[$i];

    if ($double) {
        $digit *= 2;
        if ($digit > 9) $digit -= 9;
    }

    $sum += $digit;
    $double = !$double;
}

if ($sum % 10 == 0) {
    echo "VALID";
} else {
    echo "TIDAK VALID";
}
?>