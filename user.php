<?php
    $users = [
    [
        "name"   => "Alex Walker",
        "role"   => "Administrator",
        "status" => "Active",
        "avatar" => "AW",
    ],
    [
        "name"   => "John",
        "role"   => "Editor",
        "status" => "Active",
        "avatar" => "J
    "],
    [
        "name"   => "Sarah Smith",
        "role"   => "Subscriber",
        "status" => "Inactive",
        "avatar" => "SS",
    ],
    [
        "name"   => "Mike John",
        "role"   => "Administrator",
        "status" => "Active",
        "avatar" => "MJ",
    ],
    [
        "name"   => "Lem Tom",
        "role"   => "Tester",
        "status" => "Inactive",
        "avatar" => "LT",
    ],

    [
        "name"   => "Kalven",
        "role"   => "Video Editor",
        "status" => "Inactive",
        "avatar" => "K",
    ],
    [
        "name"   => "Jacker ",
        "role"   => "Developer",
        "status" => "Inactive",
        "avatar" => "J",
    ],
    ];
    $showOnlyActive = false;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="flex justify-center min-h-screen">
    <div class="bg-blue-300 w-2/3 p-7 rounded-xl shadow-lg">
        <header class="flex justify-between items-center ">
            <div>
                <h1 class="font-bold text-2xl ">User Directory</h1>
                <p class="text-gray-500">Generated dynamically using a PHP foreach loop</p>
            </div>
            <div>
                <p class="text-gray-500"> Total Users: <?php echo count($users); ?></p>
            </div>
        </header>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5 p-4">
            <?php
                foreach ($users as $user) {
                    if ($showOnlyActive == true && $user["status"] == "Inactive") {
                        continue; //skip
                    }
                    if ($user["status"] == "Active") {
                        $cardOpacity = "opacity-100 bg-white";
                        $badgeColor  = "bg-green-200 text-green-800";
                    } else {
                        $cardOpacity = "opacity-50 bg-red-200";
                        $badgeColor  = "bg-gray-200 text-red-800";

                    }
                

            ?>
            <div class="flex rounded-2xl shadow-lg p-4  gap-5 <?php echo $cardOpacity; ?>">
                <div class="rounded-3xl bg-blue-500 w-10 h-10 font-bold flex justify-center items-center">
                    <?php echo $user["avatar"] ?>
                </div>
                <div>
                    <p class="font-bold text-xl"><?php echo $user["name"] ?> </p>
                    <p class="text-gray-700 text-md"><?php echo $user["role"] ?></p>
                    <span
                        class="bg-green-200 text-green-800 rounded-xl px-2 font-semibold <?php echo $badgeColor; ?>"><?php echo $user["status"] ?>
                    </span>
                </div>
            </div>
        <?php } 
        ?>

        </div>

    </div>


</body>

</html>