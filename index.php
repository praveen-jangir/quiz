<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $data = [
        "name" => $_POST["name"],
        "email" => $_POST["email"],
        "mobile" => $_POST["mobile"],
        "start_time" => date("Y-m-d H:i:s")
    ];

    $json = file_exists("users.json") ? json_decode(file_get_contents("users.json"), true) : [];
    $json[] = $data;
    file_put_contents("users.json", json_encode($json, JSON_PRETTY_PRINT));

    session_save_path(__DIR__ . '/sessions');
    session_start();
    $_SESSION["user"] = $data;

    header("Location: quiz.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz Registration - Start Your Journey</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Java Basics Quiz</h1>
        <p>Test your knowledge and compete for the top rank.</p>

        <form method="post">
            <h3 style="text-align: left; margin-bottom: 5px; color: var(--text-color);">Your Details</h3>
            <input type="text" name="name" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="text" name="mobile" placeholder="Mobile Number" required>
            <button type="submit">🚀 Start Quiz</button>
        </form>
    </div>
</body>

</html>