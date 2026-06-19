<?php
try{
    include 'includes/DatabaseConnection.php';

    $sql = 'SELECT joke.id, joketext, image, author.name AS authorName, email, categories.name AS categoryName 
        FROM joke
        INNER JOIN author ON authorid = author.id
        INNER JOIN categories ON categoriesid = categories.id';
    
    $jokes = $pdo->query($sql);
    $title = 'Joke list';

    ob_start();
    include 'templates/jokes.html.php';
    $output = ob_get_clean();
}catch (PDOException $e){
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}
include 'templates/layout.html.php';