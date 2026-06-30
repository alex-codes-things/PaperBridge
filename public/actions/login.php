<?php
session_start();

require_once __DIR__ . "/../../app/helpers/validation.php";
require_once __DIR__ . "/../../app/config/database.php";

function redirectToAuth($mode)
{
    header("Location: ../auth.php?mode=" . urlencode($mode));
    exit;
}

function setLoginSessionErrors($emailError, $passwordError, $emailValue = "")
{
    $_SESSION["login_errors"] = [
        "email" => $emailError,
        "password" => $passwordError
    ];

    $_SESSION["login_old"] = [
        "email" => $emailValue
    ];
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    redirectToAuth("login");
}

$emailResult = validateEmail($_POST["email"] ?? "");
$passwordResult = validatePassword($_POST["password"] ?? "");

$emailValue = $emailResult["value"];
$passwordValue = $passwordResult["value"];

$emailErrorMsg = $emailResult["error"];
$passwordErrorMsg = $passwordResult["error"];

$hasErrors = $emailErrorMsg || $passwordErrorMsg;

if ($hasErrors) {
    setLoginSessionErrors(
        $emailErrorMsg,
        $passwordErrorMsg,
        $emailValue
    );

    redirectToAuth("login");
}

try {
    $pdo = getDB();

    $statement = $pdo->prepare("
        SELECT id, first_name, email, password_hash 
        FROM users 
        WHERE email = :email
        LIMIT 1
    ");

    $statement->execute([
        "email" => $emailValue
    ]);

    $user = $statement->fetch();

    if (!$user) {
        setLoginSessionErrors(
            "Email does not exist. Try creating an account.",
            "",
            $emailValue
        );

        redirectToAuth("login");
    }

    $passwordIsValid = password_verify($passwordValue, $user["password_hash"]);

    if (!$passwordIsValid) {
        setLoginSessionErrors(
            "",
            "Invalid email or password.",
            $emailValue
        );

        redirectToAuth("login");
    }

    session_regenerate_id(true);

    $_SESSION["user_id"] = $user["id"];
    $_SESSION["user_first_name"] = $user["first_name"];
    $_SESSION["user_email"] = $user["email"];
    $_SESSION["logged_in"] = true;

    unset($_SESSION["login_errors"]);
    unset($_SESSION["login_old"]);
    unset($_SESSION["signup_errors"]);
    unset($_SESSION["signup_old"]);

    header("Location: ../dashboard.php");
    exit;
} catch (PDOException $error) {
    setLoginSessionErrors(
        "A server error occurred. Please try again.",
        "",
        $emailValue
    );

    redirectToAuth("login");
}
