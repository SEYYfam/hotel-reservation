<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ruya Hotel New Reservation</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<?php include 'header.php'; ?>
<main>
<?php include 'aside.php'; ?>
<article>

<div class="header-container">
  <div class="left">
    <h1>New Reservation</h1>
    <p>Create a new guest reservation</p>
  </div>
  <div class="right">
    <div class="btn-row">
      <button class="btn-submit"><a href="cancleR.php">Cancel Reservation</a></button>
      <button class="btn-submit"><a href="viewR.php">View Reservation</a></button>
    </div>
  </div>
</div>

<div class="form-box">

<?php

$conn = new mysqli("localhost", "root", "", "hotel");
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}


$firstName = $lastName = $email = $phone = "";
$checkInDate = $checkOutDate = "";
$roomType = "";
$guestCount = 2;

$errors = [];
$success = "";


if ($_SERVER["REQUEST_METHOD"] === "POST") {

   
    if (empty($_POST["first_name"])) {
        $errors["first_name"] = "First name is required";
    } else {
        $firstName = trim($_POST["first_name"]);
        if (!preg_match("/^[a-zA-Z ]+$/", $firstName)) {
            $errors["first_name"] = "Only letters allowed";
        }
    }

   
    if (empty($_POST["last_name"])) {
        $errors["last_name"] = "Last name is required";
    } else {
        $lastName = trim($_POST["last_name"]);
        if (!preg_match("/^[a-zA-Z ]+$/", $lastName)) {
            $errors["last_name"] = "Only letters allowed";
        }
    }

  
    if (empty($_POST["email"])) {
        $errors["email"] = "Email is required";
    } else {
        $email = trim($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format";
        }
    }

 
    if (empty($_POST["phone"])) {
        $errors["phone"] = "Phone number is required";
    } else {
        $phone = trim($_POST["phone"]);
        if (!preg_match("/^\+251[0-9]{9}$/", $phone)) {
            $errors["phone"] = "Phone must start with +251 and 9 digits";
        }
    }

  
    if (empty($_POST["check_in"])) {
        $errors["check_in"] = "Check-in date required";
    } else {
        $checkInDate = $_POST["check_in"];
    }

    if (empty($_POST["check_out"])) {
        $errors["check_out"] = "Check-out date required";
    } else {
        $checkOutDate = $_POST["check_out"];
        if ($checkOutDate <= $checkInDate) {
            $errors["check_out"] = "Check-out must be after check-in";
        }
    }

 
    if (empty($_POST["room_type"])) {
        $errors["room_type"] = "Room type is required";
    } else {
        $roomType = $_POST["room_type"];
    }

 
    if (empty($_POST["guest_count"]) || $_POST["guest_count"] < 1) {
        $errors["guest_count"] = "Guests must be at least 1";
    } else {
        $guestCount = (int)$_POST["guest_count"];
    }

   
    if (empty($errors)) {
        $stmt = $conn->prepare(
            "INSERT INTO reservations
            (first_name, last_name, email, phone, check_in, check_out, room_type, guests)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssssssi",
            $firstName,
            $lastName,
            $email,
            $phone,
            $checkInDate,
            $checkOutDate,
            $roomType,
            $guestCount
        );

        if ($stmt->execute()) {
            $success = "Reservation created successfully!";
            $firstName = $lastName = $email = $phone = "";
            $checkInDate = $checkOutDate = $roomType = "";
            $guestCount = 2;
        } else {
            $errors["db"] = "Database error: " . $stmt->error;
        }

        $stmt->close();
    }
}
?>

<?php if ($success): ?><p class="success"><?= $success ?></p><?php endif; ?>
<?php if (isset($errors["db"])): ?><p class="error"><?= $errors["db"] ?></p><?php endif; ?>

<form method="post" action="reservation.php" novalidate>

<h2>Guest Information</h2><br>

<div class="form-row">
  <div class="form-group">
    <label>First Name</label>
    <input type="text" name="first_name" value="<?= htmlspecialchars($firstName) ?>">
    <span class="error"><?= $errors["first_name"] ?? "" ?></span>
  </div>

  <div class="form-group">
    <label>Last Name</label>
    <input type="text" name="last_name" value="<?= htmlspecialchars($lastName) ?>">
    <span class="error"><?= $errors["last_name"] ?? "" ?></span>
  </div>
</div>

<div class="form-row">
  <div class="form-group">
    <label>Email</label>
    <input type="email" name="email" value="<?= htmlspecialchars($email) ?>">
    <span class="error"><?= $errors["email"] ?? "" ?></span>
  </div>

  <div class="form-group">
    <label>Phone</label>
    <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>">
    <span class="error"><?= $errors["phone"] ?? "" ?></span>
  </div>
