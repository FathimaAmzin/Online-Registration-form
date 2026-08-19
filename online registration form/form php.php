<?php

$IndexNumber =$_POST['index'];
$ApplicantFullName =$_POST['name'];
$DateofBirth =$_POST['date'];
$CivilStatus =$_POST['select'];
$MobileNo =$_POST['mobile'];
$NICNo =$_POST['nic'];
$Email =$_POST['email'];
$Address =$_POST['address'];

//database connection

$conn = new mysqli('localhost ','root', '', 'test');
if($conn->connect_error){
    die('connection failed : ' .$conn->connect_error);
}else{
    $stm = $conn->prepare("insert to form page(index,name,date,select,mobile,nic,email,address)
    values(?,?,?,?,?,?,?,?)");
    $stmt->bind_param("isisiiss",$index,$name,$date,$select,$mobile,$nic,$email,$address);
    $stm->execute();
    echo"successfully.....";
    $stm->close();
    $conn->close();

}
?>
