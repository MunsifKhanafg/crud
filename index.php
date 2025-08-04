<?php
include './include/connect.php';
$all_field="please fill all the field";
$name_req="name is requaird";
$name_spe="name contain character and space only";
$email_req="email are requaird";
$email_error="email are not valid";
$password_req="password are requaid";
$password_pet="password at leaset 8 character one uppercase ,one lowercase ,one digit and one special character";
$conformpassword="the password not match";

$exist="this email already exist";



$error_array=array();

?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<?php
  if(isset($_POST['submit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $password= $_POST['password'];
    $co_password=$_POST['confirm_password'];


    //___________validation_______________
    
    if(empty($name) && empty($email) && empty($password) && empty($co_password)){
      $error_array[]=$all_field;}
      else{
  if(empty($name)){
        $error_array[]=$name_req;}
       if(!preg_match("/^[A-Za-z\s]+$/",$name)){
       $error_array[]=$name_spe;}
       if(empty($email)){
        $error_array[]=$email_req; }
      if(!filter_var($email,FILTER_VALIDATE_EMAIL)){
        $error_array[]=$email_error;      }
      if(empty($password)){
        $error_array[]=$password_req;    }
      if(!preg_match("/^[A-Za-z0-9!@#$%^&*()_]{8,}$/",$password)){
        $error_array[]=$password_pet;}
      if($password!==$co_password){
        $error_array[]=$conformpassword;}
      if(empty($error_array)){
          $insert_q="SELECT * FROM `login` WHERE  email='$email'";
          $res=mysqli_query($connection,$insert_q);
          if(!$res){
            echo "<script>alert('this exmail aleardy exist')</script> ";
          }
          if(mysqli_num_rows($res)>0){
            echo "<script>alert('this exmail aleardy exist')</script> ";
         
           $error_array[]=$exist;
          } 
          else{
            mysqli_real_escape_string($connection ,$email);
      $insert_qurey="INSERT INTO `login`(`Name`, `email`, `password`, `confirmpassword`) VALUES ('$name
    ','$email','$password','$co_password')";
    $result=mysqli_query($connection,$insert_qurey);
    if($result){
    echo "<script>alert('the data are successfully store in database if you want to see click the DISPLAY button down')</script>";}
    else{
      die(mysqli_errno($result));
    }
    }}
          }
        }
      
  
  ?>
  <div class="form_container">
    <form action="" method="post">
    <fieldset>
    <legend>Registration Form</legend>
    <br> 
    <?php 
    
      if(in_array($all_field,$error_array)){
  
      echo " <span class='required'>$all_field<?span?";
    }
    // if(in_array($exist,$error_array)){
      
  
    //   echo " <span class='required'>$exist<?span?";
    // } 
  
     ?><br>
       <div class="required"> <?php
        echo  isset($exist)?$exist:""; 
      ?>
      </div>
        <label for="name">Full Name <span class="required">*</span></label>
        <input type="text" id="name" name="name" placeholder="Enter your name"  value="<?Php  $name; ?>"/> 
        <?php 
         
         if(in_array($name_req,$error_array)){
      
          echo " <span class='required'>$name_req<?span?";
         }
        if(in_array($name_spe,$error_array)){
            echo "<span class='required'>$name_spe </span>";
            }
        ?>
       
          
      <br>
        <label for="email">Email 
        <span class="required">*</span></label>
        <input type="text" id="email" name="email" autocomplete="off"  placeholder="Enter your email" >
        <?php  if(in_array($email_req,$error_array)){
            echo "<span class='required'>$email_req </span>";
            }
            if(in_array($email_error,$error_array)){
               echo "<span class='required'>$email_error </span>";
            }
            ?>
      
        <label for="password">Password
        <span class="required">*</span></label>
        <input type="password" id="password" name="password" placeholder="Enter your password" >
        <?php
        if(in_array($password_req,$error_array)){
          echo "<span class='required'>$password_req </span>";
        }
        if(in_array($password_pet,$error_array)){
          echo "<span class='required'>$password_pet </span>";
        }
        ?>
        <label for="confirm-password">Confirm Password
        <span class="required">*</span></label>
        <input type="password" id="confirm-password" name="confirm_password" placeholder="Confirm your password" >
        <?php if(in_array($conformpassword,$error_array)){
       echo "<span class='required'>$conformpassword
        </span>";
       } ?>
        <div class="buttons">
       <button type="submit" name="submit" id="submit" class="btn">Register</button>
       

      <a href="display.php" class="aa">DISPLAY</a>
    </div>
  </fieldset>
    </form>
  </div>
</body>
</html>
