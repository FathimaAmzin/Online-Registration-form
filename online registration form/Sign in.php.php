<?php

$Username = $_POST['Usernme'];
$Password = $_POST['Password'];

if (!empty($Username) || !empty ($Password))

{
    $host = "localhost";   //database connecting area
    $dbUsername = "root";
    $dbPassword = "";
    $dbName = "sign in page 1"; 

    // create connection
    $conn = new mysqli ($host , $dbUsername , $dbPassword , $dbName);

    if (mysqli_connect_error()){
        die('connect error('.
        mysqli_connect_errno() . ') '
        . mysqli_connect_error());
    }

    else {
        $SELECT = "SELECT Emil FROM signin  WHERE Emil = ? Limit 1"; 
          // from mean db table name
        $INSERT = "INSERT Into signin (Username, password) 
        values (? ,? , ?)";  
        // new data added so using for ? mark

    //prepare statment
      $stmt = $conn - >prepare($SELECT);
      $stmt - >bind_param("s" , $Emil);
      $stmt - >execute();
      $stmt - >bind_result($Emil);
      $stmt - >store_result();
      $rnum = $stmt - >num_rows;
          }

    //checkink username
    if ($rnum ==0) {
        $stmt - >close();
        $stmt = $conn ->prepare($INSERT);
        $stmt - >bind_param("sss" , $Username , $Emil , $Password);
        $stmt - >execute();
        echo "new record inserted sucessfully";
    }      
    else {
        echo "someone already register using this email"
    }
    $stmt - >close();
    $stmt - >close();
}
else {
    echo "all field are required";
    die(); // server close
}
?>