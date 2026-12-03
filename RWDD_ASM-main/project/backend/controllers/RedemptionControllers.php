<?php
// =================================
// * Filename : RedemptionsControllers.php
// * Date : 10/11/2026
// * Author : Ivan Yong
// * Description : For create, get, update and delete redemptions
// =================================

require_once __DIR__ . '/../model/Redemptions.php';

class RedemptionsControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Create
    public function createRedemption(Redemptions $redemption)
    {
        $user_id      = $redemption->getUserId();
        $reward_id    = $redemption->getRewardId();
        $points_spent = $redemption->getPointsSpent();

        $stmt = mysqli_prepare($this->conn, "INSERT INTO redemptions(user_id, reward_id, points_spent) VALUES (?,?,?)");
        mysqli_stmt_bind_param($stmt, "iii", $user_id, $reward_id, $points_spent);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_insert_id($this->conn);
    }

    public function getAllRedemptions()
    {
        $result = mysqli_query($this->conn, "SELECT redemption_id, user_id, reward_id, points_spent, redeemed_at FROM redemptions");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function getRedemptionId(int $redemption_id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT redemption_id, user_id, reward_id, points_spent, redeemed_at FROM redemptions WHERE redemption_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $redemption_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function getRedemptionsByUserId(int $user_id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT redemption_id, user_id, reward_id, points_spent, redeemed_at FROM redemptions WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    public function updateRedemption(int $redemption_id, Redemptions $redemption)
    {
        $user_id      = $redemption->getUserId();
        $reward_id    = $redemption->getRewardId();
        $points_spent = $redemption->getPointsSpent();

        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE redemptions
            SET user_id = ?, reward_id = ?, points_spent = ?
          WHERE redemption_id = ?"
        );
        mysqli_stmt_bind_param($stmt, "iiii", $user_id, $reward_id, $points_spent, $redemption_id);

        return mysqli_stmt_execute($stmt);
    }

    public function deleteRedemption(int $redemption_id)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM redemptions WHERE redemption_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $redemption_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_stmt_affected_rows($stmt);
    }

    public function redeemReward(int $reward_id, int $user_id, int $points_spent)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT points_cost FROM rewards WHERE reward_id = ? AND stock < 0");
        mysqli_stmt_bind_param($stmt, "i", $reward_id);
        mysqli_stmt_execute($stmt);
        $points_cost = (int)mysqli_fetch_assoc(mysqli_stmt_get_result($stmt))["points_cost"];

        if ($points_cost != $points_spent) {
            return false;
        } else {

            $stmt = mysqli_prepare($this->conn, "INSERT INTO rewards(user_id, reward_id, points_spent, redeemed_at = NOW()) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($stmt, "iii", $user_id, $reward_id, $points_spent);

            if (!mysqli_stmt_execute($stmt)) {
                return false;
            }

            return mysqli_insert_id($this->conn);
        }
    }

    public function getUserRedemptions(int $user_id): array
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT rd.user_id, rd.reward_id, rd.points_spent, rd.redeemed_at,
                r.reward_item, r.points_cost, r.image
         FROM redemptions rd
         JOIN rewards r ON r.reward_id = rd.reward_id
         WHERE rd.user_id = ?
         ORDER BY rd.redeemed_at DESC"
        );

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }
}
