<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Creation</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>

<body>
    <?php
    include 'connect.php';
    if (isset($_POST['create-post-btn'])) {
        $title = $_POST['title'];
        $description = $_POST['description'];

        if ($title == '') {
            $titleError = 'Title is required';
        }
        if ($description == '') {
            $descriptionError = 'Description is required';
        }
        if ($title != '' && $description != '') {
            mysqli_query($db, "INSERT INTO posts (title, description) VALUES ('$title', '$description')");
            $_SESSION['SuccessMsg'] = 'A post created successfully';
            header('Location: index.php');
        }
    }
    ?>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <div class="card-title">Post Creation Form</div>
                            </div>
                            <div class="col-6">
                                <a href="index.php" class="theme-primary btn-solid btn-styled float-end">Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="post-creation.php" method="POST">
                            <div class="form-group">
                                <label for="">Title</label>
                                <input type="text" name="title"
                                    class="form-control <?php if ($titleError != ''): ?>is-invalid<?php endif ?>"
                                    value="<?php echo $title ?>" placeholder="Enter Post Title">
                                <span class="fg-danger"><?php echo $titleError ?></span>
                            </div>
                            <div class="form-group">
                                <label for="">Description</label>
                                <textarea name="description" id=""
                                    class="form-control <?php if ($descriptionError != ''): ?>is-invalid<?php endif ?>"><?php echo $description ?></textarea>
                                <span class="fg-danger"><?php echo $descriptionError ?></span>
                            </div>

                    </div>
                    <div class="card-footer">
                        <button type="submit" name="create-post-btn" class="theme-primary btn-solid btn-styled">Create
                            Post</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script type="module" src="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-+PW0IDVGGwmpaBQvcXY+W0BcpHpITFB3dSfSoGvDdHtLbrLpSbpGcvtQRM/BJpz+"
        crossorigin="anonymous"></script>

</body>

</html>