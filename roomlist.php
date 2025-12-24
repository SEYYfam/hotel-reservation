<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>my hotel Home</title>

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

.room-container {
  display: flex;
  gap: 20px;
  margin-top: 25px;
  flex-wrap: wrap;
}

.room-card {
  background: white;
  padding: 20px;
  border-radius: 12px;
  border: 1px solid #e5e5e5;
  flex: 1;
  min-width: 300px;
}

.room-top {
  display: flex;
  justify-content: space-between;
}

.status {
  color: white;
  padding: 5px 12px;
  font-size: 0.8rem;
  border-radius: 20px;
}

.available {
  background: #27ae60;
}

.occupied {
  background: #e74c3c;
}

.room-info {
  margin: 15px 0;
}

.features span {
  background: #f3f3f3;
  padding: 4px 10px;
  border-radius: 6px;
  margin-right: 5px;
}

.room-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 15px;
}

.price {
  color: #b58a2d;
  font-size: 1.3rem;
}

.view-btn {
  padding: 8px 18px;
  border-radius: 8px;
  border: 1px solid #ccc;
  background: white;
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
      <h1>Room List</h1>
      <p>Complete list of all hotel rooms</p>
    </div>
    <button class="add-btn">Add New Room</button>
  </div>

  <div class="room-container">

    <div class="room-card">
      <div class="room-top">
        <div>
          <h2>Room 101</h2>
          <p>Deluxe Suite</p>
        </div>
        <span class="status available">available</span>
      </div>

      <div class="room-info">
        👥 2 guests &nbsp;&nbsp; 🛏 King bed
      </div>

      <div class="features">
        <span>WiFi</span>
        <span>TV</span>
        <span>Mini Bar</span>
      </div>

      <hr>

      <div class="room-footer">
        <strong class="price">2500</strong>
        <button class="view-btn">View Details</button>
      </div>
    </div>

    <div class="room-card">
      <div class="room-top">
        <div>
          <h2>Room 205</h2>
          <p>Standard Room</p>
        </div>
        <span class="status occupied">occupied</span>
      </div>

      <div class="room-info">
        👥 2 guests &nbsp;&nbsp; 🛏 King bed
      </div>

      <div class="features">
        <span>WiFi</span>
        <span>TV</span>
      </div>

      <hr>

      <div class="room-footer">
        <strong class="price">1500</strong>
        <button class="view-btn">View Details</button>
      </div>
    </div>

    <div class="room-card">
      <div class="room-top">
        <div>
          <h2>Room 312</h2>
          <p>Presidential Suite</p>
        </div>
        <span class="status available">available</span>
      </div>

      <div class="room-info">
        👥 4 guests &nbsp;&nbsp; 🛏 King bed
      </div>

      <div class="features">
        <span>WiFi</span>
        <span>TV</span>
        <span>Mini Bar</span>
        <span>Jacuzzi</span>
      </div>

      <hr>

      <div class="room-footer">
        <strong class="price">5000</strong>
        <button class="view-btn">View Details</button>
      </div>
    </div>

  </div>

</article>

</main>

<?php include 'footer.php'; ?>

</body>
</html>
