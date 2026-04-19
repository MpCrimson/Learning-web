<?php
$errors = [
    "first_nameerorr" => "",
    "last_nameerorr" => "",
    "emailerorr" => ""
];

$first_name = "";
$last_name = "";
$email = "";

if (isset($_POST['submit'])){
    $first_name = $_POST['first_name']; 
    $last_name  = $_POST['last_name'];
    $email      = $_POST['email'];

    $errors = [
        'first_nameerorr' => '',
        'last_nameerorr' => '',
        'emailerorr' => ''
    ];
    
    if (empty($first_name)) {
        $errors['first_nameerorr'] = "Please fill in your first name";
    }
    if (empty($last_name)) {
        $errors['last_nameerorr'] = "Please fill in your last name";
    }
    if (empty($email)) {
        $errors['emailerorr'] = "Please fill in your email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['emailerorr'] = "Invalid email format";
    }

   
    if (!array_filter($errors)) {
        $sql = "INSERT INTO users (first_name, last_name, email) VALUES (:first_name, :last_name, :email)";
        $stmt = $conn->prepare($sql);
        
        try {
            $isSuccess = $stmt->execute([
                ':first_name' => $first_name,
                ':last_name' => $last_name,
                ':email' => $email
            ]);

            if ($isSuccess) {
                header("Location: index.php");
                exit; 
            } else {
                echo "Failed to save data. Reason: ";
                print_r($stmt->errorInfo());
            }
        } catch (PDOException $e) {
            echo "The query crashed! Reason why: " . $e->getMessage();
        }
    }
}
?>