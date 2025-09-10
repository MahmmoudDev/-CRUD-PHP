<?php
include("./DataBase/connectionDB.php");
session_start();
if (isset($_POST['post_id'])) {
    $post_id = (int)$_POST['post_id'];
    $res = mysqli_query($con, "SELECT image FROM posts WHERE id=$post_id");
    $row = mysqli_fetch_assoc($res);
    if ($row && !empty($row['image'])) {
        unlink("image_uplpde/" . $row['image']);
    }

    $deleteQueru = "DELETE FROM `posts` WHERE `id` = $post_id";
    $result = mysqli_query($con, $deleteQueru);
    if ($result) {
        $_SESSION['success'] = "Post Deleted Successfully";
        if (isset($_SESSION['post_data']) && $_SESSION['post_data']['id'] == $post_id) {
            unset($_SESSION['post_data']);
        }
        header("location: post.php");
        exit;
    } else {
        $_SESSION['error'] = "Error";
        header("Location: post.php");
        exit;
    }
}
