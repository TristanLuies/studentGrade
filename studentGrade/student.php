<?php
// Simple Student Grade Calculator
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';
$subjects = ["Science", "History", "PE", "English", "Filipino"];
$grades = [];
$average = 0;
$remark = "";
$numeric_grade = "";

if ($isPost) {
    // dito kukunin ang input data ng student name mula sa student_name 
    $name = trim($_POST['student_name'] ?? '');
    foreach ($subjects as $s) {
        $field = strtolower($s);
        $grades[$s] = (float)($_POST[$field] ?? 0);
    }
    //dito ang calculation ng grades para makuha ang average using sum at len method para i divide kung ilan ang subject
    $average = array_sum($grades) / count($subjects);

    // dito naman ang results ng average is kung pasado ba or hindi
    if ($average <= 64) {
        $remark = "Invalid";
    } elseif ($average <= 74.44) {
        $remark = "Failed";
    } else {
        $remark = "Passed";
    }
    
    //numerical grade
    if($average >= 97){
        $numeric_grade = "1.00";
    } elseif ($average >= 94){
        $numeric_grade = "1.25";
    } elseif ($average >= 91){
        $numeric_grade = "1.50";
    } elseif ($average >= 88){
        $numeric_grade = "1.75";
    } elseif ($average >= 85){
        $numeric_grade = "2.00";
    } elseif ($average >= 82){
        $numeric_grade = "2.25";
    } elseif ($average >= 79){
        $numeric_grade = "2.50";
    } elseif ($average >= 76){
        $numeric_grade = "2.75";
    } elseif ($average == 75){
        $numeric_grade = "3.00";
    } elseif ($average >= 74) {
        $numeric_grade = "5.00";
    }
    else {
        $numeric_grade = "Invalid";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student Grade Calculator</title>
</head>
<body>
<h1>Student Grade Calculator</h1>

<?php if (!$isPost) { ?>
    <form method="post">
        <p>
            <label>Student Name:</label>
            <input type="text" name="student_name" required>
        </p>

        <!-- dito kukunin ang bawat grade na naka loop at mag stores ito variable $subjects list -->
        <?php foreach ($subjects as $s) { ?>
            <p>
                <label><?php echo $s; ?>:</label>
                <input type="number" name="<?php echo strtolower($s); ?>" min="0" max="100" required>
            </p>
        <?php } ?>
        <p><button type="submit">Calculate</button></p>
    </form>
<?php } else { ?>
    <!-- results after mag lagay ng data sa mga input  -->
    <h2>Result</h2>
    <p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
    <p><strong>Numberical Grade:</strong> <?php echo htmlspecialchars($numeric_grade) ?> </p>
    <p><strong>Average:</strong> <?php echo number_format($average, 2); ?></p>
    <p><strong>Remarks:</strong> <?php echo $remark; ?></p>
    <p><a href="">Try Again</a></p>
<?php } ?>

</body>
</html>