<?php
session_start();
$allErrors = isset($_SESSION['error']) ? $_SESSION['error'] : [];
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beautiful Form</title>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        form {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            position: relative;
        }
        #error-container {
            display: <?php echo !empty($allErrors) ? 'block' : 'none'; ?>;
            background: linear-gradient(135deg, #ff9a9e 0%, #fecfef 100%);
            border: 2px solid #e74c3c;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 20px;
            color: #c0392b;
            font-weight: bold;
            text-align: center;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
            text-transform: capitalize;
            letter-spacing: 0.5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e8ed;
            border-radius: 10px;
            font-size: 16px;
            background: #f8f9fa;
            transition: all 0.3s ease;
            box-sizing: border-box;
            outline: none;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="number"]:focus,
        input[type="file"]:focus {
            border-color: #ff6b6b;
            background: white;
            box-shadow: 0 0 0 3px rgba(255, 107, 107, 0.1);
            transform: translateY(-2px);
        }
        input[type="file"] {
            padding: 10px;
        }
        button {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: capitalize;
            letter-spacing: 1px;
        }
        button:hover {
            background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.4);
        }
        button:active {
            transform: translateY(-1px);
        }
    </style>
</head>
<body>
<!-- 
        1- make form (name, password, email, age, file)
        2- make validation all inputs 
        3- store allErrors if exists
        4- welcome page with msg
-->
<form action="handle.php" method="post" enctype="multipart/form-data">
    <div id="error-container">
        <?php if (!empty($allErrors)): ?>
            <?php foreach ($allErrors as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <div class="form-group">
        <label for="userName">userName:</label>
        <input type="text" id="userName" placeholder="userName" name="userName">
    </div>

    <div class="form-group">
        <label for="email">email:</label>
        <input type="email" id="email" placeholder="email" name="email">
    </div>

    <div class="form-group">
        <label for="password">password:</label>
        <input type="password" id="password" placeholder="password" name="password">
    </div>

    <div class="form-group">
        <label for="age">age:</label>
        <input type="number" id="age" placeholder="age" name="age">
    </div>

    <div class="form-group">
        <label for="file">file:</label>
        <input type="file" id="file" placeholder="file" name="file">
    </div>

    <button type="submit">login</button>
</form>
</body>
</html>