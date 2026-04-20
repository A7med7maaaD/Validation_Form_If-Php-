<?php
/*
1- make form (name, password, email, age, file)
2- make validation all inputs 
3- store errors if exists
4- welcome page with msg
 */
session_start();
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $userName =  htmlspecialchars($_POST["userName"]);
    $email = htmlspecialchars($_POST["email"]);
    $password = htmlspecialchars($_POST["password"]);
    $age = htmlspecialchars($_POST["age"]);
    $file = $_FILES["file"];
    $errors = [];

    if (empty($userName)) {
        $errors["name"] = "name is required";
    } elseif (strlen($userName) < 3) {
        $errors["name"] = "name is must be at least 3 char";
    }

    if (empty($email)) {
        $errors["email"] = "email is required";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors["email"] = "invalid email";
    }

    if (empty($password)) {
        $errors["password"] = "password is required";
    } elseif (strlen($password) < 6) {
        $errors["password"] = "password is must be at least 6 chars";
    }

    if (empty($age)) {
        $errors["age"] = "age is required";
    } elseif ($age < 18 || $age > 65) {
        $errors["age"] = "age is must be at between 18 and  65";
    }

    if ($file["error"] === 0) {
        $fileName = $file["name"];
        $tmpName = $file["tmp_name"];
        $ext = pathinfo($fileName, PATHINFO_EXTENSION);
        $newName = uniqid() . "." . $ext;
        $allExt = ["png", "jpg"];
        $size = $file["size"] / (1024 * 1024);

        if (!in_array($ext, $allExt)) {
            $errors["file"] = "file is must be png or jpg";
        } elseif ($size > 5) {
            $errors["file"] = "file is must less 5mb";
        }
        
    } else {
        $errors["file"] = "file is required";
    }

    if ($errors) {
        $_SESSION['error'] = $errors;
        header("location:form.php");
        exit();
    }
    move_uploaded_file($GLOBALS['tmpName'], "upload/" . $GLOBALS['newName']);
    $_SESSION["userName"] = $userName;
    $_SESSION["email"] = $email;
    header("location:welcome.php");
    exit();
} else {
    header("location:form.php");
}
