<?php
session_save_path(__DIR__ . '/sessions');
session_start();
header("Content-Type: application/json");

$input = json_decode(file_get_contents("php://input"), true);

if (!isset($_SESSION["user"]) || !isset($input["answers"]) || !isset($input["questions"])) {
    echo json_encode(["status" => "error", "message" => "Invalid request"]);
    exit;
}

$userAnswers = $input["answers"];
$quizQuestions = $input["questions"]; // Verify against the questions served to the user
$score = 0;

$quizId = isset($_SESSION["quiz_id"]) ? $_SESSION["quiz_id"] : "php_basic";

foreach ($userAnswers as $i => $ans) {
    if (isset($quizQuestions[$i]) && $ans == $quizQuestions[$i]["answer"]) {
        $score++;
    }
}

$result = [
    "user" => $_SESSION["user"],
    "score" => $score,
    "quiz_id" => $quizId,
    "total" => count($quizQuestions),
    "submitted_at" => date("Y-m-d H:i:s")
];

$resultsFile = "results.json";
$results = file_exists($resultsFile) ? json_decode(file_get_contents($resultsFile), true) : [];
$results[] = $result;
file_put_contents($resultsFile, json_encode($results, JSON_PRETTY_PRINT));

session_destroy();

// Calculate Rank
// Sort results desc by score to find position (naive ranking)
$rank = 1;
$totalParticipants = 0;

foreach ($results as $r) {
    // Only compare against same quiz
    if (isset($r['quiz_id']) && $r['quiz_id'] == $quizId) {
        $totalParticipants++;
        if ($r['score'] > $score) {
            $rank++;
        }
    } elseif (!isset($r['quiz_id']) && $quizId == "php_basic") {
        // Legacy support for results without quiz_id (assume php_basic)
        $totalParticipants++;
        if ($r['score'] > $score) {
            $rank++;
        }
    }
}

echo json_encode([
    "status" => "success",
    "score" => $score,
    "rank" => $rank,
    "total" => $totalParticipants
]);
?>