<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>my hotel Home</title>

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

.contact-section {
    margin-top: 25px;
}

.contact-section h2 {
    font-size: 24px;
    margin-bottom: 5px;
}

.contact-subtext {
    color: #555;
    margin-bottom: 20px;
}


.contact-boxes {
    display: flex;
    gap: 20px;
    margin-bottom: 25px;
}

.contact-box {
    flex: 1;
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.08);
}

.contact-box h3 {
    margin-bottom: 8px;
}

.contact-box p {
    color: #555;
    line-height: 1.6;
}


.icon-circle {
    width: 45px;
    height: 45px;
    background: #f7e7c7;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    font-size: 22px;
    margin-bottom: 10px;
}


.hours-box {
    background: #fff;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0px 2px 8px rgba(0,0,0,0.08);
}

.hours-box h3 {
    margin-bottom: 20px;
}

.opening-row {
    display: flex;
    justify-content: space-between;
    border-bottom: 1px solid transparent;
    padding: 8px 0;
    font-size: 15px;
}



</style>
</head>

<body>

<?php include 'header.php'; ?>

<main>
<?php include 'aside.php'; ?>



<article>

<section class="contact-section">
    <h2>Contact Us</h2>
    <p class="contact-subtext">Get in touch with our team for any inquiries</p>

    <div class="contact-boxes">
        
        <div class="contact-box">
            <div class="icon-circle">
                📞
            </div>
            <h3>Phone</h3>
            <p>+1 (555) 123-4567<br>Available 24/7</p>
        </div>

        <div class="contact-box">
            <div class="icon-circle">
                ✉️
            </div>
            <h3>Email</h3>
            <p>info@ruyahotel.com<br>Response within 24h</p>
        </div>

        <div class="contact-box">
            <div class="icon-circle">
                📍
            </div>
            <h3>Location</h3>
            <p>123 Luxury Avenue<br>Downtown District</p>
        </div>

    </div>

    <div class="hours-box">
        <h3>Opening Hours</h3>
        

        <div class="opening-row">
            <span>Front Desk</span>
            <span>24 Hours</span>
        </div>

        <div class="opening-row">
            <span>Restaurant</span>
            <span>6:00 AM - 11:00 PM</span>
        </div>

        <div class="opening-row">
            <span>Bar</span>
            <span>5:00 PM - 1:00 AM</span>
        </div>

        <div class="opening-row">
            <span>Spa</span>
            <span>9:00 AM - 9:00 PM</span>
        </div>
    </div>
</section>

</article>

</main>
<?php include 'footer.php'; ?>

</body>
</html>
