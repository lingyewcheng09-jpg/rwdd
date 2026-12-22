<?php

require_once __DIR__  . "/../config/Database.php";
require_once __DIR__ . "/../controllers/ChallengeControllers.php";
require_once __DIR__ . "/../model/Challenges.php";
require_once __DIR__ . "/../helpers/common.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$action = $_POST["action"] ?? $_GET["action"] ?? null;
$controllers = new ChallengeController($conn);

$user_id = $_SESSION["user_id"] ?? null;

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

$imageFolder = __DIR__ . "/../../frontend/images/challenges/";

$imagePath = "images/challenges/";

switch ($method) {
    case "GET":
        header("Content-Type: application/json");
        switch ($action) {
            case "all":

                requireLogin();

                $result = $controllers->getAllChallenge();

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            case "single":

                requireUser();

                $result = $controllers->getUserChallenge($_SESSION["user_id"]);

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            default:
                http_response_code(400);
                echo json_encode(["success" => false, "error" => "invalid action"]);
                exit;
        }
        break;



    case "POST":

        switch ($action) {
            case "create":
                requireAdmin("../../frontend/admin-marker/challenges.php?auth=not_allowed");

                $title = $_POST["title"];
                $quantity = (int)$_POST["quantity"];
                $description = $_POST["description"];
                $category = $_POST["category"];
                $points_reward = (int)$_POST["points_reward"];
                $xp_reward = (int)$_POST["xp_reward"];
                $image = saveImage("image", $imageFolder, $imagePath);

                if ($image === false) {
                    goBack("../../frontend/admin-marker/challenges.php?error=image_failed");
                }

                $location = $_POST["location"];
                $created_by = (int)$_SESSION["user_id"];

                $challenge = new Challenges(
                    $title,
                    (int)$quantity,
                    $description,
                    $category,
                    $points_reward,
                    $xp_reward,
                    $location,
                    $created_by,
                    $image
                );
                $result = $controllers->createChallenge($challenge);


                if ($result === false) {
                    goBack("../../frontend/admin-marker/challenges.php?error=create_failed");
                } elseif ($result === 0) {
                    goBack("../../frontend/admin-marker/challenges.php?error=no_changes");
                } else {
                    goBack("../../frontend/admin-marker/challenges.php?success=created");
                }
                exit;

            case "join":

                requireUser();

                if ($id === false || $id === null || $id <= 0) {
                    goBack("../../frontend/user/challenges.php?error=invalid_id");
                }

                $result = $controllers->joinChallenge($user_id, $id); // initial form submission

                if ($result === false) {
                    goBack("../../frontend/user/index.php?error=join_failed");
                } else {
                    goBack("../../frontend/user/index.php?success=joined");
                }

                exit;

            default:
                http_response_code(400);
                header("Content-Type: application/json");
                echo json_encode(["success" => false, "error" => "invalid action"]);
                exit;
        }
        break;



    case "PUT":

        requireAdmin("../../frontend/admin-marker/challenges.php?auth=not_allowed");

        if ($id === false || $id === null || $id <= 0) {
            goBack("../../frontend/admin-marker/challenges.php?id_failed=invalid_id");
        }

        $image = saveImage("image", $imageFolder, $imagePath);

        if ($image === false) {
            goBack("../../frontend/admin-marker/challenges.php?error=invalid_image");
        }

        $existingChallenge = $controllers->getChallengeId($id);

        if (!$existingChallenge) {
            goBack("../../frontend/admin-marker/challenges.php?error=challenge_not_found");
        }

        if ($image === null) {
            $image = $existingChallenge["image"];
        }

        $challenge = new Challenges(
            $_POST["title"],
            (int)$_POST["quantity"],
            $_POST["description"],
            $_POST["category"],
            (int)$_POST["points_reward"],
            (int)$_POST["xp_reward"],
            $_POST["location"],
            (int)$existingChallenge["created_by"],
            $image
        );

        $result = $controllers->updateChallenge($id, $challenge);
        if ($result === false) {
            goBack("../../frontend/admin-marker/challenges.php?error=update_failed");
        } else {
            goBack("../../frontend/admin-marker/challenges.php?success=updated");
        }

        exit;

    case "DELETE":

        requireAdmin("../../frontend/admin-marker/challenges.php?auth=not_allowed");

        if ($id === false || $id === null || $id <= 0) {
            goBack("../../frontend/admin-marker/challenges.php?id_failed=invalid_id");
        }

        $result = $controllers->deleteChallenge($id);

        if ($result === false || $result === 0) {
            goBack("../../frontend/admin-marker/challenges.php?error=delete_failed");
        } else {
            goBack("../../frontend/admin-marker/challenges.php?success=deleted");
        }

        exit;
}
