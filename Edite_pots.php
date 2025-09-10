<?php
include("./DataBase/connectionDB.php");
session_start();
if (isset($_POST['post_id'])) {
    $post_id = (int)$_POST['post_id'];
    // print_r($post_id);
    $query = "SELECT *, posts.id as postID , categories.name as categoryName , categories.id as categoryID FROM `posts` INNER JOIN `categories` on posts.category_id = categories.id where posts.id = $post_id";
    $res = mysqli_query($con, $query);
    $row = mysqli_fetch_assoc($res);
    // print_r($row);die;
}
$query = "SELECT * FROM `categories`";
$result = mysqli_query($con, $query);
$category_row = [];
while ($categories = mysqli_fetch_assoc($result)) {
    $category_row[] = $categories;
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $row['title'] ?? "" ?></title>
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
        <form action="updata_pots.php" method="post" enctype="multipart/form-data">

            <input type="hidden" name="post_id" value="<?= $row['postID'] ?>">
            <input type="text" name="title" placeholder="title" value="<?= $row['title'] ?>">
            <?php if (isset($error["title"])): ?>
                <div class="error-msg"><?= $error["title"] ?></div>
            <?php endif; ?>
            <textarea name="description" placeholder="description" rows="4"><?= $row['description'] ?></textarea>
            <?php if (isset($error["description"])): ?>
                <div class="error-msg"><?= $error["description"] ?></div>
            <?php endif; ?>
            <input type="file" name="post_image">
            <?php if (isset($error["post_image"])): ?>
                <div class="error-msg"><?= $error["post_image"] ?></div>
            <?php endif; ?>

            <?php if (!empty($row['image'])): ?>
                <img src="image_uplpde/<?= $row['image'] ?>" width="150px">
            <?php else: ?>
                <img src="" width="150px" alt="NO Image HERE">
            <?php endif; ?>
            <select name="category_id"> 
                <option disabled>Chooes the category</option>
                <?php foreach ($category_row as $category): ?>
                    <option value="<?= $category['id'] ?>" <?= ($category['id'] == $row['categoryID']) ? "selected" : "" ?>><?= $category['name'] ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($error["category_id"])): ?>
                <div class="error-msg"><?= $error["category_id"] ?></div>
            <?php endif; ?>

            <input type="submit" name="update" class="submit" value="Update">
        </form>
    </div>
</body>

</html>