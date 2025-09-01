<?php
header("Access-Control-Allow-Origin: *");
header('Access-Control-Allow-Headers: Origin, X-Requested-With, Content-Type, Accept');

$rawData = file_get_contents('php://input');
$inputdata = json_decode($rawData, true);

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    if (str_contains("$inputdata", "+")) {
        $pieces = explode("+", $inputdata);
        $number1 = intval($pieces[0]);
        $number2 = intval($pieces[1]);
        echo $number1 + $number2;
    }
    if (str_contains("$inputdata", "-")) {
        $pieces = explode("-", $inputdata);
        $number1 = intval($pieces[0]);
        $number2 = intval($pieces[1]);
        echo $number1 - $number2;
    }
    if (str_contains("$inputdata", "*")) {
        $pieces = explode("*", $inputdata);
        $number1 = intval($pieces[0]);
        $number2 = intval($pieces[1]);
        echo $number1 * $number2;
    }
    if (str_contains("$inputdata", "/")) {
        $pieces = explode("/", $inputdata);
        $number1 = intval($pieces[0]);
        $number2 = intval($pieces[1]);
        echo $number1 / $number2;
    }
    if (str_contains("$inputdata", "%")) {
        $pieces = explode("%", $inputdata);
        $number1 = intval($pieces[0]);
        $number2 = intval($pieces[1]);
        echo $number1 % $number2;
    }
}
