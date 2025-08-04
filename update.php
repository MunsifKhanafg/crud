<?php 
include './include/connect.php';
if(isset($_GET['update_id'])){
  $uid=$_GET['update_id'];
  $up_query="select * from login where id=$uid";
  $result=mysqli_query($connection,$up_query);
if($result){
  $row=mysqli_fetch_assoc($result);
    $name=$row['Name'] ;
  $email=$row['email'];
  $password=$row['password'];
  $c_password=$row['confirmpassword']; 

if(isset($_POST['update'])){
  $u_name=$_POST['username'];
  $u_email=$_POST['email'];
  $u_password=$_POST['password'];
  $u_cpassword=$_POST['c_password'];
  if($u_password===$u_cpassword){
$update_query="UPDATE `login` SET `Name`='$u_name',`email`='$u_email',`password`='$u_password',`confirmpassword`='$u_cpassword' WHERE id=$uid ";
$result_update=mysqli_query($connection,$update_query);
if($result_update){
 echo" <script>window.open('display.php')</script>";
 header('location:display.php');
}}
else{
  echo "the password are not match";
}}
}
else{
  die(mysqli_error($result));
}}


?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Update Student Details</title>
    <link rel="stylesheet" href="style.css?v1=a" />
  </head>
  <body>
    <h2>Update Student Details</h2>
    <div class="form_container">
      <form action="" method="post">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" required value="<?Php echo $name; ?>"/>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" autocomplete="off" required value="<?Php echo $email; ?>" />

        <label for="password">password</label>
        <input type="password" id="password" name="password" required  value="<?Php echo $password; ?>"/>

        <label for="c_password">Place</label>
        <input type="password" id="c_password" name="c_password" required value="<?Php echo $c_password; ?>"/>

        <button type="submit" name="update">Update</button>
      </form>
    </div>
  </body>
</html>
