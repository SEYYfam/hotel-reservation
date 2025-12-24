<?php
session_start();


$conn = new mysqli("localhost", "root", "", "hotel");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$login_email = $login_password = "";
$signup_email = $signup_password = $signup_password_confirm = "";
$login_errors = [];
$signup_errors = [];
$signup_success = "";


if (isset($_POST['login'])) {


    if (empty($_POST["login_email"])) {
        $login_errors["email"] = "Email is required";
    } else {
        $login_email = trim($_POST["login_email"]);
        if (!filter_var($login_email, FILTER_VALIDATE_EMAIL)) {
            $login_errors["email"] = "Invalid email format";
        }
    }


    if (empty($_POST["login_password"])) {
        $login_errors["password"] = "Password is required";
    } else {
        $login_password = $_POST["login_password"];
    }


    if (empty($login_errors)) {
        $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
        $stmt->bind_param("s", $login_email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($login_password, $user["password"])) {
                $_SESSION["user_id"] = $user["id"];
                $_SESSION["user_email"] = $login_email;
                header("Location: reservation.php");
                exit;
            } else {
                $login_errors["password"] = "Incorrect password";
            }
        } else {
            $login_errors["email"] = "Account not found";
        }
        $stmt->close();
    }
}


if (isset($_POST['signup'])) {

 
    if (empty($_POST["signup_email"])) {
        $signup_errors["email"] = "Email is required";
    } else {
        $signup_email = trim($_POST["signup_email"]);
        if (!filter_var($signup_email, FILTER_VALIDATE_EMAIL)) {
            $signup_errors["email"] = "Invalid email format";
        }
    }


    if (empty($_POST["signup_password"])) {
        $signup_errors["password"] = "Password is required";
    } else {
        $signup_password = $_POST["signup_password"];
        if (strlen($signup_password) < 6) {
            $signup_errors["password"] = "Password must be at least 6 characters";
        }
    }

   
    if (empty($_POST["signup_password_confirm"])) {
        $signup_errors["confirm"] = "Confirm your password";
    } else {
        $signup_password_confirm = $_POST["signup_password_confirm"];
        if ($signup_password !== $signup_password_confirm) {
            $signup_errors["confirm"] = "Passwords do not match";
        }
    }

  
    if (empty($signup_errors)) {
        $hashed_password = password_hash($signup_password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
        $stmt->bind_param("ss", $signup_email, $hashed_password);

        if ($stmt->execute()) {
            $signup_success = "Account created successfully! You can log in now.";
            $signup_email = $signup_password = $signup_password_confirm = "";
        } else {
            $signup_errors["db"] = "Database error: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ruya Hotel - Login/Sign Up</title>

<style>

* {
   margin:0;
    padding:0; 
    box-sizing:border-box; 
    font-family:Arial; }
body { 
  background:#f2f2f2; }
main { 
  display:flex;
   gap:10px; 
   padding:10px 0 0 0;
    height:calc(100vh - 120px); }
article { 
  flex:1; 
  background:white; 
  border-radius:12px; 
  padding:30px 40px; 
  display:flex; 
  justify-content:center; 
  align-items:center; 
  overflow-y:auto; }
.login-container {
   width:100%; 
   height:100%; 
   display:flex; 
   justify-content:center; 
   align-items:flex-start; 
   gap:40px; flex-wrap:wrap; }
.login-card { 
  width:400px;
   background:#ffffff; 
   padding:35px; 
   border-radius:18px; 
   border:1px solid #e8e2d0; 
   text-align:center; 
   box-shadow:0 4px 15px rgba(0,0,0,0.08); }
.login-card h2 {
   font-family:"Playfair Display", serif;
    font-size:26px; 
    color:#8b6b3d;
     margin-bottom:10px; }
.login-card p { 
  font-size:16px; 
  color:#666666; 
  margin-bottom:30px; }
.login-label { 
  display:block; 
  font-size:15px; 
  margin-bottom:8px; 
  color:#5a451f; 
  font-weight:500; }
.login-input {
   width:100%; 
   padding:14px 16px;
    margin-bottom:5px; 
    border:1px solid #d4c9af; 
    border-radius:10px; 
    font-size:15px; }
.login-input:focus { 
  outline:none; 
  border-color:#b89446; 
  box-shadow:0 0 0 3px rgba(184,148,70,0.2); }
.login-btn { 
  width:100%; 
  padding:14px; 
  background:#b89446; 
  color:white; 
  border:none; 
  border-radius:10px; 
  font-size:16px; 
  cursor:pointer; 
  margin-top:10px; }
.login-btn:hover { 
  background:#a5823a; }
.error { 
  color:#d32f2f; 
  font-size:13px; 
  -height:18px; 
  margin-bottom:10px; 
  text-align:left; }
.reset-link { 
  margin-top:25px; 
  font-size:14px; 
  color:#666666; }
.reset-link a { 
  color:#b89446; 
  text-decoration:none; }

.button-row { 
  display:flex; 
  justify-content:center; 
  gap:20px; 
  margin-bottom:20px; 
  flex-wrap:wrap; }
.button-row button { 
  width:150px; 
}
.success-msg { 
  color: green; 
  font-size:14px; 
  margin-bottom:15px; }
</style>
</head>

<body>

<?php include 'header.php'; ?>
<main>
<?php include 'aside.php'; ?>

<article>
<div class="login-container">

<div class="login-card">
<h2>Sign In</h2>
<form method="post" novalidate>
<label class="login-label">Email</label>
<input type="email" name="login_email" class="login-input" value="<?= htmlspecialchars($login_email) ?>">
<div class="error"><?= $login_errors["email"] ?? "" ?></div>

<label class="login-label">Password</label>
<input type="password" name="login_password" class="login-input">
<div class="error"><?= $login_errors["password"] ?? "" ?></div>

<button class="login-btn" type="submit" name="login">Login</button>
</form>
</div>


<div class="login-card">
<h2>Sign Up</h2>

<?php if ($signup_success): ?>
<div class="success-msg"><?= $signup_success ?></div>
<?php endif; ?>

<form method="post" novalidate>
<label class="login-label">Email</label>
<input type="email" name="signup_email" class="login-input" value="<?= htmlspecialchars($signup_email) ?>">
<div class="error"><?= $signup_errors["email"] ?? "" ?></div>

<label class="login-label">Password</label>
<input type="password" name="signup_password" class="login-input">
<div class="error"><?= $signup_errors["password"] ?? "" ?></div>

<label class="login-label">Confirm Password</label>
<input type="password" name="signup_password_confirm" class="login-input">
<div class="error"><?= $signup_errors["confirm"] ?? "" ?></div>

<?php if (isset($signup_errors["db"])): ?>
<div class="error"><?= $signup_errors["db"] ?></div>
<?php endif; ?>

<button class="login-btn" type="submit" name="signup">Sign Up</button>
</form>
</div>

</div>
</article>
</main>

<?php include 'footer.php'; ?>
</body>
</html>



<script>
  /*
document.getElementById("loginForm").addEventListener("submit", function(e){
  e.preventDefault();
  let inValid = false;

  document.querySelectorAll(".error").forEach(el => el.textContent = "");

  const email = document.getElementById("email").value.trim();
  const password = document.getElementById("password").value.trim();
  
  const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
  if(email === ""){
    document.getElementById("emailError").textContent = "Email is required";
    inValid = true;
  } else if(!emailPattern.test(email)){
    document.getElementById("emailError").textContent = "Invalid email format";
    inValid = true;
  }

  if(password === ""){
    document.getElementById("passwordError").textContent = "Password is required";
    inValid = true;
  } else if(password.length < 6){
    document.getElementById("passwordError").textContent = "Password must be at least 6 characters";
    inValid = true;
  } else if(password.length > 30){
    document.getElementById("passwordError").textContent = "Password is too long";
    inValid = true;
  }

  if(!inValid){
    alert("Login successful! Welcome to My Hotel Dashboard.");
    window.location.href = "index.php";
  }
});
</script>*/


