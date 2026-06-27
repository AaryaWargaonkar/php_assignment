<?php
include "db.php";
if (!isset($_SESSION['id'])) {
    header("Location:login.php");

}
?>



<!doctype html>
<html lang="en" data-bs-theme="light">

<head>
    <title>Title</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />

    <!-- Bootstrap CSS v5.3.8 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous" />
    <style>
        .carousel {
            margin-top: 20px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        .carousel-item img {
            height: 350px;
            object-fit: cover;
            filter: brightness(65%);
        }

        .carousel-caption {
            background: rgba(0, 0, 0, 0.4);
            border-radius: 10px;
            padding: 15px;
            bottom: 30px;
        }

        .carousel-caption h3,
        .carousel-caption p {
            color: white;
            font-weight: bold;
        }

        .navbar {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .welcome-box {

            margin-top: 20px;
            padding: 20px;
            border-radius: 15px;
            text-align: center;
        }

        body {
            background: #88bff6;
        }
    </style>
</head>

<body>
    <header>
        <nav class="navbar navbar-expand-sm navbar-dark bg-dark">
            <div class="container">
                <a class="navbar-brand" href="#">Student Management System</a>



                <div class="collapse navbar-collapse" id="collapsibleNavId">

                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="dashboard.php">Home</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="addcourse.php">Add Course</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="viewcourse.php">View Course</a>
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

    </header>
    <main>
        <div class="container">
            <div id="carouselId" class="carousel slide" data-bs-ride="carousel">
                <ol class="carousel-indicators">
                    <li data-bs-target="#carouselId" data-bs-slide-to="0" class="active" aria-current="true"
                        aria-label="First slide"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="1" aria-label="Second slide"></li>
                    <li data-bs-target="#carouselId" data-bs-slide-to="2" aria-label="Third slide"></li>
                </ol>
                <div class="carousel-inner" role="listbox">
                    <div class="carousel-item active">
                        <img src="https://img.magnific.com/free-vector/education-horizontal-typography-banner-set-with-learning-knowledge-symbols-flat-illustration_1284-29493.jpg"
                            class="w-100 d-block" alt="First slide" />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Course1</h3>
                            <p>Comp Science</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://img.magnific.com/free-vector/flat-international-day-education-horizontal-banner-template_23-2149911241.jpg?semt=ais_hybrid&w=740&q=80"
                            class="w-100 d-block" alt="Second slide" />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Course2</h3>
                            <p>Data Science</p>
                        </div>
                    </div>
                    <div class="carousel-item">
                        <img src="https://cdn.vectorstock.com/i/500p/27/82/education-website-banner-concept-vector-15672782.jpg"
                            class="w-100 d-block" alt="Third slide" />
                        <div class="carousel-caption d-none d-md-block">
                            <h3>Course3</h3>
                            <p>IT</p>
                        </div>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselId" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselId" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>

        </div>
        <div class="welcome-box">
            <h2>Welcome to Student Management System</h2>
            <p class="text-muted mb-0">
                Manage courses efficiently, view course details, and export data with ease.
            </p>
        </div>

    </main>
    <footer>
        <!-- place footer here -->
    </footer>
    <!-- Bootstrap JavaScript Bundle (includes Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>