<?php
// =================================
// * Filename : AchievementControllers.php
// * Date : 16/10/2026
// * Author : Ivan Yong
// * Description : For delete, login, get all list of users, and upate user
// =================================

require_once __DIR__ . "/../model/Rewards.php";

class RewardControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function createReward(Rewards $reward)
    {
        $reward_item = $reward->getRewardItem();
        $description = $reward->getDescription();
        $points_cost = $reward->getPointsCost();
        $stock = $reward->getStock();
        $image = $reward->getImage();

        $stmt = mysqli_prepare($this->conn, "INSERT INTO rewards(reward_item, description, points_cost, stock, image) value (?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "ssiis", $reward_item, $description, $points_cost, $stock, $image);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_insert_id($this->conn);
    }

    public function getAllReward()
    {
        $result = mysqli_query($this->conn, "SELECT reward_id, reward_item, description, points_cost, stock, image FROM rewards");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function getRewardId(int $reward_id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT reward_id, reward_item, description, points_cost, stock, image FROM rewards WHERE reward_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $reward_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function updateReward(int $reward_id, Rewards $reward)
    {
        $reward_item = $reward->getRewardItem();
        $description = $reward->getDescription();
        $points_cost = $reward->getPointsCost();
        $stock = $reward->getStock();
        $image = $reward->getImage();

        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE rewards SET reward_item = ?, description = ?, points_cost = ?, stock = ?, image = ? WHERE reward_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "ssiisi", $reward_item, $description, $points_cost, $stock, $image, $reward_id);

        return mysqli_stmt_execute($stmt);
    }

    public function deleteReward(int $reward_id)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM rewards WHERE reward_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $reward_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_stmt_affected_rows($stmt);
    }

    public function getUserRewards(int $user_id): array
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT r.reward_id, r.reward_item, r.points_cost, r.image,
                (u.points >= r.points_cost) AS can_redeem
         FROM rewards r
         JOIN users u ON u.user_id = ?
         ORDER BY r.points_cost ASC"
        );

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        return mysqli_fetch_all(mysqli_stmt_get_result($stmt), MYSQLI_ASSOC);
    }
}
