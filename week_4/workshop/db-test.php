<?php

require_once 'connect.php';

$sql = "
    SELECT
        Resource.ResourceID,
        Resource.Title,
        Resource.Description,
        Resource.ResourceURL,
        Course.CourseName,
        Category.CategoryName
    FROM Resource
    INNER JOIN Course
        ON Resource.CourseID = Course.CourseID
    INNER JOIN Category
        ON Resource.CategoryID = Category.CategoryID
";

$stmt = $pdo->query($sql);

$resources = $stmt->fetchAll();

foreach ($resources as $resource) {

    echo htmlspecialchars($resource['Title']) . "<br>";
    echo htmlspecialchars($resource['CourseName']) . "<br>";
    echo htmlspecialchars($resource['CategoryName']) . "<br><br>";

}

?>
