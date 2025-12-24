
<style>
aside{
  width:250px;
  background:#f8f5e9;
  color:#333;
  padding:20px 10px;
  height:100%;
  overflow-y:auto;
  border-right:1px solid #e8e2d0;
}

.menu-item{
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:12px 15px;
  color:#333;
  cursor:pointer;
  border-radius:8px;
  font-size:15px;
  font-weight:500;
  margin-bottom:5px;
}
.menu-item::after{
  content:"▶";
  font-size:12px;
  color:#8b6b3d;
  transition:0.3s;
}
.cb:checked + .menu-item::after{
  content:"▼";
  color:#b89446;
}
.menu-item:hover{
  background:rgba(184,148,70,0.15);
}

.cb{
  display:none;
}

.submenu{
  display:none;
  padding-left:15px;
}
.cb:checked + .menu-item + .submenu{
  display:block;
  background:rgba(184,148,70,0.1);
}

.submenu a{
  display:block;
  padding:10px 15px;
  color:#555;
  text-decoration:none;
  border-radius:6px;
  font-size:14px;
  margin-bottom:3px;
}
.submenu a:hover{
  background:rgba(184,148,70,0.2);
  color:#8b6b3d;
  padding-left:18px;
}

.single-item{
  display:block;
  padding:12px 15px;
  color:#333;
  text-decoration:none;
  border-radius:8px;
  font-size:15px;
  margin-bottom:5px;
}
.single-item:hover{
  background:rgba(184,148,70,0.15);
  color:#8b6b3d;
}

.active-link{
  background:goldenrod;
  color:black;
}
</style>

<aside>
  <div class="menu-group">
    <input type="checkbox" id="home-cb" class="cb">
    <label for="home-cb" class="menu-item"> Home</label>
    <div class="submenu">
      <a href="index.php" class="active-link">Dashboard</a>
    </div>
  </div>

  <a href="reservation.php" class="single-item">Reservation</a>

  <div class="menu-group">
    <input type="checkbox" id="rooms-cb" class="cb">
    <label for="rooms-cb" class="menu-item"> Categories</label>
    <div class="submenu">
      <a href="roomlist.php">Room List </a>
      <a href="roomtype.php">Room Types </a>
    </div>
  </div>

  <div class="menu-group">
    <input type="checkbox" id="dept-cb" class="cb">
    <label for="dept-cb" class="menu-item"> Departments</label>
    <div class="submenu">
      <a href="frontD.php">Front Desk </a>
      <a href="houseK.php">Housekeeping </a>
      <a href="security.php">Security </a>
      <a href="maintenance.php">Maintenance </a>
    </div>
  </div>

  <a href="foodS.php" class="single-item"> Food</a>
  <a href="beverageS.php" class="single-item">Beverage</a>

  <div class="menu-group">
    <input type="checkbox" id="pay-cb" class="cb">
    <label for="pay-cb" class="menu-item"> Payment</label>
    <div class="submenu">
      <a href="newPay.php">New Payment </a>
      <a href="paymentH.php">Payment History </a>
    </div>
  </div>

  <a href="report.php" class="single-item"> Reports</a>
  <a href="help.php" class="single-item"> Help</a>
</aside>
