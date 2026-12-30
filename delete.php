<?php 
require 'connect.php';
 
 $phone_ID = intval($_GET['id'] ?? 0);
 
 $stmt = $pdo->prepare('SELECT phone_ID, phone_name FROM Phones WHERE phone_ID = ?');
 $stmt->execute([$phone_ID]);
 $row = $stmt->fetch();
 
 if (!$row) {
     header('Location: index.php');
     exit;
 }
 
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $stmt = $pdo->prepare('DELETE FROM Phones WHERE phone_ID = ?');
     $stmt->execute([$phone_ID]);
 
     header('Location: index.php');
     exit;
 }
 ?>
 <!DOCTYPE html>
 <html>
 <head>
     <title>Delete</title>
     <link rel="stylesheet" href="style.css">
 </head>
 <body>
     <h1>Delete</h1>
 
     <p>Delete <?php echo htmlspecialchars($row['phone_name']); ?>?</p>
 
     <form action="delete.php?id=<?php echo (int) $phone_ID; ?>" method="post">
         <button type="submit">Yes, delete</button>
         <a href="index.php">Cancel</a>
     </form>
 </body>
 </html> 