<?php


    $username = $_POST['username'];
    $password= $_POST['password'];


    if (!empty($username) || !empty($password)  )
    {
        $host = "localhost";
        $dbusername = "root";
        $dbpassword = "";
        $dbname = "user_db";// table name

        // Create connection
        $conn = new mysqli ($host, $dbusername, $dbpassword, $dbname);

        if (mysqli_connect_error())
        {
            die('Connect Error ('. mysqli_connect_errno() .') '
            . mysqli_connect_error());
        }

        else
        {
            $SELECT = "SELECT username FROM `login` Where username = ? Limit 1";
            $INSERT = "INSERT INTO `login` (`username`, `password`) VALUES (?, ?)";

            //Prepare statement
            $stmt = $conn->prepare($SELECT);
            $stmt->bind_param("s", $INSERT);
            $stmt->execute();
            $stmt->bind_result($INSERT);
            $stmt->store_result();
            $rnum = $stmt->num_rows;

            //checking username
            if ($rnum==0) 
            {
                $stmt->close();
                $stmt = $conn->prepare($INSERT);
                $stmt->bind_param("ss",$username,$password);
                $stmt->execute();
                echo "New record inserted sucessfully";
            }

            else 
            {
                echo "Someone already register using this email";
            }

            $stmt->close();
            $conn->close();
        }
    } 
    else 
    {
        echo "All field are required";
        die();
    }

?>