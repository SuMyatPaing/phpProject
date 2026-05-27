<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Get Method</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex justify-center items-center min-h-screen bg-blue-200">
   
    <form action="welcome.php" method="GET" class="rounded-2xl bg-white p-5 flex flex-col gap-4 w-1/3 shadow-2xl">
<div class="flex flex-col items-center gap-3">
     <div>
        <img src="../image/person.png" alt="photo" class="w-10 rounded-full bg-gray-500 p-3 ">
    </div>
    <div>
        <h1 class="font-bold text-2xl">Tell Us About Yourself</h1>
        <p class="text-gray-600 text-md text-center">Fill in your details below</p>
    </div>
</div>
        <div class="flex flex-col gap-1">
            <label for="name" class="font-semibold text-md">Your Name</label>
            <input type="text" name="user_name" id="name" placeholder="e.g.John Doe" required
                class="border-2 border-gray-200 rounded-md p-2 outline-none focus:ring-2 focus:ring-indigo-500 transition">
        </div>
        <div class="flex flex-col gap-1">
            <label for="color" class="font-semibold text-md">Favorite Color</label>
            <input type="text" name="favorite_color" id="color" placeholder="e.g.Blue" required
                class="border-2 border-gray-200 rounded-md p-2 outline-none focus:ring-2 focus:ring-indigo-500 transition">
        </div>
        <button
            class="bg-blue-500 text-white rounded-lg shadow-md p-3 font-bold mt-2 hover:bg-orange-200">Submit&#8594;</button>
    </form>
</body>

</html>