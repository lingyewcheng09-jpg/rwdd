<?php

require_once __DIR__ . "/../controllers/UserControllers.php";
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../model/Users.php";
require_once __DIR__ . "/../validation/DataValidation.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$user_id = $_SESSION["user_id"] ?? null;


if (!$user_id) {
    http_response_code(401);
    header("Content-Type: application/json");
    echo json_encode([
        "success" => false,
        "error" => "Not logged in"
    ]);
    exit;
}

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$controllers = new UserControllers($conn);

switch ($method) {

    case "GET":

        header("Content-Type: application/json");

        $result = $controllers->getUserById($_SESSION["user_id"]);

        echo json_encode([
            "success" => true,
            "data" => $result
        ]);

        exit;

    case "PUT":


        $username = trim($_POST["username"] ?? "");
        $email = trim($_POST["email"] ?? "");
        $age = (int)trim($_POST["age"] ?? "");
        $tp_number = trim($_POST["tp_number"] ?? "");
        $course = trim($_POST["course"] ?? "");
        $profilePage = (($_SESSION["role"] ?? "") === "user")
            ? "../../frontend/user/profile.php"
            : "../../frontend/admin-marker/profile.php";

        if ($username === "" || $course === "") {
            header("Location: " . $profilePage . "?error=update_failed");
            exit;
        }

        if (validateEmail($email) !== null) {
            header("Location: " . $profilePage . "?error=invalid_email");
            exit;
        }

        if (validateAge($age) !== null) {
            header("Location: " . $profilePage . "?error=invalid_age");
            exit;
        }

        if (validateTpNumber($tp_number) !== null) {
            header("Location: " . $profilePage . "?error=invalid_tp");
            exit;
        }

        if ($controllers->checkExistingUser($email, $user_id)) {
            header("Location: " . $profilePage . "?error=already_used");
            exit;
        }

        $result = $controllers->updateProfile($user_id, $username, $email, $age, $tp_number, $course);

        if ($result === false) {
            header("Location: " . $profilePage . "?error=update_failed");
            exit;
        }

        $_SESSION["username"] = $username;

        header("Location: " . $profilePage . "?success=updated");
        exit;
}
