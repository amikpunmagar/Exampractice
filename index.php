<?php 
require __DIR__ . '/connect.php';
 
 try {
     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
         $phone_name = $_POST['phone_name'];
         $color = $_POST['color'];
         $brand_id = $_POST['brand_id'];
 
         $stmt = $pdo->prepare('INSERT INTO Phones (phone_name, color, brand_id) VALUES (?, ?, ?)');
         $stmt->execute([$phone_name, $color, $brand_id]);
 
         header('Location: index.php');
         exit;
     }
 
     $dropdownStmt = $pdo->query('SELECT brand_id, brand_name FROM Brands');
     $options = $dropdownStmt->fetchAll();
 
     $sql = "SELECT Phones.phone_id, Phones.phone_name, Phones.color, Brands.brand_name
             FROM Phones
             JOIN Brands
             ON Phones.brand_id = Brands.brand_id
             ORDER BY Phones.phone_id ASC";
     $stmt = $pdo->query($sql);
     $rows = $stmt->fetchAll();
 } catch (PDOException $e) {
     exit($e->getMessage());
 }
 ?>
 <!DOCTYPE html>
 <html lang="en">
 <head>
     <meta charset="UTF-8">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Phones</title>
     <link rel="stylesheet" href="style.css">
 </head>
 <body>
     <h1>Phones</h1>
     <form action="index.php" method="post">
         <label for="phone_name">phone name:</label><br>
         <input type="text" id="phone_name" name="phone_name" required><br>
         <label for="color">Color:</label><br>
         <input type="text" id="color" name="color" required><br>
         <label for="brand_id">Category / Brand:</label><br>
         <select id="brand_id" name="brand_id" required>
             <option value="">-- Select --</option>
             <?php foreach ($options as $option): ?>
                 <option value="<?= htmlspecialchars($option['brand_id']) ?>">
                     <?= htmlspecialchars($option['brand_name']) ?>
                 </option>
             <?php endforeach; ?>
         </select><br><br>
         <button type="submit">Add</button>
     </form>
 
     <!-- After the page works: paste searchjoinhtml here -->
 
     <table>
         <tr>
             <th>ID</th>
             <th>phone name</th>
             <th>Color</th>
             <th>Category / Brand</th>
             <th>Actions</th>
         </tr>
         <?php foreach ($rows as $row): ?>
             <tr>
                 <td><?= htmlspecialchars($row['phone_id']) ?></td>
                 <td><?= htmlspecialchars($row['phone_name']) ?></td>
                 <td><?= htmlspecialchars($row['color']) ?></td>
                 <td><?= htmlspecialchars($row['brand_name']) ?></td>
                 <td>
                     <a href="edit.php?id=<?= (int) $row['phone_id'] ?>">Edit</a>
                     <a href="delete.php?id=<?= (int) $row['phone_id'] ?>">Delete</a>
                 </td>
             </tr>
         <?php endforeach; ?>
     </table>
 
     <!-- After the page works: paste searchjoinpages here -->
 </body>
 </html> 