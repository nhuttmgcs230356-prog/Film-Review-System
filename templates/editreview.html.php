<h2 style="color: #0056b3; border-bottom: 2px solid #0056b3; padding-bottom: 10px;">Edit Film Review</h2>

<form action="" method="post" style="background: #fff3cd; padding: 25px; border-radius: 10px; border: 1px solid #ffeeba; box-shadow: 0 4px 10px rgba(0,0,0,0.05);">
    <input type="hidden" name="id" value="<?=$review['id']?>">

    <label style="font-weight: bold; color: #856404;">Review Content:</label><br>
    <textarea name="reviewtext" rows="5" style="width: 100%; padding: 10px; border-radius: 5px; border: 1px solid #ffeeba;" required><?=htmlspecialchars($review['reviewtext'], ENT_QUOTES, 'UTF-8')?></textarea><br><br>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div style="flex: 1;">
            <label style="font-weight: bold; color: #856404;">Poster Filename:</label><br>
            <input type="text" name="image" value="<?=htmlspecialchars($review['image'], ENT_QUOTES, 'UTF-8')?>" style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffeeba;">
        </div>
        <div style="flex: 1;">
            <label style="font-weight: bold; color: #856404;">Release Date:</label><br>
            <input type="date" name="release_date" value="<?=$review['release_date']?>" style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffeeba;" required>
        </div>
        <div style="flex: 1;">
            <label style="font-weight: bold; color: #856404;">Rating (0-10):</label><br>
            <input type="number" step="0.1" name="rating" value="<?=$review['rating']?>" min="0" max="10" style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffeeba;" required>
        </div>
    </div>

    <div style="display: flex; gap: 20px; margin-bottom: 20px;">
        <div style="flex: 1;">
            <label style="font-weight: bold; color: #856404;">Movie:</label><br>
            <select name="films" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffeeba;">
                <?php foreach ($films as $film): ?>
                    <option value="<?=$film['id']?>" <?=$review['categoryid'] == $film['id'] ? 'selected' : ''?>>
                        <?=htmlspecialchars($film['filmName'], ENT_QUOTES, 'UTF-8')?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div style="flex: 1;">
            <label style="font-weight: bold; color: #856404;">Reviewer:</label><br>
            <select name="authors" required style="width: 100%; padding: 8px; border-radius: 5px; border: 1px solid #ffeeba;">
                <?php foreach ($authors as $author): ?>
                    <option value="<?=$author['id']?>" <?=$review['authorid'] == $author['id'] ? 'selected' : ''?>>
                        <?=htmlspecialchars($author['name'], ENT_QUOTES, 'UTF-8')?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </div>

    <input type="submit" value="Save Changes" style="background: #ffc107; color: black; border: none; padding: 12px 30px; border-radius: 5px; cursor: pointer; font-weight: bold; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
</form>