</div>

<div class="form-row">
  <div class="form-group">
    <label>Check-in Date</label>
    <input type="date" name="check_in" value="<?= htmlspecialchars($checkInDate) ?>">
    <span class="error"><?= $errors["check_in"] ?? "" ?></span>
  </div>

  <div class="form-group">
    <label>Check-out Date</label>
    <input type="date" name="check_out" value="<?= htmlspecialchars($checkOutDate) ?>">
    <span class="error"><?= $errors["check_out"] ?? "" ?></span>
  </div>
</div>

<div class="form-row">
  <div class="form-group">
    <label>Room Type</label>
    <select name="room_type">
      <option value="">-- Select Room Type --</option>
      <option value="Deluxe Suite" <?= $roomType=="Deluxe Suite"?"selected":"" ?>>Deluxe Suite</option>
      <option value="Standard Room" <?= $roomType=="Standard Room"?"selected":"" ?>>Standard Room</option>
      <option value="Double Room" <?= $roomType=="Double Room"?"selected":"" ?>>Double Room</option>
<option value="Presidential Suite" <?= $roomType=="Presidential Suite"?"selected":"" ?>>Presidential Suite</option>
    </select>
    <span class="error"><?= $errors["room_type"] ?? "" ?></span>
  </div>

  <div class="form-group">
    <label>Number of Guests</label>
    <input type="number" name="guest_count" min="1" value="<?= $guestCount ?>">
    <span class="error"><?= $errors["guest_count"] ?? "" ?></span>
  </div>
</div>

<div class="btn-row">
  <button type="reset" class="btn-cancel">Cancel</button>
  <button type="submit" class="btn-submit">Create Reservation</button>
</div>

</form>
</div>
</article>
</main>
<?php include 'footer.php'; ?>
</body>
</html>





<script>/*
document.getElementById("reservationForm").addEventListener("submit", function(e){
  e.preventDefault();
  let inValid = false;

  document.querySelectorAll(".error").forEach(el => el.textContent = "");

  const firstName = document.getElementById("firstName").value.trim();
  const lastName = document.getElementById("lastName").value.trim();
  const email = document.getElementById("email").value.trim();
  const phone = document.getElementById("phone").value.trim();
  const checkinDate = document.getElementById("checkinDate").value;
  const checkoutDate = document.getElementById("checkoutDate").value;
  const numGuests = document.getElementById("numGuests").value;
 
  if(firstName === ""){
    document.getElementById("firstNameError").textContent = "First name is required";
    inValid = true;
  } else if(firstName.length < 2){
    document.getElementById("firstNameError").textContent = "First name must have at least 2 characters";
    inValid = true;
  }
   else if(firstName.length > 15){
    document.getElementById("firstNameError").textContent = "First name is too long ";
    inValid = true;
    }
 
  if(lastName === ""){
    document.getElementById("lastNameError").textContent = "Last name is required";
    inValid = true;
  } else if(lastName.length < 2){
    document.getElementById("lastNameError").textContent = "Last name must have at least 2 characters";
    inValid = true;
  }
  else if(lastName.length >15){
    document.getElementById("lastNameError").textContent = "Last name is to long";
    inValid = true;
  }
  
  const emailPattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
  if(email === ""){
    document.getElementById("emailError").textContent = "Email is required";
    inValid = true;
  } else if(!emailPattern.test(email)){
    document.getElementById("emailError").textContent = "Invalid email format";
    inValid = true;
  }

  const phonePattern = /^\+?[0-9]+$/;

  if(phone === ""){
    document.getElementById("phoneError").textContent = "Phone number is required";
    inValid = true;
  } else if(!phonePattern.test(phone)){
    document.getElementById("phoneError").textContent = "Phone number must contain only digits";
    inValid = true;
  } else if(phone.length < 9){
    document.getElementById("phoneError").textContent = "Phone number must be at least 9 digits";
    inValid = true;
  }
 
  if(!checkinDate){
    document.getElementById("checkinDateError").textContent = "Check-in date is required";
    inValid = true;
  }
  if(!checkoutDate){
    document.getElementById("checkoutDateError").textContent = "Check-out date is required";
    inValid = true;
  }

  if(checkinDate && checkoutDate && new Date(checkinDate) > new Date(checkoutDate)){
    document.getElementById("checkoutDateError").textContent = "Check-out date must be after check-in date";
    inValid = true;
  }
  
  if(numGuests === "" || Number(numGuests) < 1){
    document.getElementById("numGuestsError").textContent = "Number of guests must be at least 1";
    inValid = true;
  }

  if(!inValid){
    alert("Reservation created successfully!");
    e.target.reset();
  }
}); */
</script> 

