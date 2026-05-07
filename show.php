 <?php
  include_once 'db.php';

?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
      .container{
        border: 1px solid black;
        margin-top: 200px;
        width: 600px;
      }
  
      th,td{
        border: 1px solid black;
      }
    </style>
  </head>
  <body>



<div class="container">
      <h1 class="text-center ">Users</h1>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Name</th>
      <th scope="col">email</th>
      <th scope="col">created at</th>
    </tr>
  </thead>
<?php
$query = "SELECT * FROM `users`";
$result = mysqli_query($cont , $query );
while( $data = mysqli_fetch_assoc($result)){
?>
<tr>
      <th scope="row"><?php echo $data ['id']   ?></th>
      <td><?php echo $data ['name']   ?></td>
      <td><?php echo $data ['email']   ?></td>
      <td><?php echo $data ['created_at']   ?></td>
          <td><a class="btn btn-primary" href="productupdate.php?id=<?php echo $data['id']?>" role="button">update</a></td>
    </tr>
<?php
}
?>
 </table>
</div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html> 


