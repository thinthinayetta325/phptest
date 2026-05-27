<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF - 8">
    <meta name="viewport" content="width=device-width, initial-scale = 1.0">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
    </head >
    <body class="bg-gray-400 flex justify-center items-center min-h-screen shadow-xl">
    <form action="process.php" method ="POST" >
    <div class="bg-white rounded-2xl shadow-xl w-96 p-6" >

    <h2  class="font-bold text-center text-2xl"> Secure Login</h2>
    <div class="flex flex-col py-4 gap-2">
    <label for="usr_email" class="font-bold">Email</label>
    <input type="email" name="email" id="usr_email" placeholder= "admin@gmail.com" required class="border-2 rounded-xl shadow-lg p-3 border-gray-400 outline-none focus:ring-2 focus:ring-indigo-400">
</div>
    <div class="flex flex-col py-4 gap-2">
    <label for="user_password" class="font-bold">Password</label>
    <input type="password" name="password" id="user_password" placeholder= "********" minlength="8" required class="border-2 rounded-xl shadow-lg p-3 border-gray-400 outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
    <button type="submit" class="bg-blue-400 text-white rounded-xl shadow-lg w-full p-3 mt-4"> Log In</button>
    </div>
    </form>
    </body>
    </html>
