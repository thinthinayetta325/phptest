<?php
    $destinations = [
    ["image"   => "images/Destination 1.png",
        "place"    => "Rome,Italy",
        "price"    => "$5.42k",
        "duration" => "10 Days Trip",
    ],
    ["image"   => "images/Destination 2.jpg",
        "place"    => "London,UK",
        "price"    => "$4.2k",
        "duration" => "12 Days Trip",
    ],
    ["image"   => "images/Destination 3.png",
        "place"    => "Full Europe",
        "price"    => "$15k",
        "duration" => "28 Days Trip",
    ],
    ];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
     <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center min-h-screen">
<main class="flex flex-col w-2/3">
    <header class="text-center">
        <p class="text-gray-600 text-lg">Top Selling</p>
        <h1 class="font-bold text-3xl">Top Destinations</h1>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
        <?php
        foreach ($destinations as $item) {?>
                <div class="w-full rounded-2xl shadow-xl overflow-hidden">
                <div>
                <img src ="<?php echo $item["image"]; ?>" alt="image" class="w-full h-72 object-cover rounded-t-3xl transition-transform duration-300 hover:scale-105">

    </div>
<div class="bg-white p-3">
    <div class="flex justify-between py-3">
    <p class="text-lg text-gray-600"><?php echo $item["place"]; ?></p>
    <p class="text-gray-700 text-md"><?php echo $item["price"]; ?></p>

    </div>
    <div class="flex">
    <img src="images/sent.png" alt="image" class="w-5" >
     <span class="text-gray-700 pl-3"><?php echo $item["duration"]; ?></span >
    </div >
</div>

 </div>
 <?php }?>

</div>
    </main>
</body>
</html>

