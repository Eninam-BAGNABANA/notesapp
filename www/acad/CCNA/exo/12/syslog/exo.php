<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercise: Syslog</h3>

<a href ="/courses/ccna/exo/12/Syslog/topo-syslog.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR><BR>


enable secret: lab<br><br>

R1: 10.0.0.3/24<br>
SW1: 10.0.0.2/24<br>
Server: 10.0.0.1/24<br>

<ol>

<li>Activate NTP and Syslog Services on SERVER	
<li>Configure R1 to send logs to Server<br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#ntp server 10.0.0.1<br>
R1(config)#logging host 10.0.0.1<br>
R1(config)#service timestamps log datetime msec<br>
R1(config)#end<br><br>
</font><br><br>';     }   ?>


<li>Display Logs on Server<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/courses/ccna/exo/12/syslog/logs.jpg">
</font><br><br>';     }   ?>
	

<li>Configure SW1 to send logs to Server<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
SW1(config)#logging host 10.0.0.1<br>
SW1(config)#service timestamps log datetime msec<br>
SW1(config)#end<br>
</font><br><br>';     }   ?>

</ol>

<hr><hr>
<a target="_blank" href ="index.php?exo=12/syslog/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>