<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Hotel Feedback</title>

<style>

*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial;
}

body{
  background:#f2f2f2;
}

main{
  display:flex;
  gap:10px;
  padding:10px 0 0 0;
  height:calc(100vh - 120px);
}
article{
  flex:1;
  background:white;
  border-radius:12px;
  padding:30px 40px;
  overflow-y:auto;
}
.feedback-box {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.08);
}

.feedback-box h2 {
    margin-bottom: 15px;
}

.feedback-box label {
    display: block;
    margin: 12px 0 6px;
    font-weight: bold;
}

.fb-input, .fb-textarea {
    width: 100%;
    padding: 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    outline: none;
    margin-bottom: 10px;
}

.fb-input:focus, .fb-textarea:focus {
    border-color: #c59a3a;
}

button.fb-btn {
    width: 100%;
    padding: 14px;
    background: #c59a3a;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
}

button.fb-btn:hover {
    background: #a8812d;
}

.error {
    color: red;
    font-size: 14px;
}

.success {
    color: green;
    font-size: 16px;
    margin-top: 15px;
}

.star-rating {
    display: flex;
    flex-direction: row-reverse;
    font-size: 28px;
    justify-content: flex-start;
    margin-bottom: 10px;
}

.star-rating input {
    display: none;
}

.star-rating label {
    color: #ccc;
    cursor: pointer;
    padding: 0 5px;
}

.star-rating input:checked ~ label,
.star-rating label:hover,
.star-rating label:hover ~ label {
    color: #f5b301;
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<main>

<?php include 'aside.php'; ?>
<article>
<div class="feedback-box">
<h2>Share Your Experience</h2>

<?php
$name = $email = $rating = $feedback = "";
$errors = [];
$success = "";

function clean($data) {
    return htmlspecialchars(trim($data));
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    if (empty($_POST["name"])) {
        $errors["name"] = "Name is required";
    } else {
        $name = clean($_POST["name"]);
        if (!preg_match("/^[a-zA-Z ]+$/", $name)) {
            $errors["name"] = "Only letters allowed";
        }
    }

    if (empty($_POST["email"])) {
        $errors["email"] = "Email is required";
    } else {
        $email = clean($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors["email"] = "Invalid email format";
        }
    }

    
    if (empty($_POST["rating"])) {
        $errors["rating"] = "Rating is required";
    } else {
        $rating = $_POST["rating"];
    }

    if (empty($_POST["feedback"])) {
        $errors["feedback"] = "Feedback is required";
    } else {
        $feedback = clean($_POST["feedback"]);
    }

    if (empty($errors)) {
        $success = "Thank you for your feedback!";
    }
}
?>

<form method="post" action="">
    <label>Name</label>
    <input type="text" name="name" class="fb-input" value="<?php echo $name; ?>">
    <span class="error"><?php echo $errors["name"] ?? ""; ?></span>

    <label>Email</label>
    <input type="email" name="email" class="fb-input" value="<?php echo $email; ?>">
    <span class="error"><?php echo $errors["email"] ?? ""; ?></span>

    <label>Rating</label>
    <div class="star-rating">
        <input type="radio" id="star5" name="rating" value="5" <?php if($rating=="5") echo "checked"; ?>><label for="star5">★</label>
        <input type="radio" id="star4" name="rating" value="4" <?php if($rating=="4") echo "checked"; ?>><label for="star4">★</label>
        <input type="radio" id="star3" name="rating" value="3" <?php if($rating=="3") echo "checked"; ?>><label for="star3">★</label>
        <input type="radio" id="star2" name="rating" value="2" <?php if($rating=="2") echo "checked"; ?>><label for="star2">★</label>
        <input type="radio" id="star1" name="rating" value="1" <?php if($rating=="1") echo "checked"; ?>><label for="star1">★</label>
    </div>
    <span class="error"><?php echo $errors["rating"] ?? ""; ?></span>

    <label>Feedback</label>
    <textarea name="feedback" class="fb-textarea"><?php echo $feedback; ?></textarea>
    <span class="error"><?php echo $errors["feedback"] ?? ""; ?></span>

    <button type="submit" class="fb-btn">Submit Feedback</button>

    <?php if($success) echo "<p class='success'>$success</p>"; ?>
</form>

</div>
</article>
</main>
<?php include 'footer.php'; ?>
</body>
</html>
