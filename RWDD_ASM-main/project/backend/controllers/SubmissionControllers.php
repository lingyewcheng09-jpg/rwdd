<?php
// =================================
// * Filename : SubmissionsControllers.php
// * Date : 10/11/2026
// * Author : Ivan Yong
// * Description : For create, get, update (verify) and delete submissions
// =================================

require_once __DIR__ . '/../model/Submissions.php';

class SubmissionControllers
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Create only for user user will join the challenge and create the initial submission form
    // initial form will be create in the api/challenge.php with case "join"
    // User will need to follow the deadline and submit the challenge
    // submission will be delete if submission failed
    public function createSubmission(Submissions $submission)
    {
        $user_id       = $submission->getUserId();
        $challenges_id = $submission->getChallengesId();
        $photo_path    = $submission->getPhotoPath();
        $status        = $submission->getStatus();

        $stmt = mysqli_prepare($this->conn, "INSERT INTO submissions(user_id, challenges_id, photo_path, status) VALUES (?,?,?,?)");
        mysqli_stmt_bind_param($stmt, "iiss", $user_id, $challenges_id, $photo_path, $status);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_insert_id($this->conn);
    }

    // get all submission is for admin and marker
    // they both will review user submission and make decision such as approved or rejected
    // initial status will be pending
    public function getAllSubmissions()
    {
        $result = mysqli_query($this->conn, "SELECT submission_id, user_id, challenges_id, photo_path, status, rejection_reason, verified_by, submitted_at, verified_at FROM submissions");
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // get specific id
    public function getSubmissionId(int $submission_id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT submission_id, user_id, challenges_id, photo_path, status, rejection_reason, verified_by, submitted_at, verified_at FROM submissions WHERE submission_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $submission_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }

    public function getSubmissionsByUserId(int $user_id)
    {
        $stmt = mysqli_prepare($this->conn, "SELECT submission_id, user_id, challenges_id, photo_path, status, rejection_reason, verified_by, submitted_at, verified_at FROM submissions WHERE user_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $user_id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_all($result, MYSQLI_ASSOC);
    }

    // only admin can delete submission
    public function deleteSubmission(int $submission_id)
    {
        $stmt = mysqli_prepare($this->conn, "DELETE FROM submissions WHERE submission_id = ?");
        mysqli_stmt_bind_param($stmt, "i", $submission_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_stmt_affected_rows($stmt);
    }

    public function submitPhoto(int $submission_id, int $user_id, string $photo_path)
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "UPDATE submissions s
           JOIN challenges c ON c.challenge_id = s.challenge_id
            SET s.photo_path = ?, s.submitted_at = NOW(), s.status = 'pending'
          WHERE s.submission_id = ? AND s.user_id = ?
            AND s.status = 'pending' AND c.deadline > NOW()"
        );
        mysqli_stmt_bind_param($stmt, "sii", $photo_path, $submission_id, $user_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }
        return mysqli_stmt_affected_rows($stmt);      // 0 = not yours, already submitted, or past the deadline
    }

    public function reviewSubmission(int $submission_id, int $verified_by, string $status, string $reason)
    {
        $stmt =  mysqli_prepare($this->conn, "UPDATE submissions SET status = ?,
        rejection_reason = ?, verified_by = ?, verified_at = NOW() WHERE submission_id = ? AND status = 'pending'");
        mysqli_stmt_bind_param($stmt, "ssii", $status, $reason, $verified_by, $submission_id);

        if (!mysqli_stmt_execute($stmt)) {
            return false;
        }

        return mysqli_stmt_affected_rows($stmt);
    }
}
