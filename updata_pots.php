<?php
include("./DataBase/connectionDB.php");
session_start();
if (isset($_POST['update'])) {
    $post_id = (int) $_POST['post_id'];
    $title =  $_POST['title'];
    $description =  $_POST['description'];
    $category_id = (int)$_POST['category_id'];

    $post_image = null;
    if (isset($_FILES['post_image']) && !empty($_FILES['post_image']['name'])) {
        $oldImage = mysqli_fetch_assoc(mysqli_query($con, "SELECT image FROM posts WHERE id=$post_id"))['image'];
        if (!empty($oldImage) && file_exists("./image_uplpde/" . $oldImage)) {
            unlink("./image_uplpde/" . $oldImage);
        }
        $tmp = $_FILES['post_image']['tmp_name'];
        $ext = pathinfo($_FILES['post_image']['name'], PATHINFO_EXTENSION);
        $post_image = uniqid($title, true) . "." . $ext;
        move_uploaded_file($tmp, "./image_uplpde/" . $post_image);
    }


    $fields = [];
    if (!empty($title)) {
        $fields[] = "title='$title'";
    }

    if (!empty($description)) {
        $fields[] = "description='$description'";
    }
    if (!empty($post_image)) {
        $fields[] = "image = '$post_image'";
    }
    if (!empty($_POST['category_id'])) {
    $category_id = (int)$_POST['category_id'];
    $fields[] = "category_id = $category_id";
}

    if (!empty($fields)) {

        // $setData = join(',',$fields);
        $setData = implode(',', $fields);
        $query = "UPDATE posts SET  $setData  WHERE id=$post_id";

        $res = mysqli_query($con, $query);
        if ($res) {
            $_SESSION['success'] = "Post updated success!";
            header("location: post.php");
        } else {
            $_SESSION['error'] = "Update failed: " . mysqli_error($con);
        }
    } else {
        $_SESSION['error'] = "No fields to update!";
    }
}
