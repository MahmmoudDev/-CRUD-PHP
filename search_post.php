<?php
session_start();
include("./DataBase/connectionDB.php");

$search = $_GET['search'] ?? '';

if (!empty($search)) {
    $searched_value = mysqli_real_escape_string($con, $search);
    $query = "SELECT *, posts.id as postID , categories.name as categoryName , categories.id as categoryID FROM `posts` 
    left JOIN `categories` on posts.category_id = categories.id 
    WHERE posts.title LIKE '%$searched_value%' or categories.name like '%$searched_value%'";
} else {
    $query = "SELECT *, posts.id as postID , categories.name as categoryName 
              FROM `posts` 
              LEFT JOIN `categories` ON posts.category_id = categories.id";
}

$result = mysqli_query($con, $query);
$row = [];
while ($data = mysqli_fetch_assoc($result)) {
    $row[] = $data;
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Post</title>
    <link rel="stylesheet" href="post_style.css">
    <style>

    </style>
</head>
<body>

    <?php if (isset($_SESSION['success'])): ?>
        <div id="success" class="success"><?= $_SESSION['success'] ?></div>
        <?php unset($_SESSION['success']); ?>
    <?php endif; ?>
    <?php if (isset($_SESSION['error'])): ?>
        <div id="success" class="error"><?= $_SESSION['error'] ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>
   
    <form action="search_post.php" method="get">
        <input type="search" class="search" name="search" placeholder="بحث">
    </form>
  
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Image</th>
                <th>Category</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            foreach ($row as $key => $item): ?>
                <tr>
                    <td><?= $item['postID'] ?></td>
                    <td><?= $item['title'] ?></td>
                    <td><?= $item['description'] ?></td>
                    <td><img src="image_uplpde/<?= $item['image'] ?>" alt="Your Image" width="120px"></td>

                    <td><?= ($item['categoryName'] == null) ? "No catgory found" : $item['categoryName'] ?></td>

                    <td>
                        <form method="POST" action="delete_post.php" style="display:inline;">
                            <input type="hidden" name="post_id" value="<?= $item['postID'] ?>">
                            <button type="submit" class="delete-btn">Delete</button>
                        </form>

                        <form method="POST" action="Edite_pots.php" style="display:inline;">
                            <input type="hidden" name="post_id" value="<?= $item['postID'] ?>">
                            <button type="submit" class="edit-btn">Edit</button>
                        </form>
                    </td>

                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>


    <script src="php.js"></script>
</body>

</html>