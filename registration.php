<?php 
// registration.php session_start(); 
 
$db_host = '25rp20388_db'; 
$db_user = 'root'; 
$db_pass = 'rootpassword'; 
$db_name = '25rp20388_shareride_db'; 
 
$conn = new mysqli($db_host, $db_user, $db_pass, $db_name); if ($conn->connect_error) {     die("DB connection failed: " . $conn->connect_error); 
} 
 
$errors = []; 
$success = ''; 
 
if ($_SERVER['REQUEST_METHOD'] === 'POST') { 
    $firstname = trim($_POST['firstname'] ?? ''); 
    $lastname  = trim($_POST['lastname'] ?? ''); 
    $gender    = trim($_POST['gender'] ?? ''); 
    $email     = trim($_POST['email'] ?? ''); 
    $password  = $_POST['password'] ?? ''; 
 
    if (!$firstname || !$lastname || !$email || !$password) { 
        $errors[] = "Please fill in all required fields."; 
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) { 
        $errors[] = "Invalid email format."; 
    } 
 
    if (empty($errors)) { 
        // check if email exists 
        $stmt = $conn->prepare("SELECT user_id FROM tbl_users WHERE user_email = ?"); 
        $stmt->bind_param("s", $email); 
        $stmt->execute();         $stmt->store_result();         if ($stmt->num_rows > 0) { 
            $errors[] = "Email already registered."; 
        } else { 
            $stmt->close(); 
            $hashed = password_hash($password, PASSWORD_DEFAULT); 
            $stmt = $conn->prepare("INSERT INTO tbl_users (user_firstname, user_lastname, user_gender, user_email, user_password) VALUES (?,?,?,?,?)"); 
            $stmt->bind_param("sssss", $firstname, $lastname, $gender, $email, $hashed); 
            if ($stmt->execute()) { 
                $success = "Registration successful. You may <a href='login.php'>login</a> now."; 
            } else { 
                $errors[] = "Registration failed: " . $conn->error; 
            } 
            $stmt->close(); 
        } 
    } 
} 
?> 