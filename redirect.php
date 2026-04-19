<?php
session_start();
include('connection.php');

// Connect to server and select databse.


// username and password sent from form 
$myusername=$_POST['email']; 
$mypassword=$_POST['password']; 


if(isset($_POST['login']))
{
    $type = $_POST['type'];
    
    // Determine target table and redirect location based on user type
    $table = "";
    $redirect = "";
    
    if ($type === 'user') {
        $table = "user";
        $redirect = "index1.php";
    } elseif ($type === 'author') {
        $table = "author";
        $redirect = "admin/dashboard/dashboard.php";
    } elseif ($type === 'admin') {
        $table = "admin"; 
        $redirect = "admin/dashboard/dashboard.php";
    }

    if ($table !== "") {
        try {
            // Use double quotes for table names in PostgreSQL
            $stmt = $con->prepare("SELECT * FROM \"$table\" WHERE email = ?");
            $stmt->execute([$myusername]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($row) {
                // Verify password using password_verify
                if (password_verify($mypassword, $row['password'])) {
                    $_SESSION['user'] = $type;
                    $_SESSION['uid'] = $row['id'];
                    $_SESSION['name'] = $row['name'] ?? $row['email'];
                    if ($type === 'author') {
                        $_SESSION['email'] = $row['email'];
                    }
                    header("location:$redirect");
                    exit();
                } else {
                    header("location:login.php?st=fail");
                    exit();
                }
            } else {
                header("location:login.php?st=fail");
                exit();
            }
        } catch (PDOException $e) {
            header("location:login.php?st=fail"); // Or show error in debug mode
            exit();
        }
    } else {
        header("location:login.php?st=fail");
        exit();
    }
}

?>
 
 



