<?php
include 'includes/DatabaseConnection.php';
try {
    if (isset($_POST['reviewtext'])) {
        $sql = 'UPDATE review SET reviewtext = :rt, image = :img, release_date = :rd, rating = :ra, authorid = :aid, categoryid = :fid WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':rt'=>$_POST['reviewtext'], ':img'=>$_POST['image'], ':rd'=>$_POST['release_date'], ':ra'=>$_POST['rating'], ':aid'=>$_POST['authors'], ':fid'=>$_POST['films'], ':id'=>$_POST['id']]);
        header('location: reviews.php'); exit();
    } else {
        $stmt = $pdo->prepare('SELECT * FROM review WHERE id = :id');
        $stmt->bindValue(':id', $_GET['id']);
        $stmt->execute();
        $review = $stmt->fetch();
        $authors = $pdo->query('SELECT * FROM author');
        $films = $pdo->query('SELECT * FROM film');
        $title = 'Edit Review';
        ob_start(); include 'templates/editreview.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) { $output = 'Error: ' . $e->getMessage(); }
include 'templates/layout.html.php';