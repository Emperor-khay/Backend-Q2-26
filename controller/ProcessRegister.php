
<?php
    // PHP logic
    $username = $_GET["username"] ?? "";
    $email = $_GET["email"] ?? "";
    $password = $_GET["password"] ?? "";
    

    
    // Form validation
    // 1. Empty fields and extra white spaces
    if(empty(trim($username)) ){
    echo "Username Must Be Filled!";
    }elseif(empty(trim($email))){
        echo "Email Must Be Filled!";
    }elseif(empty(trim($password))){
        echo "Password Must Be Filled!";
    }else{
        echo "Registration sucessfull";
        header("Location: ./views/welcome.php");
        // exit();
        // echo "Name: ".$username." Email: ".$email." Password: ".$password ;
    }


?>

