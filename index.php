<?php include 'db.php'; ?>
<!DOCTYPE html><html><head>
<title>Abstar Design</title>
<link rel="stylesheet" href="style.css">
</head><body>
<header>
<img src="logo.png">
<h1>Abstar Design</h1>
<p>Luxury Fashion & Textile Design</p>
<div class="social">
<a href="https://instagram.com">Instagram</a>
<a href="https://facebook.com">Facebook</a>
<a href="mailto:abstat4992@gmail.com">Gmail</a>
<a href="https://wa.me/923184096106">WhatsApp</a>
</div>
</header>

<section><h2>About Us</h2>
<p>Premium fashion & textile brand delivering luxury designs.</p>
</section>

<section class="gallery"><h2>Our Designs</h2>
<?php
$q=mysqli_query($conn,"SELECT * FROM designs");
while($r=mysqli_fetch_assoc($q)){
echo "<img src='images/".$r['image']."'><p>".$r['description']."</p>";
}
?>
</section>
</body></html>
