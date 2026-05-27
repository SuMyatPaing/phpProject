<?php
// form method 
if($_SERVER['REQUEST_METHOD'] == "POST"){
 $submitEmail=$_POST['user_email'];
 $submitPassword=$_POST['user_password'];
 $correctEmail="admin@gmail.com";
 $corrctPassword="admin";

 if($submitEmail == $correctEmail && $submitPassword == $corrctPassword){
    $message="Welcome to Admin";
    $bgColor="bg-green-100 text-green-700";
 }else{
 $message="Invalid email or password ";
    $bgColor="bg-red-100 text-red-700";
 }
}else{

echo"You can't access this page directly";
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
<div class="w-1/3 flex flex-col gap-5 p-5 rounded-lg shadow-md bg-white" >
    <div class="<?php echo $bgColor; ?> rounded-lg p-3">
        <h1 class="font-bold text-xl"><?php echo $message;?></h1>
    <p class="text-md">You entered:<?php echo $submitEmail;?></p>
    </div> 
    <a href="login.php" class="bg-blue-500 rounded-md font-semibold text-center px-8 py-1">Back to login</a>
</div>
</body>
</html>