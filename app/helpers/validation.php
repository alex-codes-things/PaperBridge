<?php
function validateFname($fname)
{
    $fname = trim($fname ?? "");

    if ($fname === "") {
        return [
            "value" => "",
            "error" => "Name cannot be empty!"
        ];
    }

    if (strlen($fname) < 2) {
        return [
            "value" => "",
            "error" => "Name must be more that 2 characters long!"
        ];
    }

    if (is_numeric($fname)) {
        return [
            "value" => $fname,
            "error" => "Name cannot contain numbers!"
        ];
    }

    return [
        "value" => $fname,
        "error" => ""
    ];
}

function validateEmail($email)
{
    $email = trim($email ?? "");

    if ($email === "") {
        return [
            "value" => "",
            "error" => "Email cannot be empty!"
        ];
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return [
            "value" => $email,
            "error" => "Email is not valid!"
        ];
    }

    return [
        "value" => $email,
        "error" => ""
    ];
}

function validatePassword($password)
{
    $password = $password ?? "";

    if ($password === "") {
        return [
            "value" => "",
            "error" => "Password connot be empty!"
        ];
    }

    if (strlen($password) < 8) {
        return [
            "value" => "",
            "error" => "Password must be at least 8 characters long!"
        ];
    }

    return [
        "value" => $password,
        "error" => ""
    ];
}

function validateRePassword($rePassword, $password)
{
    $re_password = $rePassword ?? "";

    if ($rePassword === "") {
        return [
            "value" => "",
            "error" => "Please re-enter your password!"
        ];
    }

    if ($rePassword != $password) {
        return [
            "value" => "",
            "error" => "Passwords don't match!"
        ];
    }

    return [
        "value" => $rePassword,
        "error" => ""
    ];
}
