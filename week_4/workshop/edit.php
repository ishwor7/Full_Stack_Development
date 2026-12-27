<?php

require_once 'connect.php';

$errors = [];

// Get resource ID
$id = $_GET['id'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    die("Invalid resource ID.");
}

// Get existing resource
$stmt = $pdo->prepare(
    "SELECT * FROM Resource WHERE ResourceID = :id"
);
$stmt->execute([':id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    die("Resource not found.");
}

// Get courses
$courses = $pdo->query(
    "SELECT CourseID, CourseName FROM Course"
)->fetchAll();

// Get categories
$categories = $pdo->query(
    "SELECT CategoryID, CategoryName FROM Category"
)->fetchAll();

// Current values
$title = $resource['Title'];
$description = $resource['Description'];
$resourceURL = $resource['ResourceURL'];
$courseID = $resource['CourseID'];
$categoryID = $resource['CategoryID'];
$oldImage = $resource['ResourceImage'];

// Process form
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
    $newImage = $oldImage;
    $uploadedImagePath = null;

    if (
        isset($_FILES['file']) &&
        $_FILES['file']['error'] !== UPLOAD_ERR_NO_FILE
    ) {

        if ($_FILES['file']['error'] !== UPLOAD_ERR_OK) {

            $errors[] = "There was a problem uploading the image.";

        } elseif ($_FILES['file']['size'] > 2 * 1024 * 1024) {

            $errors[] = "Image must not exceed 2 MB.";

        } else {

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mimeType = $finfo->file($_FILES['file']['tmp_name']);

            $allowedTypes = [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp'
            ];

            if (!array_key_exists($mimeType, $allowedTypes)) {

                $errors[] = "Only JPG, PNG and WEBP images are allowed.";

            } else {

                $extension = $allowedTypes[$mimeType];

                $newImage = bin2hex(random_bytes(16)) . '.' . $extension;

                $uploadDirectory = __DIR__ . '/uploads/';

                $uploadedImagePath = $uploadDirectory . $newImage;

                if (!move_uploaded_file(
                    $_FILES['file']['tmp_name'],
                    $uploadedImagePath
                )) {
                    $errors[] = "Failed to save the uploaded image.";
                    $uploadedImagePath = null;
                }
            }
        }
    }


    // UPDATE RESOURCE
    if (empty($errors)) {

        try {

            $sql = "UPDATE Resource
                    SET Title = :title,
                        Description = :description,
                        ResourceURL = :resourceURL,
                        CourseID = :courseID,
                        CategoryID = :categoryID,
                        ResourceImage = :image
                    WHERE ResourceID = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->execute([
                ':title' => $title,
                ':description' => $description,
                ':resourceURL' => $resourceURL,
                ':courseID' => $courseID,
                ':categoryID' => $categoryID,
                ':image' => $newImage,
                ':id' => $id
            ]);

            // Delete old image after successful database update
            if (
                $uploadedImagePath !== null &&
                !empty($oldImage)
            ) {
                $oldImagePath = __DIR__ . '/uploads/' . $oldImage;

                if (is_file($oldImagePath)) {
                    unlink($oldImagePath);
                }
            }

            header("Location: index.php");
            exit;

        } catch (PDOException $e) {

            // Remove new image if database update fails
            if (
                $uploadedImagePath !== null &&
                is_file($uploadedImagePath)
            ) {
                unlink($uploadedImagePath);
            }

            error_log($e->getMessage());

            $errors[] = "Unable to update the resource. Please try again.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Resource - LearnHub</title>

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

            <h2>Edit Learning Resource</h2>

            <?php if (!empty($errors)): ?>

                <div>
                    <?php foreach ($errors as $error): ?>
                        <p><?php echo htmlspecialchars($error); ?></p>
                    <?php endforeach; ?>
                </div>

            <?php endif; ?>

            <form
                method="POST"
                action="edit.php?id=<?php echo htmlspecialchars($id); ?>"
                enctype="multipart/form-data"
            >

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

                    <?php foreach ($courses as $course): ?>

                        <option
                            value="<?php echo htmlspecialchars($course['CourseID']); ?>"
                            <?php echo ((string)$courseID === (string)$course['CourseID']) ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($course['CourseName']); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <br><br>

                <label for="categoryID">Select Category:</label>

                <select id="categoryID" name="categoryID" required>

                    <?php foreach ($categories as $category): ?>

                        <option
                            value="<?php echo htmlspecialchars($category['CategoryID']); ?>"
                            <?php echo ((string)$categoryID === (string)$category['CategoryID']) ? 'selected' : ''; ?>
                        >
                            <?php echo htmlspecialchars($category['CategoryName']); ?>
                        </option>

                    <?php endforeach; ?>

                </select>

                <br><br>

                <label>Current Image:</label>

                <?php if (!empty($oldImage)): ?>

                    <br>

                    <img
                        src="uploads/<?php echo htmlspecialchars($oldImage); ?>"
                        alt="Current resource image"
                        width="200"
                    >

                <?php else: ?>

                    <p>No image uploaded.</p>

                <?php endif; ?>

                <br><br>

                <label for="file">Replace Image:</label>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept=".jpg,.jpeg,.png,.webp"
                >

                <p>Maximum size: 2 MB. JPG, PNG and WEBP only.</p>

                <br>

                <button type="submit">Update Resource</button>

            </form>

            <p>
                <a href="index.php">Back to Home</a>
            </p>

        </section>

    </main>

</body>
</html>
