<style>
*{
  margin:0;
  padding:0;
  box-sizing:border-box;
  font-family:Arial;
}
header{
 background:#b89446;
 padding:12px 25px;
 display:flex;
 align-items: center;
 justify-content:space-between;
 height:80px;
 overflow:visible;
}
.header-left{
  display:flex;
  align-items:center;
  gap:25px;
}
.header-left img{
  width:140px;
  height:80px;
}
.header-left h1{
  font-weight:700;
  font-size:36px;
  color:#ffffff;
  text-shadow:1px 1px 3px rgba(0,0,0,0.2);
  letter-spacing:1px;
  font-family:"Playfair Display","Times New Roman",serif;
}


.avatar{
  width:45px;
  height:45px;
  border-radius:50%;
  background:#2c2416;
  object-fit:cover;
  border:2px solid white;
}
.user-menu{
  position:relative;
  display:flex;
  align-items:center;
  gap:10px;
  padding-bottom:20px;
}
.user-info{
  display:flex;
  align-items:center;
  gap:10px;
  cursor:pointer;
  padding:8px 12px;
  border-radius:25px;
  transition:0.3s;
}
.user-name{
  font-family:"Playfair Display","Times New Roman",serif;
  font-size:18px;
  color:white;
}
.user-arrow{
  font-size:16px;
  transition:0.3s;
  color:white;
}
.user-menu:hover .user-arrow{
  transform:rotate(90deg);
}


.user-dropdown{
  display:none;
  position:absolute;
  top:60px;
  right:0;
  background:white;
  width:230px;
  padding:10px 0;
  border-radius:12px;
  border:1px solid #e8e2d0;
  z-index:9999;
}
.user-menu:hover .user-dropdown{
  display:block;
}
.user-dropdown a{
  display:block;
  padding:12px 20px;
  text-decoration:none;
  color:#333;
  border-radius:8px;
  font-size:15px;
}
.user-dropdown a:hover{
  background:#f8f5e9;
  color:#8b6b3d;
}
</style>

<header>
  <div class="header-left">
    <a href="index.php"><img src="images/hotel.png" alt=""></a>
    <h1>MY HOTEL</h1>
  </div>

  <div class="user-menu">
    <div class="user-info">
      <img src="images/avatar.jpg" class="avatar">
      <span class="user-name">MY HOTEL</span>
      <span class="user-arrow">▶</span>
    </div>

    <div class="user-dropdown">
      <a href="about.php">About ℹ️</a>
      <a href="contact.php">Contact 📞</a>
      <a href="feedback.php">Feedback 💬</a>
      <a href="login.php">Login 🔐</a>
      <a href="help.php">Help ❓</a>
    </div>
  </div>
</header>
