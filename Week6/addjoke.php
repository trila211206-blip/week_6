<?php
try {
    include 'includes/DatabaseConnection.php';

    if(isset($_POST['joketext'])){
        $image = $_FILES['image']['name'];
        if (!empty($image)) {
            move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $image);
        }

        $sql = 'INSERT INTO joke SET 
        joketext = :joketext,
        jokedate = CURDATE(),
        image = :image,
        authorid = :authorid,
        categoriesid = :categoryid';
        
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':image', $image);
        $stmt->bindValue(':authorid', $_POST['authorid']);
        $stmt->bindValue(':categoriesid', $_POST['categoriesid']);
        $stmt->execute();
        
        header('location: jokes.php');
    } else {
        $title = 'Add a new joke';
        
        $authors = $pdo->query('SELECT * FROM author')->fetchAll();
        $categories = $pdo->query('SELECT * FROM categories')->fetchAll();
        
        ob_start();
        include 'templates/addjoke.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e){
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>