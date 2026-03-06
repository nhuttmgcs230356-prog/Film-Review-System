<?php
try {
    include 'includes/DatabaseConnection.php';
    include 'includes/DataBaseFunctions.php';

    // Chỉ JOIN với bảng film, lấy tên người review trực tiếp từ bảng review
    $sql = 'SELECT review.id, reviewtext, image, reviewer_name, reviewdate, release_date, rating, filmName 
            FROM review 
            INNER JOIN film ON categoryid = film.id
            ORDER BY reviewdate DESC';
            
    $reviews = $pdo->query($sql);
    $title = 'Film Review List';
    $totalReviews = totalReviews($pdo); 

    ob_start();
    include 'templates/reviews.html.php';
    $output = ob_get_clean();
} catch (PDOException $e) {
    $title = 'Database Error';
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';