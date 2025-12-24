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
  background:white;
  border-radius:12px;
  padding:30px 40px;
  height:100%;
  display:flex;
  justify-content:center;
  align-items:center;
  text-align:center;
  overflow-y:auto;
  background-image:url('images/bcimg.jpg');
  background-position:center;
  background-repeat:no-repeat;
  background-size:cover;
}
article .content-box{
  padding:50px 60px;
  border-radius:15px;
  max-width:700px;
}
article h1{
  font-family:"Playfair Display","Times New Roman",serif;
  font-size:48px;
  margin-bottom:20px;
  color:#8b6b3d;
}
article p{
  font-family:"Segoe UI","Roboto",sans-serif;
  font-size:18px;
  line-height:1.8;
  color:#120f0f;
  margin-bottom:25px;
  max-width:600px;
  margin:auto;
}
</style>
</head>
<body>

<?php include 'header.php'; ?>

<main>
<?php include 'aside.php'; ?>

<article>
  <div class="content-box">
    <h1>Welcome to Our Hotel</h1>
    <p>
      Experience excellent hospitality with comfortable rooms.
      Enjoy fast reservation service and friendly customer support.
      Your comfort is our priority — relax and let us take care of everything.
    </p>
  </div>
</article>
</main>

<?php include 'footer.php'; ?>

</body>
</html>
