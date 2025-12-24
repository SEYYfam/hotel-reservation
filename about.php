<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About</title>

<style>
  body, main, article {
  margin:0;
  padding:0;
  font-family: Arial;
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
 background:#f9f4e9;
 padding:20px;
 border-radius:12px;
 height:100%;
 overflow-y:auto;
}
.about-header {
    width: 100%;
    height: 230px;
    background-image: url('images/hotel.png'); 
    background-size:cover;
    background-position: center;
    border-radius: 12px;
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 25px;
}

.about-header h1 {
    color: #fff;
    font-size: 32px;
    font-weight: bold;
    text-shadow: 1px 1px 4px #000;
}
.about-container {
    background: #fff;
    padding: 25px 30px;
    border-radius: 12px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.1);
    margin-bottom: 25px;
}

.about-container h2 {
    font-size: 22px;
    margin-bottom: 15px;
}

.about-container p {
    line-height: 1.7;
    margin-bottom: 15px;
    color: #444;
}

.about-stats {
    margin-top: 25px;
    display: flex;
    justify-content: space-between;
    gap: 20px;
}

.stat-box {
    flex: 1;
    text-align: center;
    background: #bf9f3fff;
    padding: 25px 10px;
    border-radius: 12px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.08);
}

.stat-box h3 {
    font-size: 28px;
    margin-bottom: 8px;
    font-weight: bold;
}

.stat-box p {
    color: #555;
    font-size: 15px;
}
</style>
</head>

<body>
<?php include 'header.php'; ?>

<main>
<?php include 'aside.php'; ?>

<article>

<section class="about-header">
    <h1>About My Hotel</h1>
</section>

<section class="about-container">
    <h2>Our Story</h2>

    <p>
        Welcome to My Hotel, where luxury meets comfort in the heart of the city.
        Since our establishment, we have been dedicated to providing exceptional
        hospitality and creating memorable experiences for every guest.
    </p>

    <p>
        Our hotel features 150 elegantly designed rooms, world-class amenities,
        and a professional staff committed to excellence. We take pride in offering
        personalized service that caters to the unique needs of each guest.
    </p>

    <p>
        At My Hotel, we believe that every stay should be extraordinary.
        From our luxurious accommodations to our fine dining options, every detail
        is carefully crafted to ensure your complete satisfaction.
    </p>

    <div class="about-stats">
        <div class="stat-box">
            <h3>150+</h3>
            <p>Luxury Rooms</p>
        </div>

        <div class="stat-box">
            <h3>45</h3>
            <p>Professional Staff</p>
        </div>

        <div class="stat-box">
            <h3>4.7/5</h3>
            <p>Guest Rating</p>
        </div>
    </div>
</section>

</article>

</main>

<?php include 'footer.php'; ?>

</body>
</html>