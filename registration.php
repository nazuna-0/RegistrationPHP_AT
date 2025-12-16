<?php
$errors = [];
$success = "";
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Validation
    if (!$name) $errors['name'] = "Name is required.";
    if (!$email) $errors['email'] = "Email is required.";
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors['email'] = "Invalid email format.";
    // for min pass
    if (!$password) $errors['password'] = "Password is required.";
    elseif (strlen($password) < 8) $errors['password'] = "Password must be at least 8 characters.";

    // same pass confirmation
    if (!$confirm) $errors['confirm_password'] = "Please confirm your password.";
    elseif ($password !== $confirm) $errors['confirm_password'] = "Passwords do not match.";

    // Save user
    if (empty($errors)) {
        $file = "users.json";
        $users = file_exists($file) ? json_decode(file_get_contents($file), true) ?? [] : [];
        $users[] = [
            'name' => $name,
            'email' => $email,
            'password' => password_hash($password, PASSWORD_DEFAULT)
        ];

        if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
            $success = "Registration successful!";
            $name = $email = '';
        } else {
            $errors['file'] = "Failed to save user data.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Registration Form</title>
<link href="https://fonts.googleapis.com/css2?family=Science+Gothic:wght@100..900&display=swap" rel="stylesheet">
<style>
/* Paste your CSS here */
*{
    font-family: "Science Gothic", sans-serif;
    box-sizing: border-box;
}

body{
    background: rgb(0, 0, 0);
    background-image: url("https://i.pinimg.com/736x/4b/fd/a4/4bfda4340076504834e638552fa4a113.jpg");
    margin: 0;
    padding: 0;
    background-repeat: repeat-x;
    background-size: contain;
}

#form-box{
    width: 370px;
    margin: 100px auto;
    padding: 25px;
    background: rgb(255, 255, 255);
    border-radius: 8px;
}

#form-box h2{
    margin-bottom: 20px;
    background: white;
    text-align: center;
}

#form-box label{
    display: block;
    margin-bottom: -2px;
    background: white;
    text-align: left;
}

.box{
    width: 100%;
    padding: 10px;
    margin-bottom: 18px;
    background: rgb(186, 186, 186);
    border: 1px solid #ccc;
    border-radius: 4px;
}

#button{
    width: 100%;
    padding: 12px;
    background: #ff97c6;
    color: rgb(0, 0, 0);
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 16px;
}

#button:hover{
    background: #ff58b7;
}

.error{
    color: red;
    font-size: 13px;
}

.success{
    color: green;
    font-size: 14px;
    text-align: center;
    margin-bottom: 15px;
}
</style>
</head>
<body>

<div id="form-box">
    <h2>Create Account</h2>

    <!-- Success message -->
    <p class="success"><?php echo $success ?? ''; ?></p>

    <form method="POST">
        <label for="name">Name:</label>
        <input class="box" type="text" id="name" name="name" placeholder="Enter your full name" value="<?php echo htmlspecialchars($name ?? ''); ?>">
        <span class="error"><?php echo $errors['name'] ?? ''; ?></span>

        <label for="email">Email:</label>
        <input class="box" type="email" id="email" name="email" placeholder="Enter your email" value="<?php echo htmlspecialchars($email ?? ''); ?>">
        <span class="error"><?php echo $errors['email'] ?? ''; ?></span>

        <label for="password">Password:</label>
        <input class="box" type="password" id="password" name="password" placeholder="Enter your password">
        <span class="error"><?php echo $errors['password'] ?? ''; ?></span>

        <label for="confirm_password">Confirm Password:</label>
        <input class="box" type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter your password">
        <span class="error"><?php echo $errors['confirm_password'] ?? ''; ?></span>

        <button id="button" type="submit">Register!</button>
    </form>
</div>

</body>
</html>



