<?php
session_start();
include("connect.php");

if (isset($_GET['post_id_to_delete'])) {
    $post_id_to_delete = $_GET['post_id_to_delete'];
    mysqli_query($db, "DELETE FROM posts WHERE id = $post_id_to_delete");
    $_SESSION['SuccessMsg']='A post deleted successfully';
    header('location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Basic CRUD Project</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-MKn5NWVBEuQXJE7TSKSgPUmMiSCmVTfCsR+VSSeQpHnoyJQZZFn/kBn+Ht5jZDPQ" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-6">
                                <div class="card-title">Posts</div>
                            </div>
                            <div class="col-6">
                                <a href="post-creation.php" class="theme-primary btn-solid btn-styled float-end">+ Add
                                    New</a>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['SuccessMsg'])): ?>
                            <div class="alert theme-success " role="alert">
                                <?php
                                echo $_SESSION['SuccessMsg'];
                                unset($_SESSION['SuccessMsg']);
                                ?>
                                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"
                                    aria-label="Close"></button>
                            </div>
                        <?php endif ?>
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $posts = mysqli_query($db, "SELECT * FROM posts");
                                foreach ($posts as $post) {
                                    ?>
                                    <tr>
                                        <td><?php echo $post['id']; ?></td>
                                        <td><?php echo $post['title']; ?></td>
                                        <td><?php echo $post['description']; ?></td>
                                        <td>
                                            <a href="edit.php?postId=<?php echo $post['id'] ?>"
                                                class="theme-primary btn-solid btn-styled">Edit</a>
                                            <a href="index.php?post_id_to_delete=<?php echo $post['id'] ?>" onclick="confirm('Are you sure you want to delete?');"
                                                class="theme-danger btn-solid btn-styled">Delete</a>
                                        </td>
                                    </tr>
                                    <?php
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">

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