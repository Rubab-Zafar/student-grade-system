
<?php
// Set the page title
$title = "Student Results";

// Include the shared header
include "header.php";

// Create an associative array of students and their scores
$students = [
    "Ali" => 95,
    "Ahmed" => 78,
    "Sara" => 85,
    "Ayesha" => 62,
    "Usman" => 48
];

// Function to calculate student grades
function calculateGrade($score)
{
    if ($score >= 80) {
        return "A";
    } elseif ($score >= 70) {
        return "B";
    } elseif ($score >= 60) {
        return "C";
    } elseif ($score >= 50) {
        return "D";
    } else {
        return "F";
    }
}

// Calculate total marks
$total = 0;

foreach ($students as $name => $score) {
    $total += $score;
}

// Calculate class average
$average = $total / count($students);
?>

<h2>Student Results</h2>

<p>Welcome to the Student Grade Management System.</p>

<table>
    <thead>
        <tr>
            <th>Student Name</th>
            <th>Score</th>
            <th>Grade</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach ($students as $name => $score): ?>

            <tr>
                <td><?= htmlspecialchars($name) ?></td>

                <td><?= $score ?></td>

                <td>
                    <?= calculateGrade($score) ?>
                </td>
            </tr>

        <?php endforeach; ?>
    </tbody>
</table>

<div class="average">
    <h3>Class Average</h3>

    <p><?= number_format($average, 2) ?>%</p>
</div>

<?php
// Include the shared footer
include "footer.php";
?>
