<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["quiz_file"])) {
    $name = $_POST["quiz_name"];
    $file = $_FILES["quiz_file"];

    // Basic validation
    if ($file["type"] !== "application/json") {
        $error = "Only JSON files are allowed.";
    } else {
        $filename = "quiz_" . time() . ".json";
        move_uploaded_file($file["tmp_name"], $filename);

        $quizListFile = "quiz_list.json";
        $quizList = file_exists($quizListFile) ? json_decode(file_get_contents($quizListFile), true) : [];

        $newQuiz = [
            "id" => uniqid(),
            "name" => $name,
            "file" => $filename
        ];

        $quizList[] = $newQuiz;
        file_put_contents($quizListFile, json_encode($quizList, JSON_PRETTY_PRINT));

        $success = "Quiz '$name' uploaded successfully!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Add New Quiz</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Override/Add styles for admin page if needed */
        .file-input-wrapper {
            margin: 20px 0;
            text-align: left;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Upload New Quiz</h1>
        <p>Upload a JSON file containing the questions.</p>

        <?php if (isset($error))
            echo "<p style='color: red;'>$error</p>"; ?>
        <?php if (isset($success))
            echo "<p style='color: green;'>$success</p>"; ?>

        <form method="post" enctype="multipart/form-data">
            <input type="text" name="quiz_name" placeholder="Quiz Name (e.g., Java Basics)" required>

            <div class="file-input-wrapper">
                <label for="quiz_file"
                    style="background: none; border: none; padding: 0; color: var(--text-color);">Select JSON
                    File:</label>
                <input type="file" name="quiz_file" id="quiz_file" accept=".json" required
                    style="border: 2px solid #ddd; padding: 10px; width: 100%;">
            </div>

            <button type="submit">Upload Quiz</button>
        </form>
        <br>
        <a href="index.php" style="color: var(--secondary-color); text-decoration: none;">&larr; Back to Home</a>
    </div>
</body>

</html>