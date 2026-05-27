
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center min-h-screen bg-slate-200">
    <div class=" rounded-2xl shadow-2xl bg-white p-6 w-1/4">
<!-- <h1 class="font-bold text-center text-3xl">Secure Login</h1> -->
<form action="process.php" method="POST">
    <h1 class="font-bold text-center text-3xl">Secure Login</h1>
   <div class="flex flex-col gap-3 mt-6">
    <label for="email" class="text-gray-500"> Email</label>
    <input type="email" name="user_email" id="email" class="border border-gray-200 rounded-lg  py-2 outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
    <label for="password" class="text-gray-500">Password</label>
    <input type="password" name="user_password" id="password"  class="border border-gray-200 rounded-lg  py-2 outline-none focus:ring-2 focus:ring-indigo-500 transition" required>
    <button class="bg-blue-500 text-white rounded-lg shadow-md p-3 font-bold mt-2 hover:bg-orange-200">Log in</button>
   </div>
</form>
    </div>
</body>
</html>