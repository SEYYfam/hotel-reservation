<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About</title>

<style>
body, main, article {
  margin: 0;
  padding: 0;
  font-family: Arial;
}

body {
  background: #f2f2f2;
}

main {
  display: flex;
  gap: 10px;
  padding-top: 10px;
  height: calc(100vh - 120px);
}

article {
  flex: 1;
  background: #f9f4e9;
  padding: 20px;
  border-radius: 12px;
  height: 100%;
  overflow-y: auto;
}

.page-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.add-btn {
  background: #c9a54b;
  padding: 10px 20px;
  border: none;
  border-radius: 8px;
  color: white;
  font-weight: 600;
  cursor: pointer;
}

.card-container {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  margin-top: 25px;
}

.room-type {
  background: white;
  border: 1px solid #e5e5e5;
  border-radius: 12px;
  padding: 20px;
  flex: 1;
  min-width: 420px;
}

.room-type img {
  width: 100%;
  height: 200px;
  object-fit: cover;
  border-radius: 10px;
}

.type-header {
  display: flex;
  justify-content: space-between;
  margin-top: 15px;
}

.count {
  color: #b58a2d;
  font-size: 1.3rem;
}

.features-title {
  margin-top: 10px;
  font-weight: 600;
}

.features span {
  background: #f3f3f3;
  padding: 5px 10px;
  border-radius: 6px;
  margin-right: 5px;
}

.price-label {
  margin-top: 15px;
}

.price {
  color: #b58a2d;
  font-size: 1.5rem;
}

.action {
  text-align: right;
  margin-top: 15px;
}

.edit-btn {
  padding: 8px 20px;
  border: 1px solid #ccc;
  background: white;
  border-radius: 8px;
  cursor: pointer;
}
</style>
</head>

<body>

<?php include 'header.php'; ?>

<main>

<?php include 'aside.php'; ?>

<article>

  <div class="page-header">
    <div>
      <h1>Room Types</h1>
      <p>Manage different room categories and pricing</p>
    </div>
    <button class="add-btn">Add Room Type</button>
  </div>

  <div class="card-container">

    <div class="room-type">
      <img src="images/standard.jpg" alt="Standard Room">
      <div class="type-header">
        <div>
          <h2>Standard Room</h2>
          <p>Comfortable rooms with essential amenities</p>
        </div>
        <strong class="count">50</strong>
      </div>

      <p class="features-title">Features</p>
      <div class="features">
        <span>Queen bed</span>
        <span>WiFi</span>
        <span>TV</span>
        <span>Coffee maker</span>
      </div>

      <p class="price-label">Base Price</p>
      <strong class="price">1500 birr</strong>/night

      <div class="action">
        <button class="edit-btn">Edit Type</button>
      </div>
    </div>

    <div class="room-type">
      <img src="images/delux.png" alt="Deluxe Suite">
      <div class="type-header">
        <div>
          <h2>Deluxe Suite</h2>
          <p>Spacious rooms with premium amenities</p>
        </div>
        <strong class="count">40</strong>
      </div>

      <p class="features-title">Features</p>
      <div class="features">
        <span>King bed</span>
        <span>WiFi</span>
        <span>Smart TV</span>
        <span>Mini bar</span>
        <span>City view</span>
      </div>

      <p class="price-label">Base Price</p>
      <strong class="price">2500birr</strong>/night

      <div class="action">
        <button class="edit-btn">Edit Type</button>
      </div>
    </div>

    <div class="room-type">
      <img src="images/double.png" alt="Double Room">
      <div class="type-header">
        <div>
          <h2>Double Room</h2>
          <p>Perfect for friends or family with 2 comfortable beds</p>
        </div>
        <strong class="count">30</strong>
      </div>

      <p class="features-title">Features</p>
      <div class="features">
        <span>2 Beds</span>
        <span>WiFi</span>
        <span>TV</span>
        <span>Wardrobe</span>
      </div>

      <p class="price-label">Base Price</p>
      <strong class="price">1800 birr</strong>/night

      <div class="action">
        <button class="edit-btn">Edit Type</button>
      </div>
    </div>

    <div class="room-type">
      <img src="images/presidential.png" alt="Presidential Suite">
      <div class="type-header">
        <div>
          <h2>Presidential Suite</h2>
          <p>Luxurious suites with exclusive services</p>
        </div>
        <strong class="count">10</strong>
      </div>

      <p class="features-title">Features</p>
      <div class="features">
        <span>King bed</span>
        <span>WiFi</span>
        <span>Smart TV</span>
        <span>Mini bar</span>
        <span>Jacuzzi</span>
        <span>Butler service</span>
      </div>

      <p class="price-label">Base Price</p>
      <strong class="price">5000 birr</strong>/night

      <div class="action">
        <button class="edit-btn">Edit Type</button>
      </div>
    </div>

  </div>

</article>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
