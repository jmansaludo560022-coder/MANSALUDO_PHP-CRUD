
<?php

function validateNumber($num) {
    return is_numeric($num) && $num >= 0;
    }

function computeTotal($price, $qty) {
    return $price * $qty;
    }

function redirectPage($url) {
    header("Location: $url");
    exit();
}
