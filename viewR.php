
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
  flex: 1;
  background-color: white;
  border-radius: 12px;
  padding: 30px 40px;
  height: 100%;
  position: relative;
  color: #333333;
  overflow-y: auto;
  overflow-x: auto;
}

.header-container{
display:flex;
justify-content: space-between;
align-items:center;
 width:100%;
padding: 10px 0 30px 0;
}
.header-container a{
   text-decoration: none;
 color: black;
}

.btn-row{
 display:flex;
 justify-content:flex-end;
 gap:15px;
 margin-top:10px;
}
.btn-cancel{
 padding:10px 20px;
 border: 1px solid #d4c9af;
 background:white;
   color: #666666;
 border-radius:10px;
 cursor:pointer;
}
.btn-submit{
 padding:10px 25px;
background: #b89446;
color: white;
 border:none;
 border-radius:10px;
 cursor:pointer;
}
.status-confirmed{
  background:#4a8cff;
  color:white;
  padding:4px 12px;
  border-radius:6px;
  font-size:14px;
}
.status-checkedin{
  background:#28c76f;
  color:white;
  padding:4px 12px;
  border-radius:6px;
  font-size:14px;
}
.status-pending{
  background:#ffcc00;
  color:black;
  padding:4px 12px;
  border-radius:6px;
  font-size:14px;
}


</style>
</head>
<body>
<?php include 'header.php'; ?>

<main>
<?php include 'aside.php'; ?>

<article>
  <div class="header-container">
    <div class="left">
      <h1>View Reservations</h1>
      <p>Manage all guest reservations</p>
    </div>
    <div class="right button">
      <div class="btn-row">
        <button class="btn-submit"><a href="reservation.php" style="color:white;text-decoration:none;">New Reservation</a></button>
        <button class="btn-submit"><a href="cancleR.php" style="color:white;text-decoration:none;">Cancel Reservation</a></button>
      </div>
    </div>
  </div>


  <div style="overflow-x:auto;">

    <div style="display:grid;grid-template-columns:150px 200px 150px 300px 150px 100px;font-weight:bold;border-bottom:2px solid #ddd;padding:10px 0;">
      <div>ID</div>
      <div>Guest</div>
      <div>Room</div>
      <div>Stay Period</div>
      <div>Status</div>
      <div>Action</div>
    </div>

   
    <div style="display:grid;grid-template-columns:150px 200px 150px 300px 150px 100px;align-items:center;border-bottom:1px solid #eee;padding:15px 0;">
      <div>RES001</div>
      <div>Abebe Bekele</div>
      <div>101</div>
      <div>2025-11-20 → 2025-11-23</div>
      <div><span class="status-confirmed">Confirmed</span></div>
      <div style="display:flex;gap:10px;"><button style="padding:5px;border:none;background:#ddd;border-radius:6px;">👁</button><button style="padding:5px;border:none;background:#ddd;border-radius:6px;">✏</button></div>
    </div>

    <div style="display:grid;grid-template-columns:150px 200px 150px 300px 150px 100px;align-items:center;border-bottom:1px solid #eee;padding:15px 0;">
      <div>RES002</div>
      <div>Meron Alemu</div>
      <div>205</div>
      <div>2025-11-18 → 2025-11-22</div>
      <div><span class="status-checkedin">Checked-in</span></div>
      <div style="display:flex;gap:10px;"><button style="padding:5px;border:none;background:#ddd;border-radius:6px;">👁</button><button style="padding:5px;border:none;background:#ddd;border-radius:6px;">✏</button></div>
    </div>

    <div style="display:grid;grid-template-columns:150px 200px 150px 300px 150px 100px;align-items:center;padding:15px 0;">
      <div>RES003</div>
      <div>Hana Tesfaye</div>
      <div>312</div>
      <div>2025-11-25 → 2025-11-28</div>
      <div><span class="status-pending">Pending</span></div>
      <div style="display:flex;gap:10px;"><button style="padding:5px;border:none;background:#ddd;border-radius:6px;">👁</button><button style="padding:5px;border:none;background:#ddd;border-radius:6px;">✏</button></div>
    </div>
  </div>

</article>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
