<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE-SNMP</h3>

<a href ="exo/12/snmp-01/topo-SNMP-01.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button></a> <BR>

enable secret lab<BR><BR>

<ol>

<li>Configure SNMP Server on R1
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#snmp-server community training rw<BR>
%SNMP-5-WARMSTART: SNMP agent on host R1 is undergoing a warm start<BR><BR>
</font><br><br>';     }   ?>


<li>Configure SNMP Server on S1
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
S1(config)#snmp-server community training rw<BR><BR>
</font><br><br>';     }   ?>


<li>Configure SNMP Server on ISP
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
ISP(config)#snmp-server community training rw<BR><BR>
</font><br><br>';     }   ?>



<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Open MIB on PC1<BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>search Router R1 name and observe other options<BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>search Switch S1 name and observe other options<BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Modify Switch S1 name to MIB-S1 from MIB Browser with set Operation, octetstring of type value and click "go"<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Verify name on Switch<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Explore ISP Router settings in MIB Browser<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</ol>



PArt II
Topo2
<ol>
<li>Configure SNMP SERVER on R1
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#snmp-server community CISCO rw
%SNMP-5-WARMSTART: SNMP agent on host R1 is undergoing a warm start
</font><br><br>';     }   ?>

</ol>


<hr><hr>
<a target="_blank" href ="index.php?exo=12/snmp-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>