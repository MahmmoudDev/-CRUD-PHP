<?php
session_start();
include("./DataBase/connectionDB.php");
$title = $_POST["title"] ?? "";
$description = $_POST["description"] ?? "";
$category_id = $_POST["category_id"] ?? "";

$query = "SELECT * FROM `categories`";
$result = mysqli_query($con, $query);
$row = [];
while ($categories = mysqli_fetch_assoc($result)) {
    $row[] = $categories;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $error = [];
    if (isset($_FILES['post_image'])) {
        $tmp = $_FILES['post_image']['tmp_name'];
        $fileName = $_FILES['post_image']['name'];
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $newName = uniqid($title, true) . "." . $ext;
        move_uploaded_file($tmp, "image_uplpde/" . $newName);
    }

    if (empty($fileName)) {
        $error['post_image'] = "P ost Image Is Required";
    }
    if (empty($title)) {
        $error["title"] = "Title Post Is Required";
    }
    if (empty($description)) {
        $error["description"] = "Description Post Is Required";
    }

    if (empty($category_id)) {
        $error["category_id"] = "category Post Is Required";
    }


    if (empty($error)) {
        mysqli_begin_transaction($con);
        try {
            $query = "INSERT INTO `posts`(`title` , `description` ,`category_id`, `image`) VALUES('$title', '$description' ,'$category_id' , '$newName')";
            $res = mysqli_query($con, $query);
            if ($res) {
                $_SESSION['success'] = "Post Added Successfully";
                // $_SESSION['title'] = $title;
                header("Location: post.php");
                $last_id = mysqli_insert_id($con);
                $postQuery = "SELECT id, title, description, image FROM posts WHERE id = $last_id";
                $postResult = mysqli_query($con, $postQuery);
                $postData = mysqli_fetch_assoc($postResult);
                $_SESSION['post_data'] = $postData;
                mysqli_commit($con);
                exit();
            } else {
                throw new Exception("Insert query failed");
            }
        } catch (\Throwable $th) {
            mysqli_rollback($con);
            $error['error'] = "Transaction failed! Rolled back. Error: " . $th->getMessage();
        }
        mysqli_close($con);
    }
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Php</title>
    <link rel="stylesheet" href="style.css">
    <style>
        select {
            width: 100%;
            padding: 8px 10px;
            margin-bottom: 15px;
            margin-left: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            background-color: #fff;
            font-size: 14px;
            color: #333;
            cursor: pointer;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg fill='%23333' height='24' viewBox='0 0 24 24' width='24' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
            background-repeat: no-repeat;
            background-position: left 10px center;
            background-size: 18px;
            padding-left: 40px;
        }


        select:focus {
            border-color: #000;
        }
    </style>
</head>

<body>


    <div class="form-container">
        <h2>أضف معلوماتك</h2>
        <form action="" method="post" enctype="multipart/form-data">
            <input type="text" name="title" placeholder="title" value="<?= $title ?>">
            <?php if (isset($error["title"])): ?>
                <div class="error-msg"><?= $error["title"] ?></div>
            <?php endif; ?>

            <textarea name="description" placeholder="description" rows="4"><?= $description ?></textarea>
            <?php if (isset($error["description"])): ?>
                <div class="error-msg"><?= $error["description"] ?></div>
            <?php endif; ?>
            <input type="file" name="post_image">
            <?php if (isset($error["post_image"])): ?>
                <div class="error-msg"><?= $error["post_image"] ?></div>
            <?php endif; ?>

            <select name="category_id">
                <option disabled selected>Chooes the category</option>
                <?php foreach ($row as $key => $category): ?>
                    <option value="<?= $category['id'] ?>"><?= $category['name'] ?></option>
                <?php endforeach; ?>
            </select>

            <?php if (isset($error["category_id"])): ?>
                <div class="error-msg"><?= $error["category_id"] ?></div>
            <?php endif; ?>
            <input type="submit" class="submit" value="أرسال">
        </form>
    </div>

</body>

</html>