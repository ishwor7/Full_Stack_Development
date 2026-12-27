<?php

// Include the required files
require_once 'functions.php';
require_once 'connect.php';

// Get learning resources from the database
$sql = "SELECT
            Resource.ResourceID,
            Resource.Title,
            Resource.Description,
            Resource.ResourceURL,
            Resource.ResourceImage,
            Course.CourseName,
            Category.CategoryName
        FROM Resource
        INNER JOIN Course
            ON Resource.CourseID = Course.CourseID
        INNER JOIN Category
            ON Resource.CategoryID = Category.CategoryID";

$stmt = $pdo->prepare($sql);
$stmt->execute();

$resources = $stmt->fetchAll();


// COURSE ARRAY
$featuredCourses = [

    [
        "title" => "Programming",
        "description" => "Learn programming languages such as HTML, CSS, Python, and Java.",
        "image" => "https://images.unsplash.com/photo-1516321318423-f06f85e504b3?w=600",
        "alt" => "Computer programming on a laptop",
        "category" => [
            "Level" => "Beginner",
            "Length" => "6 weeks"
        ]
    ],

    [
        "title" => "Networking",
        "description" => "Understand computer networks, IP addresses, routers, and switches.",
        "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?w=600",
        "alt" => "Computer networking equipment",
        "category" => [
            "Level" => "Intermediate",
            "Length" => "5 weeks"
        ]
    ],

    [
        "title" => "Database",
        "description" => "Learn how to store, manage, and organize information using databases.",
        "image" => "https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=600",
        "alt" => "Database information displayed on a computer",
        "category" => [
            "Level" => "Beginner",
            "Length" => "8 weeks"
        ]
    ]

];


// CALL REUSABLE FUNCTIONS
$beginnerCourses = getCoursesByLevel($featuredCourses, "Beginner");

$courseSummaries = getCourseSummaries($featuredCourses);

