<?php
$destinations=[
[  
"image" =>"image/rome.png",
"place" =>"Rome,Italty",
"price"=>"$5.42k",
"duration"=>"10 Days Trip"
],

 [  
"image" =>"image/london.jpg",
"place" =>"London,UK",
"price"=>"$4.2k",
"duration"=>"12 Days Trip"
],
 [  
"image" =>"image/europe.png",
"place" =>"Full Europe",
"price"=>"$15k",
"duration"=>"28 Days Trip"
]

];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Multidimensional Array</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center min-h-screen">
   
<main class="flex flex-col w-2/3">

<header class="text-center">
    <p class="text-gray-600 texl-xl">Top Selling</p>
    <h1 class="font-bold text-3xl">Top Destinations</h1>
</header>
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 mt-4">
    <?php
    foreach($destinations as $item){?>
<div class="w-full rounded-3xl shadow-xl overflow-hidden hover:scale-105 transition duration-300">
    <!-- image -->

<img src="<?php echo $item['image'];?>" alt="image" class="w-full h-64 object-cover rounded-t-3xl">

<div class="bg-white p-3">

<div class="flex justify-between py-3">
    <p class="text-gray-500 text-lg"><?php echo $item['place']; ?></p>
    <p class="text-gray-500"><?php echo $item['price']; ?></p>
</div>
<div class="flex">
<img src="image/telegram1.png" alt="Telegram" class="w-6">
    <p class="text-gray-500 pl-4"><?php echo $item['duration']; ?></p>
</div>

   </div>

</div>
    <?php } ?>
    
   
  
   </div>
</main>

   




   
</body>
</html>