<?php
include "db.php";

if (!isset($_SESSION['id'])) {
    header("Location:login.php");
    exit();
}

$result = $conn->query("SELECT courses1.*,user.name FROM courses1 JOIN user ON courses1.user_id=user.id");
?>

<!doctype html>
<html lang="en">

<head>
    <title>View Courses</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(-45deg, #0d6efd, #6ea8fe, #cfe2ff, #e7f1ff);
            background-size: 400% 400%;
            animation: gradientMove 8s ease infinite;
        }

        @keyframes gradientMove {
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .course-table {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .course-table th {
            background: linear-gradient(90deg, #0d6efd, #6ea8fe);
            color: white;
        }

        .course-table tbody tr {
            transition: all .3s ease;
        }

        .course-table tbody tr:hover {
            background: #f1f5ff;
            transform: scale(2.01);
        }

        .card {
            transition: .3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }
        

    </style>
</head>

<body>

    <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Student Management System</a>

            <div class="collapse navbar-collapse" id="collapsibleNavId">

                <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link " href="dashboard.php">Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link " href="addcourse.php">Add Course</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link active" href="viewcourse.php">View Course</a>
                    </li>
                </ul>

                <a class="btn btn-success me-2" href="csv.php">
                    Export Data
                </a>

                <a class="btn btn-danger" href="logout.php">
                    Logout
                </a>

            </div>
        </div>
    </nav>

    <div class="container mt-5">

        <h3 class="mb-3">Course Table</h3>

        <div class="table-responsive course-table">

            <table class="table table-bordered table-hover mb-0">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Course Name</th>
                        <th>Description</th>
                        <th>Duration</th>
                        <th>Added By</th>
                    </tr>
                </thead>

                <tbody>

                    <?php
                    $tableResult = $conn->query("SELECT courses1.*,user.name FROM courses1 JOIN user ON courses1.user_id=user.id");

                    while ($row = $tableResult->fetch_assoc()) {
                        ?>

                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['coursename'] ?></td>
                            <td><?= $row['description'] ?></td>
                            <td><?= $row['duration'] ?></td>
                            <td><?= $row['name'] ?></td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </div>

    </div>

    <main>
        <div class="container mt-4">

            <h3 class="mb-3">Course Cards</h3>

            <div class="row g-3">

                <?php while ($row = $result->fetch_assoc()) { ?>

                    <div class="col-md-3">

                        <div class="card h-100">

                            <img class="card-img-top" src="uploads/<?= $row['image'] ?>" alt="Course Image">

                            <div class="card-body">

                                <h5 class="card-title"><?= $row['coursename'] ?></h5>

                                <p class="card-text"><?= $row['description'] ?></p>

                                <p class="card-text">
                                    <strong>Duration:</strong>
                                    <?= $row['duration'] ?>
                                </p>

                                <p class="card-text">
                                    <strong>Added By:</strong>
                                    <?= $row['name'] ?>
                                </p>

                                <?php if ($_SESSION['id'] == $row['user_id']) { ?>

                                    <a class="btn btn-warning" href="edit.php?id=<?= $row['id'] ?>">
                                        Edit
                                    </a>

                                    <a class="btn btn-danger" href="delete.php?id=<?= $row['id'] ?>">
                                        Delete
                                    </a>

                                <?php } ?>

                            </div>

                        </div>

                    </div>

                <?php } ?>

            </div>

        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>