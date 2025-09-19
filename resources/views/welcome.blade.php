<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Blog Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-gray-900 via-gray-800 to-black text-white min-h-screen flex items-center justify-center">

    <div class="text-center  px-10 py-24">
        <!-- Logo / Title -->
        <h1 class="text-7xl font-extrabold mb-10 bg-clip-text text-transparent bg-gradient-to-r from-yellow-400 to-red-500">
            Welcome to Z Blog
        </h1>
        <p class="text-gray-300 text-lg mb-8">
            شارك أفكارك مع العالم 🌍 – سواء كنت كاتب، مبدع، أو مجرد شخص عنده قصة يحكيها.
        </p>

        <!-- Buttons -->
        <div class="flex flex-col md:flex-row gap-8 justify-center">
            <!-- User Area -->
            <a href="{{ route('posts.index') }}"
               class="px-6 py-3 bg-blue-600 hover:bg-blue-700 rounded-xl text-lg font-semibold shadow-md transition transform hover:scale-105">
                👥 Explore Posts
            </a>

            <a href="{{ route('login') }}"
               class="px-6 py-3 bg-green-600 hover:bg-green-700 rounded-xl text-lg font-semibold shadow-md transition transform hover:scale-105">
                🔑 User Login
            </a>

            <a href="{{ route('register') }}"
               class="px-6 py-3 bg-purple-600 hover:bg-purple-700 rounded-xl text-lg font-semibold shadow-md transition transform hover:scale-105">
                ✍️ Register
            </a>

            <!-- Admin Area -->
            <a href="{{ route('admin.login') }}"
               class="px-6 py-3 bg-red-600 hover:bg-red-700 rounded-xl text-lg font-semibold shadow-md transition transform hover:scale-105">
                🛠️ Admin Login
            </a>
        </div>

        <!-- Footer -->
        <div class="mt-12 text-gray-500 text-sm">
            Developped by Khaled Magdy <br/>
            © {{ date('Y') }} My Blog. All Rights Reserved.
        </div>
    </div>

</body>
</html>