$totalWeeks = getTotalWeeks($featuredCourses);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LearnHub - Student Learning Platform</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header>

        <h1>LearnHub</h1>

        <nav>
            <a href="#home">Home</a>
            <a href="#courses">Courses</a>
            <a href="#resources">Resources</a>
            <a href="add.php">Add Course</a>
            <a href="#tutorials">Tutorials</a>
            <a href="#about">About</a>
        </nav>

    </header>


    <!-- MAIN CONTENT -->
    <main id="page-layout">

        <div class="content">

            <!-- HOME SECTION -->
            <section id="home">

                <h2>Welcome to LearnHub</h2>

                <p>
                    LearnHub is a student learning platform where you can
                    explore courses, read educational materials, and improve
                    your technical skills.
                </p>

                <a class="button" href="#courses">Explore Courses</a>

                <figure>

                    <img
                        src="https://media.istockphoto.com/id/2227836893/photo/multiethnic-students-studying-together-at-secondary-school.jpg?s=612x612&w=0&k=20&c=k_7GfE6BLBfAZ1c3BkJZC5GP2qTHLTRWz3XF_XPFcM4="
                        alt="Students studying together at a university"
                    >

                    <figcaption>
                        Learn new skills and build your future with LearnHub.
                    </figcaption>

                </figure>

            </section>


            <!-- COURSES SECTION -->
            <section id="courses">

                <h2>Popular Courses</h2>

                <div class="course-container">

                    <?php if (!empty($resources)): ?>

                        <?php foreach ($resources as $resource): ?>

                            <article class="course-card">

                                <?php if (!empty($resource['ResourceImage'])): ?>

                                    <img
                                        src="uploads/<?php echo htmlspecialchars($resource['ResourceImage']); ?>"
                                        alt="<?php echo htmlspecialchars($resource['Title']); ?>"
                                        width="200"
                                    >

                                <?php endif; ?>

                                <h3>
                                    <?php echo htmlspecialchars($resource['Title']); ?>
                                </h3>

                                <p>
                                    <?php echo htmlspecialchars($resource['Description']); ?>
                                </p>

                                <p>
                                    Course:
                                    <?php echo htmlspecialchars($resource['CourseName']); ?>
                                </p>

                                <p>
                                    Category:
                                    <?php echo htmlspecialchars($resource['CategoryName']); ?>
                                </p>

                                <a href="#resources">View Resources</a>

                                <p>
                                    <a href="edit.php?id=<?php echo htmlspecialchars($resource['ResourceID']); ?>">
                                        Edit
                                    </a>

                                    <a href="delete.php?id=<?php echo htmlspecialchars($resource['ResourceID']); ?>">
                                        Delete
                                    </a>
                                </p>

                            </article>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <p>No learning resources found.</p>

                    <?php endif; ?>

                </div>

            </section>


            <!-- BEGINNER COURSES SECTION -->
            <section>

                <h2>Beginner Courses</h2>

                <div class="course-container">

                    <?php foreach ($beginnerCourses as $course): ?>

                        <article class="course-card">

                            <img
                                src="<?php echo htmlspecialchars($course["image"]); ?>"
                                alt="<?php echo htmlspecialchars($course["alt"]); ?>"
                            >

                            <h3><?php echo htmlspecialchars($course["title"]); ?></h3>

                            <p>
                                <?php echo htmlspecialchars($course["description"]); ?>
                            </p>

                            <p>
                                Level: <?php echo htmlspecialchars($course["category"]["Level"]); ?>
                            </p>

                            <p>
                                Duration:
                                <?php echo formatDuration((int)$course["category"]["Length"]); ?>
                            </p>

                        </article>

                    <?php endforeach; ?>

                </div>

            </section>


            <!-- COURSE AT A GLANCE -->
            <section>

                <h2>Course at a Glance</h2>

                <ul>

                    <?php foreach ($courseSummaries as $summary): ?>

                        <li><?php echo htmlspecialchars($summary); ?></li>

                    <?php endforeach; ?>

                </ul>

                <p>
                    <strong>
                        Total study time: <?php echo $totalWeeks; ?> weeks
                    </strong>
                </p>

            </section>


            <!-- RESOURCES SECTION -->
            <section id="resources">

                <h2>Learning Resources</h2>

                <?php if (!empty($resources)): ?>

                    <?php foreach ($resources as $resource): ?>

                        <article>

                            <?php if (!empty($resource['ResourceImage'])): ?>

                                <img
                                    src="uploads/<?php echo htmlspecialchars($resource['ResourceImage']); ?>"
                                    alt="<?php echo htmlspecialchars($resource['Title']); ?>"
                                    width="200"
                                >

                            <?php endif; ?>

                            <h3>
                                <?php echo htmlspecialchars($resource['Title']); ?>
                            </h3>

                            <p>
                                <?php echo htmlspecialchars($resource['Description']); ?>
                            </p>

                            <p>
                                Course:
                                <?php echo htmlspecialchars($resource['CourseName']); ?>
                            </p>

                            <p>
                                Category:
                                <?php echo htmlspecialchars($resource['CategoryName']); ?>
                            </p>

                            <?php if (!empty($resource['ResourceURL'])): ?>

                                <a
                                    href="<?php echo htmlspecialchars($resource['ResourceURL']); ?>"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                >
                                    Open Resource
                                </a>

                            <?php endif; ?>

                            <p>
                                <a href="edit.php?id=<?php echo htmlspecialchars($resource['ResourceID']); ?>">
                                    Edit
                                </a>

                                <a href="delete.php?id=<?php echo htmlspecialchars($resource['ResourceID']); ?>">
                                    Delete
                                </a>
                            </p>

                        </article>

                    <?php endforeach; ?>

                <?php else: ?>

                    <p>No learning resources available.</p>

                <?php endif; ?>

            </section>


            <!-- VIDEO AND AUDIO SECTION -->
            <section id="tutorials">

                <h2>Video Tutorials</h2>

                <p>
                    Watch educational videos to improve your knowledge.
                </p>

                <video controls width="100%">

                    <source
                        src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4"
                        type="video/mp4"
                    >

                    Your browser does not support video.

                </video>


                <h2>Audio Lessons</h2>

                <p>
                    Listen to educational audio lessons and lectures.
                </p>

                <h2>Relaxing Study Music</h2>

                <audio controls>

                    <source
                        src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3"
                        type="audio/mpeg"
                    >

                    Your browser does not support audio.

                </audio>

            </section>


            <!-- ABOUT SECTION -->
            <section id="about">

                <h2>About LearnHub</h2>

                <p>
                    LearnHub is designed to help students access
                    useful educational resources in one place.
                    Our goal is to make learning simple and accessible.
                </p>

            </section>

        </div>


        <!-- SIDEBAR -->
        <aside>

            <h2>Study Tips</h2>

            <ul>
                <li>Make a daily study plan.</li>
                <li>Practice coding regularly.</li>
                <li>Take short breaks.</li>
                <li>Revise your lessons.</li>
                <li>Ask questions when confused.</li>
            </ul>


            <h2>Announcements</h2>

            <p>
                New learning resources are added regularly.
            </p>


            <h2>Useful Websites</h2>

            <ul>

                <li>
                    <a href="https://www.w3schools.com/"
                       target="_blank" rel="noopener noreferrer">
                        W3Schools
                    </a>
                </li>

                <li>
                    <a href="https://www.geeksforgeeks.org/"
                       target="_blank" rel="noopener noreferrer">
                        GeeksforGeeks
                    </a>
                </li>

                <li>
                    <a href="https://developer.mozilla.org/"
                       target="_blank" rel="noopener noreferrer">
                        MDN Web Docs
                    </a>
                </li>

            </ul>

        </aside>

    </main>


    <!-- FOOTER -->
    <footer>

        <p>&copy; 2026 LearnHub. All Rights Reserved.</p>

        <nav>
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#resources">Resources</a>
        </nav>

    </footer>

</body>
</html>
