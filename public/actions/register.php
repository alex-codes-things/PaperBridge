<?php
session_start();

require_once __DIR__ . "/../../app/helpers/validation.php";
require_once __DIR__ . "/../../app/config/database.php";

function redirectToAuth($mode, $extraQuery = "")
{
    $location = "../auth.php?mode=" . urlencode($mode);

    if ($extraQuery !== "") {
        $location .= "&" . $extraQuery;
    }

    header("Location: " . $location);
    exit;
}

function setSignupSessionErrors($fnameError, $emailError, $passwordError, $rePasswordError, $fnameValue = "", $emailValue = "")
{
    $_SESSION["signup_errors"] = [
        "fname" => $fnameError,
        "email" => $emailError,
        "password" => $passwordError,
        "rePassword" => $rePasswordError
    ];

    $_SESSION["signup_old"] = [
        "fname" => $fnameValue,
        "email" => $emailValue
    ];
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirectToAuth("signup");
}

$fnameResult = validateFname($_POST["fname"] ?? "");
$emailResult = validateEmail($_POST["email"] ?? "");
$passwordResult = validatePassword($_POST["password"] ?? "");

$fnameValue = $fnameResult["value"];
$emailValue = $emailResult["value"];
$passwordValue = $passwordResult["value"];

$rePasswordResult = validateRePassword($_POST["re-password"] ?? "", $passwordValue);

$fnameErrorMsg = $fnameResult["error"];
$emailErrorMsg = $emailResult["error"];
$passwordErrorMsg = $passwordResult["error"];
$rePasswordErrorMsg = $rePasswordResult["error"];

$hasErrors = $fnameErrorMsg || $emailErrorMsg || $passwordErrorMsg || $rePasswordErrorMsg;

if ($hasErrors) {
    setSignupSessionErrors(
        $fnameErrorMsg,
        $emailErrorMsg,
        $passwordErrorMsg,
        $rePasswordErrorMsg,
        $fnameValue,
        $emailValue
    );

    redirectToAuth("signup");
}

try {
    $pdo = getDB();

    $statement = $pdo->prepare("
        SELECT id 
        FROM users 
        WHERE email = :email
        LIMIT 1
    ");

    $statement->execute([
        "email" => $emailValue
    ]);

    $existingUser = $statement->fetch();

    if ($existingUser) {
        setSignupSessionErrors(
            "",
            "This email already exists!",
            "",
            "",
            $fnameValue,
            $emailValue
        );

        redirectToAuth("signup");
    }

    $passwordHash = password_hash($passwordValue, PASSWORD_DEFAULT);

    $insertStatement = $pdo->prepare("
        INSERT INTO users (first_name, email, password_hash) 
        VALUES (:first_name, :email, :password_hash)
    ");

    $success = $insertStatement->execute([
        "first_name" => $fnameValue,
        "email" => $emailValue,
        "password_hash" => $passwordHash
    ]);

    if (!$success) {
        setSignupSessionErrors(
            "",
            "",
            "",
            "Something went wrong while creating your account. Please try again.",
            $fnameValue,
            $emailValue
        );

        redirectToAuth("signup");
    }

    unset($_SESSION["signup_errors"]);
    unset($_SESSION["signup_old"]);

    redirectToAuth("login", "created=1");
} catch (PDOException $error) {
    setSignupSessionErrors(
        "",
        "A server error occurred. Please try again.",
        "",
        "",
        $fnameValue,
        $emailValue
    );

    redirectToAuth("signup");
}
