
<?php
    //form method
    if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $submitEmail     = $_POST["email"];
    $submitPassword  = $_POST["password"];
    $correctEmail    = "admin@gmail.com";
    $correctPassword = "admin123";
    if ($submitEmail == $correctEmail && $submitPassword == $correctPassword) {
        $message = "Welcome to Admin!";
        $bgColor = "bg-green-100 text-green-600";
    } else {
        $message = "Invalid Email or Password!";

        $bgColor = "bg-red-100 text-red-600";
    }
    } else {
    echo "You can access this page directly";
    exit();
    }
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process</title>
     <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex justify-center items-center bg-sky-200">
<div class="flex flex-col gap-4 w-1/3 bg-white rounded-xl shadow-lg p-5">
<div class="p-3 <?php echo $bgColor; ?>">
 <h1 class="font-bold text-xl">  <?php echo $message; ?></h1>
<p>You Entered:<?php echo $submitEmail; ?></p>
</div>
<a href="login.php" class="bg-blue-400 font-semibold text-center p-8 py-2 rounded-lg">Back to login</a>
</div>
</body>
</html>
