<?php
if($_SERVER['REQUEST_METHOD']=='POST'){
$Title=$_POST['title'];
$Massage=$_POST['massage'];
$con=new mysqli('localhost','root','','lumen_christ');
if($con ){
  //echo  "connection successful";
  $sql="insert into `announcement`(announcement_title,massage)value('$Title','$Massage')";
  $result=mysqli_query($con,$sql);
  if($result){
    echo "data inserted successfully";
  }
  else{
    die(mysqli_error($con)); 
  }
}
else{
    die(mysqli_error($con));
}
}
?>