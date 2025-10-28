<?php

require '../backend/db.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    
    if (isset($_POST['id'])) {
        $id = $_POST['id'];
        
        
        try {
            $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
            $stmt->execute([$id]);
        } catch (PDOException $e) {
          
        }
    }
}


header("Location: index.php");
exit; 
?>