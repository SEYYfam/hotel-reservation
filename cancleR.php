<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Ruya Hotel - Cancel Reservation</title>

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
  flex: 1;
  background-color: white;
  border-radius: 12px;
  padding: 30px 40px;
  overflow-y: auto;
}



.header-container{
  display:flex;
  justify-content: space-between;
  align-items:center;
  width:100%;
  padding: 10px 0 30px 0;
}

.left{
  text-align:left;
}

.btn-submitt{
  padding:10px 25px;
  background: #b89446;
  color: white;
  border:none;
  border-radius:10px;
  cursor:pointer;
}


.warning-box{
  background:#fdecec;
  border-left:5px solid #e74c3c;
  padding:15px 20px;
  border-radius:8px;
  margin-top:20px;
}

.warning-box strong{
  color:#c0392b;
  font-size: 16px;
}

.warning-box p{
  margin-top: 8px;
  font-size: 14px;
  color: #721c24;
}

.form-box{
  background: #f8f5e9;
  padding: 30px;
  border-radius: 16px;
  border: 1px solid #e8e2d0;
  margin-top: 20px;
}

.form-group{
  display:flex;
  flex-direction:column;
  margin-bottom:20px;
}

.form-group label{
  font-size: 15px;
  margin-bottom: 8px;
  color: #5a451f;
  font-weight: 500;
}

.form-group input,
.form-group textarea{
  padding: 12px 15px;
  border: 1px solid #d4c9af;
  border-radius: 10px;
  font-size: 15px;
}

.form-group textarea{
  resize:vertical;
  height:120px;
}

.refund-box{
  background: #f7f5f0;
  padding: 18px 22px;
  border-radius: 10px;
  margin: 25px 0;
  border: 1px solid #e0dcd3;
}

.refund-box p{
  margin-top: 8px;
  font-size: 14px;
  color: #666666;
}

.error{
  color: #d32f2f;
  font-size: 13px;
  margin-top: 6px;
}

.btn-row{
  display:flex;
  justify-content:flex-end;
  gap:15px;
}

.btn-cancel{
  padding:10px 18px;
  background:white;
  border:1px solid #999;
  border-radius:10px;
  cursor:pointer;
}

.btn-submit{
  padding:10px 25px;
  background:#e74c3c;
  color:white;
  border:none;
  border-radius:10px;
  cursor:pointer;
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
        <h1>Cancel Reservation</h1>
        <p>Cancel an existing reservation by entering the required information.</p>
      </div>
      <div class="btn-row">
        <button class="btn-submitt">
          <a href="reservation.php" style="color:white;text-decoration:none;">New Reservation</a>
        </button>
        <button class="btn-submitt">
          <a href="viewR.php" style="color:white;text-decoration:none;">View Reservation</a>
        </button>
      </div>
    </div>

    <div class="warning-box">
      <strong>⚠️ Cancellation Policy</strong>
      <p>Please review the cancellation policy before proceeding. Refunds may vary based on timing.</p>
    </div>

    <div class="form-box">
      <form id="cancelForm" novalidate>

        <div class="form-group">
          <label>Reservation ID</label>
          <input type="text" id="resId" placeholder="RES-12345">
          <div class="error" id="resIdError"></div>
        </div>

        <div class="form-group">
          <label>Guest Name</label>
          <input type="text" id="guestName" placeholder="solomon bekele">
          <div class="error" id="guestNameError"></div>
        </div>

        <div class="form-group">
          <label>Reason for Cancellation</label>
          <textarea id="reason" placeholder="Describe the reason..."></textarea>
          <div class="error" id="reasonError"></div>
        </div>

        <div class="refund-box">
          <strong>Refund Information</strong>
          <p>Based on our cancellation policy, the guest will receive a full refund if cancelled 48 hours before check-in.</p>
        </div>

        <div class="btn-row">
          <button type="button" class="btn-cancel">Back</button>
          <button type="submit" class="btn-submit">Cancel Reservation</button>
        </div>

      </form>
    </div>

  </article>
</main>


<?php include 'footer.php'; ?>

<script>
document.getElementById("cancelForm").addEventListener("submit", function(e){
  e.preventDefault();
  let invalid = false;
  document.querySelectorAll(".error").forEach(el => el.textContent = "");

  const resId = document.getElementById("resId").value.trim();
  const guestName = document.getElementById("guestName").value.trim();
  const reason = document.getElementById("reason").value.trim();

  if(resId === ""){
    document.getElementById("resIdError").textContent = "Reservation ID is required";
    invalid = true;
  } else if(resId.length < 3){
    document.getElementById("resIdError").textContent = "Reservation ID must be at least 3 characters";
    invalid = true;
  }

  if(guestName === ""){
    document.getElementById("guestNameError").textContent = "Guest name is required";
    invalid = true;
  } else if(guestName.length < 2){
    document.getElementById("guestNameError").textContent = "Name must be at least 2 characters";
    invalid = true;
  }

  if(reason === ""){
    document.getElementById("reasonError").textContent = "Reason is required";
    invalid = true;
  } else if(reason.length < 10){
    document.getElementById("reasonError").textContent = "Reason must be at least 10 characters";
    invalid = true;
  }

  if(!invalid){
    alert("Reservation has been successfully canceled.");
    e.target.reset();
  }
});
</script>

</body>
</html>
