
<?php
// Set a default title if no title is provided
if (!isset($title)) {
    $title = "Student Grade Management System";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($title) ?></title>

    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Student Grade Management System</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="about.php">About</a>
        <a href="contact.php">Contact</a>
    </nav>
</header>

<main class="container">
