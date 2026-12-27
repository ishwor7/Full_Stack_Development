<?php

require_once 'connect.php';

$errors = [];

// Get resource ID
$id = $_GET['id'] ?? '';

if (!filter_var($id, FILTER_VALIDATE_INT) || $id <= 0) {
    die("Invalid resource ID.");
}

// Get resource details
$stmt = $pdo->prepare(
    "SELECT * FROM Resource WHERE ResourceID = :id"
);

$stmt->execute([':id' => $id]);

$resource = $stmt->fetch();

if (!$resource) {
    die("Resource not found.");
}

// Delete only when the form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $stmt = $pdo->prepare(
        "DELETE FROM Resource WHERE ResourceID = :id"
    );

    $stmt->execute([':id' => $id]);

    header("Location: index.php");
    exit;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Delete Resource - LearnHub</title>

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

            <h2>Delete Learning Resource</h2>

            <p>
                Are you sure you want to delete this resource?
            </p>

            <h3>
                <?php echo htmlspecialchars($resource['Title']); ?>
            </h3>

            <form method="POST"
                action="delete.php?id=<?php echo htmlspecialchars($id); ?>">

                <button type="submit">
                    Yes, Delete Resource
                </button>

                <a href="index.php">Cancel</a>

            </form>

        </section>

    </main>

</body>
</html>
