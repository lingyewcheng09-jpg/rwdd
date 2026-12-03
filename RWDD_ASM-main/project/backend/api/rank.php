<?php

// getAllRank()
// getRankId($id)
// createRank($rank)
// updateRank($id, $rank)
// deleteRank($id)

require_once __DIR__ . "/../model/Rank.php";
require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../controllers/RankControllers.php";
require_once __DIR__ . "/../helpers/common.php";

$method = $_POST["_method"] ?? $_SERVER["REQUEST_METHOD"];
$action = $_POST["action"] ?? $_GET["action"] ?? null;
$controllers = new RankControllers($conn);

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);

switch ($method) {

    case "GET":


    case "POST":


    case "PUT":


    case "DELETE":
}
