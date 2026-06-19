<?php
try {
    include 'includes/DatabaseConnection.php';

    if (isset($_POST['joketext'])) {
        $sql = 'UPDATE joke SET 
                joketext = :joketext,
                authorid = :authorid,
                categoriesid = :categoryid';

        $image = $_FILES['image']['name'];
        if (!empty($image)) {
            move_uploaded_file($_FILES['image']['tmp_name'], 'images/' . $image);
            $sql .= ', image = :image';
        }

        $sql .= ' WHERE id = :id';

        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':joketext', $_POST['joketext']);
        $stmt->bindValue(':authorid', $_POST['authorid']);
        $stmt->bindValue(':categoryid', $_POST['categoryid']);
        $stmt->bindValue(':id', $_POST['id']);

        if (!empty($image)) {
            $stmt->bindValue(':image', $image);
        }
        
        $stmt->execute();
        header('location: jokes.php');
        exit();

    } else {
        $jokeId = $_GET['id'];
        
        $stmt = $pdo->prepare('SELECT * FROM joke WHERE id = :id');
        $stmt->bindValue(':id', $jokeId);
        $stmt->execute();
        $joke = $stmt->fetch();

        $authors = $pdo->query('SELECT * FROM author')->fetchAll();
        $categories = $pdo->query('SELECT * FROM categories')->fetchAll();

        $title = 'Edit Joke';
        ob_start();
        include 'templates/editjoke.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>