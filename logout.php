<?php
session_start();
if (!empty($_SESSION['title'])) {
    session_destroy();
    header('Location: Enter_Data.php');
} else {
    header('Location: Enter_Data.php');
    exit;
}
