<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?=$title?></title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; background: #f0f5ff; margin: 0; }
        header { background: #004494; color: white; padding: 20px; text-align: center; }
        nav { background: #003366; padding: 10px; text-align: center; }
        nav a { color: white; margin: 0 20px; text-decoration: none; font-weight: bold; }
        main { max-width: 1000px; margin: 20px auto; background: white; padding: 0; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .table-header { background: #0056b3; color: white; padding: 15px; font-size: 1.2em; font-weight: bold; }
        .movie-row { display: flex; gap: 20px; padding: 20px; border-bottom: 1px solid #eee; }
        .rating-box { background: #fff3cd; color: #856404; padding: 5px 12px; border-radius: 20px; font-weight: bold; }
    </style>
</head>
<body>
    <header><h1>🎬 WORLD CLASS FILM REVIEWS</h1></header>
    <nav>
        <a href="reviews.php">Review List</a>
        <a href="addreview.php">Add New Review</a>
    </nav>
    <main><?=$output?></main>
</body>
</html>