<?php
include "db.php";

if(!isset($_SESSION['id'])){
    header("Location:login.php");
}

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $sql=$conn->prepare("SELECT * FROM courses1 WHERE id=?");
    $sql->bind_param("i",$id);
    $sql->execute();
    $course=$sql->get_result()->fetch_assoc();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $coursename=$_POST['coursename'];
    $description=$_POST['description'];
    $duration=$_POST['duration'];

    if(!empty($_FILES['image']['name'])){
        $image=$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],"uploads/$image");

        $sql=$conn->prepare("UPDATE courses1 SET coursename=?,image=?,description=?,duration=? WHERE id=?");
        $sql->bind_param("ssssi",$coursename,$image,$description,$duration,$id);
    }else{
        $sql=$conn->prepare("UPDATE courses1 SET coursename=?,description=?,duration=? WHERE id=?");
        $sql->bind_param("sssi",$coursename,$description,$duration,$id);
    }

    if($sql->execute()){
        header("Location:viewcourse.php");
    }
}
?>

<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow">
                <div class="card-header">
                    <h3>Edit Course</h3>
                </div>

                <div class="card-body">
                    <form method="POST" enctype="multipart/form-data">

                        <div class="mb-3">
                            <label class="form-label">Course Name</label>
                            <input type="text" class="form-control" name="coursename" value="<?= $course['coursename'] ?>" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Current Image</label><br>
                            <img src="uploads/<?= $course['image'] ?>" width="200" class="img-thumbnail">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Choose New Image (Optional)</label>
                            <input type="file" class="form-control" name="image">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="4"><?= $course['description'] ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Duration</label>
                            <input type="text" class="form-control" name="duration" value="<?= $course['duration'] ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">Update Course</button>
                        <a href="viewcourse.php" class="btn btn-secondary">Back</a>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>