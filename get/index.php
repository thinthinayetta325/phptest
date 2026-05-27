<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex justify-center items-center min-h-screen bg-blue-300">

<form action="welcome.php" method="GET" class="w-1/3 rounded-3xl shadow-2xl bg-white p-8 flex flex-col gap-4">
<div class="flex flex-col items-center gap-3">
    <div><img src="../images/person.png" class="w-8 rounded-2xl bg-gray-300"></div>
<div>
<h1 class="font-bold text-2xl">Tell Us About Yourself</h1>
<p class="text-gray-400 text-center">Fill in your details below</p>
</div>
</div>
<div class="flex flex-col gap-1">
<label for="user_name" class="font-semibold">Your Name</label>
<input type="text" name="user_name" id="name"placeholder="eg.John Doe" required class="rounded-2xl  p-3 border-2 outline-none focus:ring-2 focus:ring-indigo-300">
</div>
<div class="flex flex-col gap-1">
<label for="fav_color" class="font-semibold">Favorite Color</label>
<input type="text" name="fav_color" id="color"placeholder="eg.Green" required class="rounded-2xl p-3 border-2 outline-none focus:ring-2 focus:ring-indigo-300">
</div>
<button type="submit" class="bg-blue-400 text-white rounded-xl shadow-lg w-full p-3 mt-4">Submit&#8594;</button>











</form>
</body>
</html>
