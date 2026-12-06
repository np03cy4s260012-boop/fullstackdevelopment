<?php
$photos=[
[

    "image"=>"image/image1.png",
    "caption"=>"picture of css",
    "photographer"=>"Sushant Kc"
],
[
	"image"=>"image/image2.png",
    "caption"=>"picture of css",
    "photographer"=>"Ram Shredstha"
],
[
	"image"=>"image/image3.png",
    "caption"=>"picture of css",
    "photographer"=>"Sita Karki"

],
[
	"image"=>"image/image4.png",
    "caption"=>"picture of css",
    "photographer"=>"Shreya Adikari"
],
[
	"image"=>"image/image5.png",
    "caption"=>"picture of css",
    "photographer"=>"Gita Shrestha"
],
]
?>
<!DOCTYPE html>
<html>
<head>
<title>Extra Class content</title>
</head>
<body>


<h1>My Gallery</h1>
<div class="gallery">
	<?php foreach ($photos as $photo):?>
	<figure>
		<img src="<?=$photo["image"]?>" alt="<?=$photo["caption"] ?>">
		<figcaption>
			<strong><?=$photo["caption"]?></strong>
			<h6>Photo by:<?=$photo["photographer"]?></h6>


			
		</figcaption>
	</figure>
	<? php endforeach:?>
	
</div>


</body>
</html>