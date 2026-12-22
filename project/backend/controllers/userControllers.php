<?php
// =================================
// * Filename : UserControllers.php
// * Date : 16/10/2026
// * Author : Ivan Yong
// * Description : For delete, login, get all list of users, and upate user
// =================================
require_once __DIR__  . "/../model/Users.php";
class UserControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Create
    public function createUser(Users $user)
    {
        $username = $user->getUsername();
        $password = password_hash($user->getPassword(), PASSWORD_DEFAULT);
        $email = $user->getEmail();
        $age = $user->getAge();
        $tp_number = $user->getTpNumber();
        $course = $user->getCourse();
        $role = "user";

        $stmt = mysqli_prepare($this->conn, "INSERT INTO users(username, email, password, age, tp_number, course, role) VALUES (?,?,?,?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "sssisss", $username, $email, $password, $age, $tp_number, $course, $role);
        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }
        return mysqli_insert_id($this->conn); // return id (e.g. 5)
    }

    // Read all
    public function getAllUser()
    {
        $result = mysqli_query($this->conn, "SELECT user_id, u.username, u.password, u.email, u.age, 
        u.tp_number, u.course, u.role, u.rank_id, u.points_balance, u.created_at, r.rank_name
        FROM users u LEFT JOIN `rank` r on u.rank_id = r.rank_id");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    //Read one
    public function getUserById(int $user_id)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT u.user_id,u.username, u.email, u.age, u.tp_number, u.course, u.profile_picture, u.created_at,
            u.role, u.points_balance, u.rank_id, r.rank_name, r.xp_required, l.xp_points,
            next_rank.rank_id AS next_rank_id,
            next_rank.rank_name AS next_rank_name,
            next_rank.xp_required AS next_xp_required FROM users u
            LEFT JOIN leaderboard l on l.user_id = u.user_id
            LEFT JOIN `rank` r  ON u.rank_id = r.rank_id
            LEFT JOIN `rank` next_rank ON next_rank.rank_id = u.rank_id + 1 WHERE u.user_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    // Update
    public function updateUser(int $user_id, Users $user)
    {
        $username       = $user->getUsername();
        $email          = $user->getEmail();
        $age            = $user->getAge();
        $tp_number      = $user->getTpNumber();
        $course         = $user->getCourse();
        $role           = $user->getRole();
        $rank_id           = $user->getRankId();
        $points_balance = $user->getPointsBalance();

        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE users SET username = ?, email = ?, age = ?, tp_number = ?, course = ?,
                          role = ?, rank_id = ?, points_balance = ?
         WHERE user_id = ?"
        );
        mysqli_stmt_bind_param(
            $stmt,
            "ssisssiii",
            $username,
            $email,
            $age,
            $tp_number,
            $course,
            $role,
            $rank_id,
            $points_balance,
            $user_id
        );

        try {
            mysqli_stmt_execute($stmt);
        } catch (mysqli_sql_exception $e) {

            if ($e->getCode() === 1062) {
                return "duplicate";
            }

            return false;
        }

        return mysqli_stmt_affected_rows($stmt);
        // 0 is no value change, 1 is changes, false is sql error
    }

    // Detele
    public function deleteUser(int $user_id)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM users WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }
        return mysqli_stmt_affected_rows($stmt);
    }

    // Get User Email
    public function getByEmail(string $email)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT user_id, role, email, password, failed_attempts, locked_until FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function login(string $email, string $password): array
    {
        $user = $this->getByEmail($email);

        // email does not exist (same message as wrong password)
        if (!$user) {
            return ["status" => "wrong"];
        }

        // 1. Is the account locked? Check this BEFORE checking the password.
        $secondsLeft = (int) $user["locked_until"] - time();
        if ($secondsLeft > 0) {
            return ["status" => "locked", "seconds" => $secondsLeft];
        }

        // 2. Wrong password
        if (!password_verify($password, $user["password"])) {
            return $this->handleWrongPassword((int) $user["user_id"], $user["email"]);
        }

        // 3. Correct password: clear the counters
        $this->resetLoginAttempts((int) $user["user_id"]);
        return ["status" => "ok", "user" => $user];
    }

    private function handleWrongPassword(int $user_id, string $userEmail): array
    {
        // add 1 wrong attempt (done inside SQL, so it stays correct with fast repeated requests)
        $stmt = mysqli_prepare($this->conn, "UPDATE users SET failed_attempts = failed_attempts + 1 WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);

        // read the new number back
        $stmt = mysqli_prepare($this->conn, "SELECT failed_attempts FROM users WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

        // fewer than 3 wrong: no ban, no email yet
        if ((int) $row["failed_attempts"] < 3) {
            return ["status" => "wrong"];
        }

        // 3 wrong: ban for 3 minutes, and reset the counter so the next ban needs 3 more wrong
        $seconds = 3 * 60;
        $lockedUntil = time() + $seconds;

        $stmt = mysqli_prepare($this->conn, "UPDATE users SET failed_attempts = 0, locked_until = ? WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "ii", $lockedUntil, $user_id);
        mysqli_stmt_execute($stmt);

        // Send security alert email
        $smtp = new SMTPHelper();

        $smtp->sendEmail(
            $userEmail,
            "Fun Collectors - Security Alert",
            "Your account has been temporarily locked because of 3 incorrect login attempts.<br>" .
                "Please wait " . ($seconds / 60) . " minutes before trying again."
        );

        return ["status" => "locked", "seconds" => $seconds];
    }

    private function resetLoginAttempts(int $user_id): void
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE users SET failed_attempts = 0, locked_until = 0 WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
    }

    public function checkExistingUser(string $email, int $user_id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT email, tp_number FROM users WHERE email = ? AND user_id != ?");
        mysqli_stmt_bind_param($stmt, "si", $email, $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($result);
    }

    // Used by register.php: is this email or TP number already registered?
    public function findByEmailOrTp(string $email, string $tp_number)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT email, tp_number FROM users WHERE email = ? OR tp_number = ?");
        mysqli_stmt_bind_param($stmt, "ss", $email, $tp_number);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    public function updateProfile(int $user_id, string $username, string $email, int $age, string $tp_number, string $course)
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE users SET username = ?, email = ?, age = ?, tp_number = ?, course = ? WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "ssissi", $username, $email, $age, $tp_number, $course, $user_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_stmt_affected_rows($stmt);
    }

    public function updateProfilePicture(int $user_id, string $filename)
    {
        $stmt = mysqli_prepare($this->conn, "UPDATE users SET profile_picture = ? WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "si", $filename, $user_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }
        return mysqli_stmt_affected_rows($stmt);
    }
}
