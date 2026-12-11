<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Certification Exam Dumps</h3>

<?php  $i=0; ?>

<hr><?php  include ("DUMPS/IPV4.php");  ?>
<hr><?php  include ("DUMPS/IPV6.php");  ?>
<hr><?php  include ("DUMPS/DHCP.php");  ?>
<hr><?php  include ("DUMPS/SSH.php");  ?>
<hr><?php  include ("DUMPS/ACL.php");  ?>





<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<a target="_blank" href ="index.php?qcm=QCM&mode=on"><button id="sectionbutton2">Correction</button></a><BR>