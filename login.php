<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-purple-500 to-pink-500 h-screen flex items-center justify-center">

    <div class="bg-white p-8 rounded-2xl shadow-lg w-80">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-700">Login</h2>

        <form action="../controllers/AuthController.php" method="POST">
            
            <input 
                type="text" 
                name="username" 
                placeholder="Username"
                class="w-full p-3 mb-4 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400"
                required
            >

            <input 
                type="password" 
                name="password" 
                placeholder="Password"
                class="w-full p-3 mb-4 border rounded-lg focus:outline-none focus:ring-2 focus:ring-pink-400"
                required
            >

            <button 
                type="submit" 
                name="login"
                class="w-full bg-purple-500 text-white p-3 rounded-lg hover:bg-purple-600 transition"
            >
                Login
            </button>
        </form>
    </div>

</body>
</html>