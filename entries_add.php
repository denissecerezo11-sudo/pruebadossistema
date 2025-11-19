<?php require 'includes/config.php'; $mysqli->select_db($db_name);
if($_SERVER['REQUEST_METHOD']==='POST'){
  $pid=intval($_POST['product_id']); $qty=intval($_POST['qty']); $note=$mysqli->real_escape_string($_POST['note']);
  $stmt=$mysqli->prepare('INSERT INTO entries (product_id,qty,note) VALUES (?,?,?)'); $stmt->bind_param('iis',$pid,$qty,$note); $stmt->execute(); $stmt->close();
  // update stock
  $mysqli->query("UPDATE products SET stock = stock + {$qty} WHERE id={$pid}");
  header('Location: entries_list.php'); exit;
}
$products = $mysqli->query('SELECT id,name FROM products');
require 'includes/header.php'; ?>
<div class='card'><div class='card-body'><h3>Registrar entrada</h3><form method='post' class='row g-2'><div class='col-md-6'><select name='product_id' class='form-select'><?php while($p=$products->fetch_assoc()): ?><option value='<?=$p['id']?>'><?=htmlspecialchars($p['name'])?></option><?php endwhile; ?></select></div><div class='col-md-3'><input name='qty' type='number' class='form-control' value='1'></div><div class='col-md-3'><input name='note' class='form-control' placeholder='Nota'></div><div class='col-12 text-end mt-2'><button class='btn btn-success'>Registrar</button></div></form></div></div><?php require 'includes/footer.php'; ?>
