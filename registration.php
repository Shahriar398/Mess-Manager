<?php
 
include("db.php");
 
$name="";
$email="";
$password="";
$confirmPassword="";
 
$nameError="";
$emailError="";
$passwordError="";
$confirmPasswordError="";
$message="";
 
if($_SERVER["REQUEST_METHOD"]=="POST")
{
 
$name=$_POST["name"] ?? "";
$email=$_POST["email"] ?? "";
$password=$_POST["password"] ?? "";
$confirmPassword=$_POST["confirm_password"] ?? "";
 
if(empty($name))
{
$nameError="Enter Name";
}
 
if(empty($email))
{
$emailError="Enter Email";
}
 
if(empty($password))
{
$passwordError="Enter Password";
}
 
if(empty($confirmPassword))
{
$confirmPasswordError="Confirm Password";
}
 
else if($password!=$confirmPassword)
{
$confirmPasswordError="Passwords do not match";
}
 
if($nameError=="" && $emailError=="" && $passwordError=="" && $confirmPasswordError=="")
{
 
$check="SELECT * FROM users WHERE email='$email'";
 
$result=mysqli_query($conn,$check);
 
if(mysqli_num_rows($result)>0)
{
$message="Email Already Exists";
}
else
{
 
$sql="INSERT INTO users(name,email,password,role,status)
VALUES('$name','$email','$password','member','active')";
 
if(mysqli_query($conn,$sql))
{
$message="Registration Successful";
}
else
{
$message="Registration Failed";
}
 
}
 
}
 
}
 
?>
 
<!DOCTYPE html>
 
<html>
 
<head>
 
<title>Registration - Mess Manager</title>
 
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
 
.registration-card{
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
margin:0 auto 24px auto;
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
height:56px;
border:1px solid #eeeeee;
border-radius:15px;
padding:0 20px;
font-size:15px;
outline:none;
box-shadow:0 2px 5px rgba(0,0,0,0.04);
margin-bottom:23px;
}
 
.input-box:focus{
border:1px solid #ff5a5f;
}
 
.input-box::placeholder{
color:#aaa;
}
 
.create-button{
width:100%;
height:56px;
border:none;
border-radius:15px;
background:#ff575b;
color:white;
font-size:15px;
font-weight:bold;
cursor:pointer;
margin-top:-2px;
}
 
.create-button:hover{
background:#ff454a;
}
 
.error{
color:red;
font-size:13px;
margin-top:-18px;
margin-bottom:18px;
}
 
.message{
color:green;
text-align:center;
font-size:14px;
margin:15px 0;
}
 
.divider{
display:flex;
align-items:center;
gap:20px;
margin:35px 0;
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
 
.login-button{
display:block;
width:100%;
height:54px;
border:1px solid #d9d9d9;
border-radius:15px;
background:white;
color:#111;
font-size:15px;
font-weight:bold;
text-align:center;
text-decoration:none;
line-height:54px;
}
 
.login-button:hover{
background:#f7f7f7;
}
 
</style>
 
</head>
 
<body>
 
<div class="registration-card">
 
<div class="logo">
 
<span>M</span>
 
</div>
 
<div class="title">
 
Create Account
<br>
with Email
 
</div>
 
<form method="post">
 
<label class="form-label">
 
Your Name
 
</label>
 
<input
type="text"
name="name"
class="input-box"
placeholder="e.g. Md Rahim"
value="<?php echo htmlspecialchars($name);?>"
>
 
<?php
 
if($nameError!="")
{
 
echo '<div class="error">'.$nameError.'</div>';
 
}
 
?>
 
<label class="form-label">
 
Your Email
 
</label>
 
<input
type="email"
name="email"
class="input-box"
placeholder="e.g. rahim@gmail.com"
value="<?php echo htmlspecialchars($email);?>"
>
 
<?php
 
if($emailError!="")
{
 
echo '<div class="error">'.$emailError.'</div>';
 
}
 
?>
 
<label class="form-label">
 
Enter Password
 
</label>
 
<input
type="password"
name="password"
class="input-box"
placeholder="minimum 6 characters"
>
 
<?php
 
if($passwordError!="")
{
 
echo '<div class="error">'.$passwordError.'</div>';
 
}
 
?>
 
<label class="form-label">
 
Confirm Password
 
</label>
 
<input
type="password"
name="confirm_password"
class="input-box"
placeholder="Confirm Password"
>
 
<?php
 
if($confirmPasswordError!="")
{
 
echo '<div class="error">'.$confirmPasswordError.'</div>';
 
}
 
?>
 
<?php
 
if($message!="")
{
 
echo '<div class="message">'.$message.'</div>';
 
}
 
?>
 
<input
type="submit"
value="Create Account"
class="create-button"
>
 
</form>
 
<div class="divider">
 
or
 
</div>
 
<a href="login.php" class="login-button">
 
Already have an account? Login.
 
</a>
 
</div>
 
</body>
 
</html>