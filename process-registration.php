<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name     = trim($_POST["name"]);
    $email    = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirm  = $_POST["confirm_password"];
    $errors   = [];

    // Validation
    if (!$name) $errors[] = "Name is required.";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
    if (strlen($password) < 8) $errors[] = "Password must be at least 8 characters.";
    if (!preg_match("/[A-Z]/", $password)) $errors[] = "Password must contain an uppercase letter.";
    if (!preg_match("/[0-9]/", $password)) $errors[] = "Password must contain a number.";
    if (!preg_match("/[^A-Za-z0-9]/", $password)) $errors[] = "Password must contain a special character.";
    if ($password !== $confirm) $errors[] = "Passwords do not match.";

    if (!$errors) {
        $file  = "users.json";
        $users = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
        $users = is_array($users) ? $users : [];

        // Email check
        if (in_array($email, array_column($users, "email"))) {
            $errors[] = "This email is already registered.";
        } else {
            $users[] = [
                "name"          => $name,
                "email"         => $email,
                "password"      => password_hash($password, PASSWORD_DEFAULT),
                "registered_at" => date("Y-m-d H:i:s")
            ];

            if (file_put_contents($file, json_encode($users, JSON_PRETTY_PRINT))) {
                header("Location: index.php?success=1");
                exit;
            } else {
                $errors[] = "Failed to save user.";
            }
        }
    }

    if ($errors) {
        header("Location: index.php?error=" . urlencode(implode("<br>", $errors)) .
               "&name=" . urlencode($name) . "&email=" . urlencode($email));
        exit;
    }
}
?>