<?php
session_start();
include("config.php");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        // Redirect based on role
        if ($user['role'] == 'patient') {
            header("Location: ../pages/user/dashboard.php");
        } elseif ($user['role'] == 'doctor') {
            header("Location: ../pages/admin/dashboard.php");
        } else {
            echo "Unauthorized role.";
        }
        exit;
    } else {
        echo "Invalid login credentials! \n";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>MedChainAI - Login</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="flex items-center justify-center h-screen bg-gray-100">
        <div class="bg-white shadow-lg rounded-2xl p-8 w-96">
            <h1 class="text-2xl font-bold text-center text-blue-600 mb-6">MedChainAI</h1>

            <!-- Role Selection -->
            <div class="flex justify-between mb-6">
            <button class="w-1/2 mr-2 bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-xl">
                Patient Login
            </button>
            <button class="w-1/2 ml-2 bg-green-500 hover:bg-green-600 text-white py-2 rounded-xl">
                Doctor Login
            </button>
            </div>

            <!-- Login Form -->
            <form id="loginForm" action="login.php" method="post">
                <input type="text" name= "username" placeholder="Username" class="w-full mb-4 px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                <input type="password" name="password" placeholder="Password" class="w-full mb-6 px-3 py-2 border rounded-lg focus:ring-2 focus:ring-blue-400">
                <button type = "submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-xl">
                Login
                </button>
            </form>
        </div>

        <!--
         <script>
            document.getElementById('loginForm').addEventListener('submit', function(e){
            e.preventDefault();

            const formData = new FormData(this);

            fetch('api/login.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success'){
                    if(data.role === 'patient'){
                        window.location.href = 'patient_dashboard.html?user_id=1'; // replace 1 dynamically
                    } else {
                        window.location.href = 'doctor_dashboard.html?user_id=1';
                    }
                } else {
                alert(data.message);
                }
            });
            });
        </script>
        
        -->
       
    </body>
</html>
