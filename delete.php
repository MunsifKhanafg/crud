<?php
include  './include/connect.php';
if(isset($_GET['delete_id'])){
  $dd=$_GET['delete_id'];
  $delete_query="delete from login where id=$dd";
  $result=mysqli_query($connection,$delete_query);
  if($result){
    echo "<script>
    alert('ARE YOU WANT DELETE ');
    window.location.href = 'display.php';
</script>";

  }
  else{
    die(mysqli_error($result));
  }

}

?>
