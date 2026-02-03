<?php
session_save_path(__DIR__ . '/sessions');
session_start();
if (!isset($_SESSION["user"])) {
    header("Location: index.php");
    exit;
}

$quizFile = isset($_SESSION["quiz_file"]) ? $_SESSION["quiz_file"] : "questions.json";
$questions = json_decode(file_get_contents($quizFile), true);
shuffle($questions);
$questions = array_slice($questions, 0, 50);
$totalTime = count($questions) * 60;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($_SESSION["quiz_name"]) ? $_SESSION["quiz_name"] : "Quiz" ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container quiz-container">
        <div class="timer-container">
            <div class="timer-box">Total Time: <span id="total-timer"><?= $totalTime ?></span> sec</div>
            <div class="timer-box">Question Time: <span id="timer">60</span> sec</div>
        </div>

        <h3 id="progress-text" style="text-align: left; opacity: 0.7; margin: 0;">Question 1 of 50</h3>
        <h2 id="q"></h2>
        <div id="options"></div>
        <br>
        <button id="next-btn" onclick="nextQuestion()">Next Question ➡</button>
    </div>

    <!-- Result Modal -->
    <dialog id="resultModal">
        <div class="modal-content">
            <div class="modal-header">
                <h2>🎉 Quiz Completed!</h2>
            </div>
            <p>You have successfully finished the quiz.</p>
            
            <div class="score-display">
                <span id="final-score">0</span> / 50
            </div>
            
            <div class="score-display">
                <span id="final-score">0</span> / 50
            </div>
            
            <div class="rank-display">
                🏆 Rank: <span id="leaderboard-rank">#</span> / <span id="total-participants">#</span>
            </div>
            
            <p style="margin-top: 15px; font-size: 0.9em; color: var(--text-muted);">Please confirm with admin to re-register.</p>
        </div>
    </dialog>

    <script>
        let questions = <?= json_encode($questions) ?>;
        let index = 0;
        let answers = [];
        let timeLeft = 60;
        let totalTime = <?= $totalTime ?>;
        let questionInterval;
        let totalInterval;

        function loadQuestion() {
            if (index >= questions.length) {
                submitQuiz();
                return;
            }
            
            // Update progress text
            document.getElementById("progress-text").innerText = `Question ${index + 1} of ${questions.length}`;

            document.getElementById("q").innerText = questions[index].question;
            let opts = "";
            questions[index].options.forEach((o, i) => {
                opts += `<label><input type="radio" name="opt" value="${i}"> ${o}</label>`;
            });
            document.getElementById("options").innerHTML = opts;
            timeLeft = 60;
            document.getElementById("timer").innerText = timeLeft;
        }

        function nextQuestion() {
            let selected = document.querySelector('input[name="opt"]:checked');
            answers.push(selected ? parseInt(selected.value) : -1);
            index++;
            loadQuestion();
        }

        totalInterval = setInterval(() => {
            timeLeft--;
            totalTime--;
            document.getElementById("timer").innerText = timeLeft;
            document.getElementById("total-timer").innerText = totalTime;

            if (timeLeft < 0) {
                 nextQuestion();
            }
            if (totalTime <= 0) {
                submitQuiz();
            }
        }, 1000);

        function submitQuiz() {
            clearInterval(totalInterval);
            
            // Fill remaining answers if time ran out or manual submit early
            while (answers.length < questions.length) {
                answers.push(-1);
            }

            // Disable buttons/interactions
            document.querySelector('.quiz-container').style.opacity = '0.5';
            document.getElementById('next-btn').disabled = true;

            fetch("submit.php", {
                method: "POST",
                headers: {"Content-Type": "application/json"},
                body: JSON.stringify({answers: answers, questions: questions})
            }).then(res => res.json()).then(data => {
                showModal(data.score, data.rank, data.total);
            }).catch(err => {
                console.error("Error:", err);
                alert("Submission failed! See console.");
            });
        }

        function showModal(score, rank, total) {
            document.getElementById("final-score").innerText = score;
            document.getElementById("leaderboard-rank").innerText = rank;
            document.getElementById("total-participants").innerText = total;
            
            const modal = document.getElementById("resultModal");
            modal.showModal();
        }

        window.onload = loadQuestion;
    </script>
</body>
</html>