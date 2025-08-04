<?php 
include './include/connect.php';

?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Display Data</title>
    <link rel="stylesheet" href="style.css?v1=a" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />
  </head>
  <body>
    <h2>Display Student Details</h2>
    <div class="table_container">
      <table class="table">
      <thead>



        <!-- Data will be fetched and populated here by PHP -->
     <?PHP 
     $insert_qurey="select * from login";

     $result=mysqli_query($connection,$insert_qurey);
     if(mysqli_num_rows($result) > 0){
      echo "        <tr>
  <th>ID</th>
  <th>Username</th>
  <th>Email</th>
  <th>Action</th>
</tr>";
     $iid=1;
     if($result){
       while($row=mysqli_fetch_assoc($result)){
        $id=$row['id'];
         $name=$row['Name'];
         $email=$row['email'];
          echo "
  
          <tr>
          <th>$iid</th>
            <th> $name</th>
            <th>$email</th>
            <th>
            <a href='update.php?update_id=$id'><i class='fa-solid fa-pen-to-square'></i></a>
            <a href='delete.php?delete_id=$id'><i class='fa-solid fa-trash'></i></a>
</td>
            </th>
          </tr>";
          $iid++;
       }
           }
     
     else{
       die(mysqli_error($result));
     }
     }else{
      echo "there are not any data to display ";
     }
          ?>
        </thead>
        <tbody id="table-body">
          <!-- Records will be populated here -->
        </tbody>
      </table>
    </div>

    <script src="display.js"></script>
  </body>
</html>
