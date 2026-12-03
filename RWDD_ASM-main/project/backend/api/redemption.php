<?php


require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/RedemptionControllers.php";
require_once __DIR__ . "/../model/Redemptions.php";
require_once __DIR__ . "/../helpers/common.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$action = $_POST["action"] ?? $_GET["action"] ?? null;
$controllers = new RedemptionsControllers($conn);


$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

switch ($method) {

    case "GET":
        switch ($action) {

            case "all":

                requireAdmin("../../../frontend/admin/history.php?auth=not_allowed");

                header("Content-Type: application/json");

                $result = $controllers->getAllRedemptions();

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            case "single":

                requireLogin();

                header("Content-Type: application/json");

                $result = $controllers->getUserRedemption($_SESSION["user_id"]);

                echo json_encode(["success" => true, "data" => $result]);
                exit;
        }

    case "POST":

        requireLogin();

        header("Content-Type: application/json");

        $points_spend = (int)$_POST["points_reward"];

        $result = $controllers->redeemReward($id, $$_SESSION["user_id"], $points_spend);

        echo json_encode(["success" => true, "data" => $result]);
        exit;
}
