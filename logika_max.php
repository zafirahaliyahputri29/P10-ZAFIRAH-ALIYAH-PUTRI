<?php
$bill = 6;
$bill2 = 9;
$bill3 = 10;
if ($bill > $bill2) {
    $max = $bill;
} else {
    $max = $bill2;
}
if ($max > $bill3) {
    $maxSemua = $max;
} else {
    $maxSemua = $bill3;
}
echo "Nilai terbesar dari ketiga bilangan adalah ".$maxSemua;
?>