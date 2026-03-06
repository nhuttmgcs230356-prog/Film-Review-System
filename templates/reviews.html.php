<div class="table-header">
    Total Reviews: <?=$totalReviews?>
</div>

<?php foreach ($reviews as $review): ?>
<div class="movie-row">
    <div style="width: 160px;">
        <?php if (!empty($review['image'])): ?>
            <img src="images/<?=htmlspecialchars($review['image'], ENT_QUOTES, 'UTF-8')?>" 
                 alt="Poster" style="width: 100%; border-radius: 5px; box-shadow: 0 2px 8px rgba(0,0,0,0.2);">
        <?php endif; ?>
    </div>

    <div style="flex: 1;">
        <h2 style="color: #004494; margin: 0 0 10px 0;"><?=htmlspecialchars($review['filmName'], ENT_QUOTES, 'UTF-8')?></h2>
        
        <p style="margin-bottom: 15px;">
            <span class="rating-box">⭐ Score: <?=($review['rating'] ?? 'N/A')?>/10</span>
            <span style="margin-left: 15px; color: #666;">📅 Released: <?=($review['release_date'] ?? 'TBA')?></span>
        </p>

        <p style="font-style: italic; color: #444; line-height: 1.6; background: #f9f9f9; padding: 10px; border-radius: 5px;">
            "<?=htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8')?>"
        </p>

        <p style="font-size: 0.9em; color: #777;">
            Reviewer: <strong><?=$review['name']?></strong> | Date: <?=$review['reviewdate']?>
        </p>

        <div style="margin-top: 15px;">
            <a href="editreview.php?id=<?=$review['id']?>" style="background: #ffc107; color: black; padding: 6px 15px; text-decoration: none; border-radius: 4px; font-weight: bold;">Edit</a>
            <form action="deletereview.php" method="post" style="display: inline;" onsubmit="return confirm('Delete this?');">
                <input type="hidden" name="id" value="<?=$review['id']?>">
                <input type="submit" value="Delete" style="background: #dc3545; color: white; border: none; padding: 7px 15px; border-radius: 4px; cursor: pointer; font-weight: bold;">
            </form>
        </div>
    </div>
</div>
<?php endforeach; ?>