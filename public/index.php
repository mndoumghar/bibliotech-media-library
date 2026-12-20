<?php

require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/book.php';

$NAMEBUTTON = "ADD";
$action =  $_GET['action'] ?? "";
if($action=== "edit") {
    $NAMEBUTTON = "EDIT";
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

echo $action;
$pdo  = new Database();
$conn = $pdo->getConnection();

$book = new Book($conn);

$books = $book->all();
$findBook =[];
if($id)  {
    $findBook = $book->find($id);
}

 if($action == "delete" && $id >0) {
        echo 'ggg';
        $delete = $book->delete($id);   
        if($update===1) {
            echo 'delete Is Done ....';
        } else {
            echo "Delete Failed ....";
        }
    }
if($_SERVER['REQUEST_METHOD']== 'POST') {
    $data = filter_input_array(INPUT_POST);
        if($NAMEBUTTON === "ADD") {
            if(count($data)<=0) {
                exit("Form Is Empty ...");
            } else {
                $ID  = $book->create(
                            [
                                'isbn' => $_POST['isbn'],
                                'title' => $_POST['title'],
                                'author' => $_POST['author'],
                                'publication_year' => $_POST['publication_year'],
                                'total_copies' =>  (int) $_POST['total_copies'],
                                'available_copies' =>(int) $_POST['available_copies']
                            ]
                );
                
                if ($ID>0) {
                    print_r("new Data Done From ID : $ID");
                }
            }
        }

 
    if($action=== "edit") {
        $update = $book->update($id, $data);
        if($update===1) {
            echo 'Edit Is Done ....';
        }
    }

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<table border "1" >
    <tr>
        <th>id</th>
        <th>isbn</th>
        <th>title</th>
        <th>author</th>
        <th>total_copies</th>
        <th>available_copies</th>
        <th>publication_year</th>
        <th colspan="2">action</th>
    <tr>
    <?php foreach( $books as $book): ?>
        </tr>
            <td><?= $book['id']??'' ?></td>
            <td><?= $book['isbn'] ?></td>
            <td><?= $book['title'] ?></td>
            <td><?= $book['author'] ?></td>
            <td><?= $book['total_copies'] ?></td>
            <td><?= $book['available_copies'] ?></td>
            <td><?= $book['publication_year'] ?></td>
            <td><a href="?action=edit&id=<?= (int) $book['id'] ?>">edit</a></td>
            <td><a href="?action=delete&id=<?= (int) $book['id'] ?>">delete</a></td>
        </tr>
    <?php  endforeach?>
</table>

<div>
    <form action="" method="POST" id="form">
        <fieldset>
            <legend>Edit</legend>
               
                <label for="">author</label>
                <input type="text" name="author" id="" value="<?= $findBook['author']??'' ?>"><br>
               
                <label for="">title</label>
                <input type="text" name="title" id="" value="<?= $findBook['title'] ?? '' ?>"><br>
                
                <label for="">total_copies</label>
                <input type="text" name="total_copies" id="" value="<?= $findBook['total_copies'] ?? '' ?>"><br>
                
                <label for="">isbn</label>
                <input type="text" name="isbn" id="" value="<?= $findBook['isbn'] ?? '' ?>"><br>
               
                <label for="">available_copies</label>
                <input type="text" name="available_copies" id="" value="<?= $findBook['available_copies'] ?? '' ?>"><br>

                <label for="">publication_year</label>
                <input type="text" name="publication_year" id="" value="<?= $findBook['publication_year'] ?? '' ?>"><br>
                <input type="submit" name="edit" value="<?= $NAMEBUTTON ?>">
        </fieldset>
    </form>
</div>

</body>
</html>
