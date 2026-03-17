<?php

function validateNumber($value) {
    if (!is_numeric($value) || $value < 0) {
        return false;
    }
    return true;
}


function computeTotal($price, $qty) {
    return $price * $qty;
}


function redirectTo($page) {
    header("Location: $page");
    exit();
}
?>
