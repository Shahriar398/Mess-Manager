<?php
 
session_start();
 
include("db.php");
 
$email="";
$password="";
$error="";
 
if($_SERVER["REQUEST_METHOD"]=="POST")
{
 
$email=$_POST["email"] ?? "";
$password=$_POST["password"] ?? "";
 
if(empty($email))
{
$error="Enter Email";
}
 
else if(empty($password))
{
$error="Enter Password";
}
 
else
{
 
$sql="SELECT * FROM users
WHERE email='$email'
AND password='$password'";
 
$result=mysqli_query($conn,$sql);
 
if(mysqli_num_rows($result)==1)
{
 
$row=mysqli_fetch_assoc($result);
 
$_SESSION["user_id"]=$row["user_id"];
$_SESSION["name"]=$row["name"];
$_SESSION["email"]=$row["email"];
$_SESSION["role"]=$row["role"];
 
header("Location: dashboard.php");
exit();
 
}
 
else
{
 
$error="Invalid Email or Password";
 
}
 
}
 
}
 
?>
 
<!DOCTYPE html>
 
<html>
 
<head>
 
<title>Login - Mess Manager</title>
 
<style>
 
*{
box-sizing:border-box;
}
 
body{
margin:0;
padding:0;
font-family:Arial, sans-serif;
background:#f7f7f9;
display:flex;
justify-content:center;
align-items:center;
min-height:100vh;
}
 
.login-card{
width:512px;
background:white;
border:1px solid #d9d9d9;
border-radius:16px;
padding:30px;
box-shadow:0 2px 6px rgba(0,0,0,0.12);
}
 
.logo{
width:80px;
height:80px;
background:#202020;
border-radius:50%;
margin:0 auto 25px auto;
display:flex;
justify-content:center;
align-items:center;
}
 
.logo span{
font-size:38px;
font-weight:bold;
color:#ff5a5f;
transform:rotate(10deg);
}
 
.title{
text-align:center;
font-size:20px;
font-weight:bold;
line-height:1.7;
color:#222;
margin-bottom:65px;
}
 
.form-label{
display:block;
font-size:15px;
color:#444;
margin-bottom:8px;
}
 
.input-box{
width:100%;
height:58px;
border:1px solid #eeeeee;
border-radius:16px;
padding:0 20px;
font-size:15px;
outline:none;
box-shadow:0 2px 5px rgba(0,0,0,0.04);
margin-bottom:23px;
}
 
.input-box:focus{
border:1px solid #ff5a5f;
}
 
.forgot{
display:block;
text-align:right;
color:#111;
font-size:14px;
font-weight:bold;
text-decoration:underline;
margin-top:-10px;
margin-bottom:25px;
}
 
.login-button{
width:100%;
height:56px;
border:none;
border-radius:15px;
background:#ff575b;
color:white;
font-size:15px;
font-weight:bold;
cursor:pointer;
}
 
.login-button:hover{
background:#ff454a;
}
 
.error{
color:red;
text-align:center;
font-size:14px;
margin:15px 0;
}
 
.divider{
display:flex;
align-items:center;
gap:20px;
margin:28px 0;
color:#888;
font-size:15px;
}
 
.divider::before,
.divider::after{
content:"";
height:1px;
background:#dddddd;
flex:1;
}
 
.register-text{
text-align:center;
font-size:15px;
line-height:1.7;
color:#555;
margin-bottom:20px;
}
 
.register-text span{
color:#ff575b;
}
 
.create-button{
display:block;
width:100%;
height:56px;
border:1px solid #d9d9d9;
border-radius:15px;
background:white;
color:#111;
font-size:15px;
font-weight:bold;
text-align:center;
text-decoration:none;
line-height:56px;
}
 
.create-button:hover{
background:#f7f7f7;
}
 
</style>
 
</head>
 
<body>
 
<div class="login-card">
 
<div class="logo">
 
<span>M</span>
 
</div>
 
<div class="title">
 
Log in to your account
<br>
with Email
 
</div>
 
<form method="post">
 
<label class="form-label">
 
Your Email
 
</label>
 
<input
type="email"
name="email"
class="input-box"
placeholder="Your Email"
value="<?php echo htmlspecialchars($email);?>"
>
 
<label class="form-label">
 
Enter Your Password
 
</label>
 
<input
type="password"
name="password"
class="input-box"
placeholder="minimum 6 characters"
>
 
<a href="#" class="forgot">
 
Forgot Password?
 
</a>
 
<?php
 
if($error!="")
{
 
echo '<div class="error">'.$error.'</div>';
 
}
 
?>
 
<input
type="submit"
value="Login"
class="login-button"
>

 
</form>
 
<div class="divider">
 
or
 
</div>
 
<div class="register-text">
 
Don't have an account in <span>Mess Manager?</span>
<br>
Create your account with Email
 
</div>
 
<a href="registration.php" class="create-button">
 
Create Account
 
</a>
 
</div>
 
</body>
 
</html>