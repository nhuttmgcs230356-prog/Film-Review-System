<h2 style="color: #0056b3;">Post Your Expert Review</h2>

<form action="" method="post" style="background: #e7f3ff; padding: 25px; border-radius: 10px; border: 1px solid #b6d4fe;">
    <label>Review Content:</label><br>
    <textarea name="reviewtext" rows="5" style="width: 100%; border-radius: 5px;" required></textarea><br><br>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div style="flex: 1;">
            <label>Poster Filename (e.g., parasite.jpg):</label><br>
            <input type="text" name="image" style="width: 100%; padding: 8px;">
        </div>
        <div style="flex: 1;">
            <label>Reviewer Name (Type your name):</label><br>
            <input type="text" name="reviewer_name" placeholder="Enter your name..." style="width: 100%; padding: 8px;" required>
        </div>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div style="flex: 1;">
            <label>Release Date:</label><br>
            <input type="date" name="release_date" style="width: 100%; padding: 8px;" required>
        </div>
        <div style="flex: 1;">
            <label>Rating Score (1-10):</label><br>
            <input type="number" step="0.1" name="rating" min="1" max="10" style="width: 100%; padding: 8px;" required>
        </div>
        <div style="flex: 1;">
            <label>Select Movie:</label><br>
            <select name="films" required style="width: 100%; padding: 8px;">
                <option value="">-- Choose Film --</option>
                <?php foreach ($films as $film): ?>
                    <option value="<?=$film['id']?>"><?=$film['filmName']?></option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <input type="submit" value="Publish Review" style="background: #0056b3; color: white; border: none; padding: 12px 30px; border-radius: 5px; cursor: pointer; font-weight: bold;">
</form>