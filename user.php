<?php
$users = [
    [
        "name" => "Alex Walker",
        "role" => "Administrator",
        "status" => "Active",
        "avatar" => "AW"
    ],
    [
        "name" => "Sarach Smith",
        "role" => "Editor",
        "status" => "Active",
        "avatar" => "SS"
    ],
    [
        "name" => "Mike John ",
        "role" => "Subscriber",
        "status" => "Inactive",
        "avatar" => "MJ"
    ],
    [
        "name" => "Thant Zin ",
        "role" => "Subscriber",
        "status" => "Inactive",
        "avatar" => "TZ"
    ],
    [
        "name" => " Thansin ",
        "role" => "Editor",
        "status" => "Active",
        "avatar" => "TS"
    ],
    [
        "name" => "Nyein Nyein",
        "role" => "Administeator",
        "status" => "Inactive",
        "avatar" => "NN"
    ],
];
//to filter
$showOnlyActive = false;
//var_dump($users);
//echo"<pre>";
//print_r($users);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Directory</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex justify-center  min-h-screen">
    <div class="bg-blue-300 w-1/2 p-7 rounded-md">
        <header class="flex justify-between">
            <div>
                <h1 class="text-3xl font-semibold">User Directory</h1>
                <p class="text-gray-600">Generated dyniamically using a PHP foreach</p>
            </div>
            <div>

                <p class="text-gray-600">Total User:<?php echo count($users); ?></p>
            </div>
        </header>

        <!-- main -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 py-3 ">
            <?php
            foreach ($users as $user) {
                if($showOnlyActive == true && $user['status'] == 'Inactive'){
                    continue;
                }
                if ($user['status'] == 'Active') {
                    $cardOpacity = "opicity-100 bg-white";
                    $badgeColor = "bg-green-200 text-green-800";
                } else {

                    $cardOpacity = "opicity-50 bg-red-200";
                    $badgeColor = "bg-gray-200 text-red-800";
                }

                ?>
                <div class="flex rounded-2xl shadow-md p-4 gap-5 <?php echo $cardOpacity;?>">
                    <div class="bg-blue-500 text-white rounded-full w-10 h-10 font-bold flex justify-center items-center">
                        <?php
                        echo $user['avatar'];
                        ?>
                    </div>
                    <div class="">
                        <h2 class="font-bold text-md"><?php echo $user['name']; ?></h2>
                        <p class="text-gray-500"><?php echo $user['role']; ?></p>
                        <span
                            class="bg-green-200  text-green-800 font-semibold rounded-md text-sm"><?php echo $user['status']; ?></span>
                    </div>
                </div>
                <?php
            }
            ?>




        </div>
    </div>

</body>

</html>