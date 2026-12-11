<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise - Ipv6</h3>

Find the shortness Expression of these IPv6 addresses

<ol>
<li>2001:0db8:3c4d:0012:0000:0000:1234:56ab
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
2001:db8:3c4d:12::1234:56ab
	</font><br><br>';     }   ?>
<li>2001:0000:0000:0012:0000:0000:1234:56ab
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
2001::12:0:0:1234:56ab
	</font><br><br>';     }   ?>


</ol>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>




<a target="_blank" href ="index.php?exo=Ipv6-1&mode=on"><button id="sectionbutton2">Correction</button></a><BR>