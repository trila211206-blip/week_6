<form action="" method="post" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?=$joke['id']?>">

    <label for="authorid">Select Author:</label>
    <select name="authorid" id="authorid" required>
        <?php foreach($authors as $author): ?>
            <option value="<?=$author['id']?>" <?php if ($joke['authorid'] == $author['id']) echo 'selected'; ?>>
                <?=$author['name']?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="categoryid">Select Category:</label>
    <select name="categoryid" id="categoryid" required>
        <?php foreach($categories as $category): ?>
            <option value="<?=$category['id']?>" <?php if ($joke['categoriesid'] == $category['id']) echo 'selected'; ?>>
                <?=$category['name']?>
            </option>
        <?php endforeach; ?>
    </select>

    <label for="joketext">Edit your joke here:</label>
    <textarea name="joketext" id="joketext" rows="3" cols="40" required><?=$joke['joketext']?></textarea>
    
    <label for="image">Upload New Image (Leave blank to keep current):</label>
    <input type="file" name="image" id="image">
    
    <?php if(!empty($joke['image'])): ?>
        <div style="clear: both; margin-bottom: 15px;">
            <p>Current image:</p>
            <img src="images/<?=$joke['image']?>" alt="Current image" style="max-width: 150px; border: 1px solid #ccc;">
        </div>
    <?php endif; ?>
    
    <input type="submit" name="submit" value="Save Changes">
</form>