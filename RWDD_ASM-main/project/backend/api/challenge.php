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

$user_id = $_SESSION["user_id"];

$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

$imageFolder = __DIR__ . "/../../../frontend/images/challenges";

$imagePath = "images/challenges";

switch ($method) {

    case "GET":
        switch ($action) {
            case "all":

                requireLogin();

                header("Content-Type: application/json");

                $result = $controllers->getAllChallenge();

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            case "single":

                requireLogin();

                header("Content-Type: application/json");

                if ($id === false || $id === null || $id <= 0) {
                    echo json_encode(["success" => false, "message" => "Invalid ID"]);
                    exit;
                }

                $result = $controllers->getChallengeId($id);

                echo json_encode(["success" => true, "data" => $result]);
                exit;
        }
        break;



    case "POST":

        switch ($action) {
            case "create":
                requireAdmin("../../../frontend/admin/challenges.php?auth=not_allowed");

                $title = $_POST["title"];
                $quantity = (int)$_POST["quantity"];
                $description = $_POST["description"];
                $category = $_POST["category"];
                $points_reward = (int)$_POST["points_reward"];
                $xp_reward = (int)$_POST["xp_reward"];
                $deadline = $_POST["deadline"];
                $image = saveImage("image", $imageFolder, $imagePath);

                if ($image === false) {
                    goBack("../../../frontend/admin/challenges.php?error=image_failed");
                }

                $location = $_POST["location"];
                $created_by = (int)$_SESSION["user_id"];

                $challenge = new Challenges(
                    $title,
                    $quantity,
                    $description,
                    $category,
                    $points_reward,
                    $xp_reward,
                    $deadline,
                    $location,
                    $created_by,
                    $image
                );
                $result = $controllers->createChallenge($challenge);


                if ($result === false) {
                    goBack("../../../frontend/admin/challenges.php?error=create_failed");
                } elseif ($result === 0) {
                    goBack("../../../frontend/admin/challenges.php?error=no_changes");
                } else {
                    goBack("../../../frontend/admin/challenges.php?success=created");
                }
                exit;

            case "join":

                requireLogin();

                $result = $controllers->joinChallenge($user_id, $id); // initial form submission

                if ($result === false) {
                    goBack("../../frontend/user/index.php?error=join_failed");
                } else {
                    goBack("../../frontend/user/challenges.php?success=joined");
                }

                exit;
        }
        break;



    case "PUT":

        requireAdmin("../../../frontend/admin/challenges.php?auth=not_allowed");

        if ($id === false || $id === null || $id <= 0) {
            goBack("../../../frontend/admin/challenges.php?id_failed=invalid_id");
        }

        $image = saveImage("image", $imageFolder, $imagePath);

        if ($image === false) {
            goBack("../../../frontend/admin/challenges.php?invaid_image");
        }

        $existingChallenge = $controllers->getChallengeId($id);

        if (!$existingChallenge) {
            goBack("../../../frontend/admin/challenges.php?error=challenge_not_found");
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
            $_POST["deadline"],
            $_POST["location"],
            (int)$_SESSION["created_by"],
            $image
        );

        $result = $controllers->updateChallenge($id, $challenge);
        if ($result === false) {
            goBack("../../../frontend/admin/challenge.php?error=update_failed");
        } else {
            goBack("../../../frontend/admin/challenge.php?success=updated");
        }

        exit;

    case "DELETE":

        requireAdmin("../../../frontend/admin/challenges.php?auth=not_allowed");

        if ($id === false || $id === null || $id <= 0) {
            goBack("../../../frontend/challenges.php?id_failed=invalid_id");
        }

        $result = $controllers->deleteChallenge($id);

        if ($result === false || $result === 0) {
            goBack("../../../frontend/admin/challenges.php?error=delete_failed");
        } else {
            goBack("../../../frontend/admin/challenges.php?success=deleted");
        }

        exit;
}
