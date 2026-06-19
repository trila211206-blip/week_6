<?php foreach($jokes as $joke): ?>
    <blockquote>
        <p>
            <?=htmlspecialchars($joke['joketext'], ENT_QUOTES, 'UTF-8')?>
        </p>

        <?php if(!empty($joke['image'])): ?>
            <p><img src="images/<?=htmlspecialchars($joke['image'], ENT_QUOTES, 'UTF-8')?>" alt="Joke image" style="max-width: 250px; display: block; margin: 10px 0;"></p>
        <?php endif; ?>
        
        <p><strong>Category:</strong> <?=htmlspecialchars($joke['categoryName'], ENT_QUOTES, 'UTF-8')?></p>

        (by <a href="mailto:<?=htmlspecialchars($joke['email'], ENT_QUOTES, 'UTF-8');?>">
        <?=htmlspecialchars($joke['authorName'], ENT_QUOTES, 'UTF-8');?></a>)

        <form action="deletejoke.php" method="post">
            <input type="hidden" name="id" value="<?=$joke['id']?>">
            <input type="submit" value="Delete">
            
        </form>
        <a href="editjoke.php?id=<?=$joke['id']?>" style="display: inline-block; padding: 5px 10px; background: #eee; text-decoration: none; border: 1px solid #ccc; color: black; margin-bottom: 5px;">Edit</a>

        <form action="deletejoke.php" method="post" style="display: inline-block;">
            <input type="hidden" name="id" value="<?=$joke['id']?>">
            <input type="submit" value="Delete">
        </form>
    </blockquote>
<?php endforeach;?>