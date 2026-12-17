<?php
$pageTitle = "Simulation of Quick Return and Crankshaft Motion";
$pageDescription = "An interactive 2D kinematic simulation developed in Adobe Flash that demonstrates the conversion of rotary motion into reciprocating linear motion using a Crank and Slotted Lever Quick Return Mechanism.";
$keywords = "Reciprocating Quick Return and Crankshaft Motion Simulation, Flash, 2D Kinematic Simulation";
$ogImage = "assets/mechanical-simulation.png";
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
  	<title>Reciprocating Quick Return and Crankshaft Motion Simulation</title>
	<link rel="author" href="https://repulsivecoder.pro" />
	<meta name="author" content="RepulsiveCoder" />
	<link rel="author" href="https://abdullahibnealam.com" />
	<meta name="author" content="Abdullah Ibne Alam" />
	<meta name="keywords" content="<?php echo $keywords; ?>" />
	<meta name="description" content="<?php echo $pageDescription; ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" type="image/png" href="assets/favicon.png">
	<link rel="stylesheet" href="assets/style.css" type="text/css" />
    <meta property="og:title" content="<?php echo $pageTitle; ?>"/>
    <meta property="og:description" content="<?php echo $pageDescription; ?>"/>
    <meta property="og:image" content="<?php echo $ogImage; ?>"/>
    <meta property="og:type" content="website"/>
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="<?php echo $pageTitle; ?>"/>
    <meta name="twitter:description" content="<?php echo $pageDescription; ?>"/>
    <meta name="twitter:image" content="<?php echo $ogImage; ?>"/>
	<link rel="shortcut icon" type="image/png" href="assets/favicon.png">
	<link rel="stylesheet" href="assets/style.css" type="text/css" />
</head>
<body>
	<div id="parentContainer">
		<div class="page-title">
			<div class="title"><a href=""><img src="assets/games-logo.png" /></a></div>
			<div class="clear"></div>
		</div>
		<div id="mainContainer" class="main-container center">
			<div class="window center" style="max-width: 1024px; margin-left: auto; margin-right: auto;">
				<h3>Simulation of Quick Return and Crankshaft Motion</h3>
				<div style="max-width: 800px; aspect-ratio: 8/5; margin-left: auto; margin-right: auto;">
					<object>
						<embed src="assets/mechanical-motion-simulation.swf" style="width: 100%; height: 100%;" autoplay="on" />
					</object>
					<div class="window" style="margin-bottom: 0">Thanks to <a href="https://ruffle.rs/">https://ruffle.rs/</a> for Bringing Back Flash Player Emulator</div>
				</div>
			</div>
		</div>
		<div class="clear"></div>
		<div class="footer-container">
			<span class="copyright" onclick="$('.showMessage').slideDown().fadeTo(2000, 1).delay(5000).fadeTo(5000, 0.2).delay(100).slideUp(2000);">Copyright &copy; 2004</span>
			<span class="credit">Developed by <a href="https://www.repulsivecoder.pro" target="_blank">RepulsiveCoder</a></span>
		</div>
	</div>
	<script>
		window.RufflePlayer = window.RufflePlayer || {};
		window.RufflePlayer.config = {
			"autoplay": "on",
			"unmuteOverlay": "hidden",
		};
	</script>
	<script src="https://unpkg.com/@ruffle-rs/ruffle"></script>
</body>
</html>