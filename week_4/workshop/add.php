<?php

require_once 'connect.php';

$errors = [];

$title = '';
$description = '';
$resourceURL = '';
$courseID = '';
$categoryID = '';


// Get courses from database
$courseQuery = $pdo->query(
    "SELECT CourseID, CourseName FROM Course"
);
$courses = $courseQuery->fetchAll();


// Get categories from database
$categoryQuery = $pdo->query(
    "SELECT CategoryID, CategoryName FROM Category"
);
$categories = $categoryQuery->fetchAll();


// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $resourceURL = trim($_POST['resourceURL'] ?? '');
    $courseID = $_POST['courseID'] ?? '';
    $categoryID = $_POST['categoryID'] ?? '';

    // Validate title
    if ($title === '') {
        $errors[] = "Please enter a resource title.";
    } elseif (strlen($title) > 150) {
        $errors[] = "Title must not exceed 150 characters.";
    }

    // Validate description
    if ($description === '') {
        $errors[] = "Please enter a description.";
    }

    // Validate URL
    if (
        $resourceURL === '' ||
        strlen($resourceURL) > 255 ||
        !filter_var($resourceURL, FILTER_VALIDATE_URL)
    ) {
        $errors[] = "Please enter a valid URL.";
    }

    // Validate course
    $validCourseIDs = array_map(
        'strval',
        array_column($courses, 'CourseID')
    );

    if (!in_array((string)$courseID, $validCourseIDs, true)) {
        $errors[] = "Please select a valid course.";
    }

    // Validate category
    $validCategoryIDs = array_map(
        'strval',
        array_column($categories, 'CategoryID')
    );

    if (!in_array((string)$categoryID, $validCategoryIDs, true)) {
        $errors[] = "Please select a valid category.";
    }


    // IMAGE UPLOAD
    $imageName = null;

    if (isset($_FILES['file']) && $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE) {

        if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            $errors[] = "There was a problem uploading the image.";

        } elseif ($_FILES['file']['size'] > 2 * 1024 * 1024) {
            $errors[] = "Image must not exceed 2 MB.";

        } else {

            // Check actual image type
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['file']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!array_key_exists($mimeType, $allowedTypes)) {
                $errors[] = "Only JPG, PNG and WEBP images are allowed.";
            }
        }
    }


    // INSERT RESOURCE
    if (empty($errors)) {

        // Upload image if one was selected
        if (isset($_FILES['file']) && $_FILES['file']['error'] === UPLOAD_ERR_OK) {

            $extension = $allowedTypes[$mimeType];

            $imageName = bin2hex(random_bytes(16)) . '.' . $extension;

            $uploadPath = __DIR__ . '/uploads/' . $imageName;

            if (!move_uploaded_file($_FILES['file']['tmp_name'], $uploadPath)) {
                $errors[] = "Failed to save the uploaded image.";
            }
        }

        // Save resource if upload was successful
        if (empty($errors)) {

            $sql = "INSERT INTO Resource
                    (Title, Description, ResourceURL, CourseID, CategoryID, ResourceImage)
                    VALUES
                    (:title, :description, :resourceURL, :courseID, :categoryID, :image)";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':resourceURL' => $resourceURL,
                ':courseID' => $courseID,
                ':categoryID' => $categoryID,
                ':image' => $imageName
            ]);

            header("Location: index.php");
            exit;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Add Resource - LearnHub</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header>
        <h1>LearnHub</h1>

        <nav>
            <a href="index.php">Home</a>
        </nav>
    </header>

    <main>

        <section>

            <h2>Add Learning Resource</h2>

            <?php if (!empty($errors)): ?>

                <div>
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

            <form method="POST" action="add.php" enctype="multipart/form-data">

                <label for="title">Resource Title:</label>

                <input
                    type="text"
                    id="title"
                    name="title"
                    maxlength="150"
                    value="<?php echo htmlspecialchars($title); ?>"
                    required
                >

                <br><br>

                <label for="description">Description:</label>

                <textarea
                    id="description"
                    name="description"
                    required
                ><?php echo htmlspecialchars($description); ?></textarea>

                <br><br>

                <label for="resourceURL">Resource URL:</label>

                <input
                    type="url"
                    id="resourceURL"
                    name="resourceURL"
                    maxlength="255"
                    value="<?php echo htmlspecialchars($resourceURL); ?>"
                    required
                >

                <br><br>

                <label for="courseID">Select Course:</label>

                <select id="courseID" name="courseID" required>

                    <option value="">Choose a course</option>

                    <?php foreach ($courses as $course): ?>

                        <option
                            value="<?php echo htmlspecialchars($course['CourseID']); ?>"
                            <?php echo ($courseID == $course['CourseID']) ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($course['CourseName']); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <br><br>

                <label for="categoryID">Select Category:</label>

                <select id="categoryID" name="categoryID" required>

                    <option value="">Choose a category</option>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?php echo htmlspecialchars($category['CategoryID']); ?>"
                            <?php echo ($categoryID == $category['CategoryID']) ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($category['CategoryName']); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <br><br>

                <label for="file">Upload Resource Image:</label>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <p>Maximum size: 2 MB. JPG, PNG and WEBP only.</p>

                <br>

                <button type="submit">Add Resource</button>

            </form>

            <p>
                <a href="index.php">Back to Home</a>
            </p>

        </section>

    </main>

</body>
</html>
