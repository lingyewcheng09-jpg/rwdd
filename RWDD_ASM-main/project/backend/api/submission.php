<?php

// Admin
// update is put
// dleete is delete
// create post only can be done by admin

// User
// join challenge intial post
// user can review their challenge and submission
// user can get all the challenge and their "mine" challenge
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/SubmissionControllers.php";
require_once __DIR__ . "/../controllers/ChallengeControllers.php";
require_once __DIR__ . "/../helpers/common.php";
require_once __DIR__ . "/../model/Submissions.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$action = $_POST["action"] ?? $_GET["action"] ?? null;

$controllers = new SubmissionControllers($conn);
$challengeControllers = new ChallengeController($conn);

$imageFolder = "images/submissions";


$imagePath = __DIR__ . "../../../frontend/images/submissions";

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

switch ($method) {

    case "GET":

        switch ($action) {

            case "all":

                requireAdmin("../../../frontend/admin/index.php?auth=not_allowed");

                header("Content-Type: application/json");

                $result = $controllers->getAllSubmissions();

                // the photo is saved as images/submissions/xxx.jpg, the admin pages are one folder deeper
                foreach ($result as &$row) {
                    $row["photo"] = $row["photo_path"] ? "../" . $row["photo_path"] : "";
                    unset($row["photo_path"]);
                }

                unset($row);

                echo json_encode(["success" => true, "data" => $result]);
                exit;

            case "single":
                requireLogin();
                header("Content-Type: application/json");

                if ($id === false || $id === null || $id < 0) {
                    echo json_encode(["success" => false, "message" => "Invalid ID"]);
                    exit;
                }

                $result = $controllers->getSubmissionsByUserId($_SESSION["user_id"]);

                echo json_encode(["success" => true, "data" => $result]);
                exit;
        }

        break;

    case "PUT":

        // approve or reject: id, action ("approve" or "reject"), reason


        switch ($action) { // user can only submit the photo
            case "user":

                $img = saveImage("image", $imageFolder, $imagePath);;
                $submitted_at = $_POST["submitted_at"];
                $status = "pending";


                $result = $controllers->submitPhoto($id, $_SESSION["user_id"], $img);



                requireLogin();



            case "admin":
                requireAdmin("../../../frontend/admin/submission.php?auth=not_allowed");

                $status = $_POST["status"];
                $reason = $_POST["reason"];

                if ($id === false || $id === null || $id <= 0) {
                    http_response_code(422);
                    echo json_encode(["error" => "Invalid submission id"]);
                    exit;
                }

                if (!in_array($action, ["approve", "reject"], true)) {
                    http_response_code(422);
                    echo json_encode(["error" => 'Action must be "approve" or "reject"']);
                    exit;
                }

                $result = $controllers->reviewSubmission($id, $_SESSION["user_id"], $status, $reason);

                echo json_encode(["success" => true, "data" => $result]);
                exit;
        }



    case "DELETE":

        requireAdmin("../../../frontend/admin/submission.php?auth=not_allowed");

        if ($id === false || $id === null || $id <= 0) {
            http_response_code(422);
            echo json_encode(["error" => "Invalid submission id"]);
            exit;
        }

        $result = $controllers->deleteSubmission($id);

        echo json_encode(["success" => true, "data" => $result]);
        exit;
}
