<?php
include 'includes/DatabaseConnection.php';

if (isset($_POST['reviewtext'])) {
    try {
        $sql = 'INSERT INTO review SET 
                reviewtext = :rt, reviewer_name = :rn, image = :img,
                reviewdate = CURDATE(), release_date = :rd, 
                rating = :ra, categoryid = :fid';
                
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':rt' => $_POST['reviewtext'],
            ':rn' => $_POST['reviewer_name'],
            ':img' => $_POST['image'],
            ':rd' => $_POST['release_date'],
            ':ra' => $_POST['rating'],
            ':fid' => $_POST['films']
        ]);
        header('location: reviews.php'); exit();
    } catch (PDOException $e) { $output = 'Error: ' . $e->getMessage(); }
} else {
    $films = $pdo->query('SELECT * FROM film');
    $title = 'Post Review';
    ob_start(); include 'templates/addreview.html.php';
    $output = ob_get_clean();
}
include 'templates/layout.html.php';