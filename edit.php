<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Post Edition</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>

<body>
    <?php
    include 'connect.php';

    $title = '';
    $description = '';
    $titleError = '';

    $descriptionError = '';

    if (isset($_GET['postId'])) {
        $post_id_to_update = $_GET['postId'];
        echo $post_id_to_update;
        $post = mysqli_query($db,"SELECT * FROM posts WHERE id = $post_id_to_update");
        if(mysqli_num_rows($post)==1){
            foreach ($post as $row){
                $id = $row['id'];
                $title = $row['title'];
                $description = $row['description'];
            }
        }
    }
    if(isset($_POST['update_post_btn'])){
        $postId = $_POST['post_id'];
        $title = $_POST['title'];
        $description = $_POST['description'];

        if(empty($title)){
            $titleError = "The title is required";
        }
        if(empty($description)){
            $descriptionError = "The description is required";
        }

        if(!empty($title)&&!empty($description)){
            mysqli_query($db, "UPDATE posts SET title ='$title', description = '$description' WHERE id = $postId");
            $_SESSION['SuccessMsg']='A post updated successfully';
            header('location:index.php');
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
                                <div class="card-title">Post Edition Form</div>
                            </div>
                            <div class="col-6">
                                <a href="index.php" class="theme-primary btn-solid btn-styled float-end">Back</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="edit.php" method="POST">
                            <input type="hidden" name="post_id" value="<?php echo $id; ?>">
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
                        <button type="submit" name="update_post_btn" class="theme-primary btn-solid btn-styled">Update
                        </button>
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