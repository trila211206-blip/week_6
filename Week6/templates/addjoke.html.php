<form action="" method="post" enctype="multipart/form-data">
    <label for="authorid">Select Author:</label>
    <select name="authorid" id="authorid">
        <?php foreach($authors as $author): ?>
            <option value="<?=$author['id']?>"><?=$author['name']?></option>
        <?php endforeach; ?>
    </select>
    
    <label for="categoryid">Select Category:</label>
    <select name="categoryid" id="categoryid">
        <?php foreach($categories as $category): ?>
            <option value="<?=$category['id']?>"><?=$category['name']?></option>
        <?php endforeach; ?>
    </select>
    <label for="joketext">Type your joke here</label>
    <textarea name="joketext" rows="3" cols="40"></textarea>

    <input type="file" name="image">
    <input type="submit" name="submit" value="Add">
</form>