<?php
function totalReviews($pdo) {
    $query = $pdo->prepare('SELECT COUNT(*) FROM review');
    $query->execute();
    $row = $query->fetch();
    return $row[0];
}