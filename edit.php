<?php 
require 'connect.php';
 
 $phone_ID = intval($_GET['id'] ?? 0);
 
 $stmt = $pdo->prepare('SELECT phone_ID, phone_name, color, brand_id FROM Phones WHERE phone_ID = ?');
 $stmt->execute([$phone_ID]);
 $row = $stmt->fetch();
 
 if (!$row) {
     header('Location: index.php');
     exit;
 }
 
 $dropdownStmt = $pdo->query('SELECT brand_id, brand_name FROM Brands');
 $options = $dropdownStmt->fetchAll();
 
 if ($_SERVER['REQUEST_METHOD'] === 'POST') {
     $phone_name = $_POST['phone_name'];
     $color = $_POST['color'];
     $brand_id = $_POST['brand_id'];
 
     $stmt = $pdo->prepare('UPDATE Phones SET phone_name = ?, color = ?, brand_id = ? WHERE phone_ID = ?');
     $stmt->execute([$phone_name, $color, $brand_id, $phone_ID]);
 
     header('Location: index.php');
     exit;
 }
 ?>
 <!DOCTYPE html>
 <html>
 <head>
     <title>Edit</title>
     <link rel="stylesheet" href="style.css">
 </head>
 <body>
     <h1>Edit</h1>
 
     <form action="edit.php?id=<?php echo (int) $phone_ID; ?>" method="post">
         <label for="phone_name">Phone name:</label>
         <input type="text" id="phone_name" name="phone_name" value="<?php echo htmlspecialchars($row['phone_name']); ?>">
 
         <label for="color">color:</label>
         <input type="text" id="color" name="color" value="<?php echo htmlspecialchars($row['color']); ?>">
 
         <label for="brand_id">Category / Brand:</label>
         <select id="brand_id" name="brand_id">
             <?php foreach ($options as $option): ?>
                 <option value="<?php echo htmlspecialchars($option['brand_id']); ?>" <?php echo ($option['brand_id'] == $row['brand_id']) ? 'selected' : ''; ?>>
                     <?php echo htmlspecialchars($option['brand_name']); ?>
                 </option>
             <?php endforeach; ?>
         </select>
 
         <button type="submit">Save</button>
         <a href="index.php">Back</a>
     </form>
 </body>
 </html> 