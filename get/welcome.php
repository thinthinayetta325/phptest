<?php
    if ($_SERVER['REQUEST_METHOD'] == "GET") {
    if (isset($_GET["user_name"]) && isset($_GET["fav_color"])) {
        $submitName  = $_GET["user_name"];
        $submitColor = $_GET["fav_color"];
    } else {
        echo "You can access this page directly";
        exit();
    }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center min-h-screen" style=background-color:<?php echo $submitColor ?>;>
<div class="flex flex-col gap-3 rounded-xl shadow-2xl p-4 w-1/3 bg-gray-200">
<div class="flex flex-col items-center gap-3" >
<div> <img src="../images/person.png"class="w-10 rounded-2xl bg-gray-300 p-2">
</div >
<div class="text-center">
<h1 class="font-bold text-2xl"> Hello,<?php echo $submitName; ?></h1>
<p class= "text-gray-400 text-center"> We're glad to have you here.</p>
</div>
</div>
<div class="rounded-2xl p-3 flex gap-4 justify-center items-center bg-white">
    <span class="rounded-full w-5 h-5" style=background-color:<?php echo $submitColor; ?> ></span>
    <span class="text-gray-400">Your favorite color is <?php echo $submitColor; ?></span>
</div>
<div>
    <p class="text-gray-600">🔗 Look at the URL bar above&#8212;you can see your data inside it!.</p>
</div>
<a href="index.php" class="bg-blue-400 font-semibold text-center text-white p-8 py-2 rounded-lg">&#8592;Go Back</a>
</div>
</body>
</html>
