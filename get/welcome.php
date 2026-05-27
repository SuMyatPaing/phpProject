<?php
if ($_SERVER['REQUEST_METHOD'] == "GET") {
    
    if (isset($_GET['user_name']) && isset($_GET['favorite_color'])) {
        $submitName = $_GET['user_name'];
        $submitColor = $_GET['favorite_color'];
    
    } else {

    echo"You can't access this page directly";
        exit();
    }
}
?>







<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Output</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex justify-center items-center min-h-screen" style=background-color:<?php echo $submitColor;?>>
    <div class="flex flex-col gap-5 rounded-2xl shadow-2xl p-5 w-1/3 bg-gray-300">
        <div class="flex flex-col items-center gap-3">
            <div>
                <img src="../image/person.png" alt="photo" class="w-10 rounded-full bg-gray-500 p-3 ">
            </div>
            <div class="text-center">
                <h1 class="font-bold text-2xl">Hello,<?php echo $submitName;?>!</h1>
                <p class="text-gray-600 text-md text-center">We're glad to have you here.</p>
            </div>
        </div>
        
        <div class="rounded-2xl  flex gap-3 bg-white justify-center items-center p-3 ">
          
            <span class="w-5 h-5 rounded-full" style=background-color:<?php echo $submitColor?>></span>
            <span class="texy-gray-600">Your favorite color is <?php echo $submitColor; ?>.</span>
        </div>

        <div>
            <p class="text-gray-600 text-sm">🔗Look at the URL bar above&#8212;you cana see your data inside it!</p>
        </div>
        <a href="index.php" class="bg-blue-500 rounded-md font-semibold text-center text-white px-8 py-1">&#8592;Go Back</a>

    </div>

</body>

</html>