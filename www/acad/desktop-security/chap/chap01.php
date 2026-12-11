<h1>Chapter 01 : Host Based Security</h1> 

<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Hosts
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Network
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Security Behaviors
</ul>
</font>



<h2 id="1"></h2><hr><h2>hosts</h2>
<hr><?php include("docs/hosts.php"); ?>

<h2 id="2"></h2><hr><h2>Network</h2>
<hr><?php 
include($dbnet."DEVICES/devices.php");
include($dbnet."addressing/IPv4/ipv4.php"); 
include($dbnet."commands.php"); 
?>
<h4>Networking</h4>
<hr><?php include($dbnet."protocols/protocols.php"); ?>
<hr><?php include($dbnet."protocols/Protocols-Ports-Table.php"); ?>
<h4>Topologie modele d'un réseau sécurisé</h4>


<h2 id="3"></h2><hr><h2>Security Behaviors</h2>
<hr><?php include($dbsec."BEHAVIOR/behavior.php"); ?>
<hr><?php include($dbsec."BEHAVIOR/passwords.php"); ?>
<hr><?php include($dbsec."BEHAVIOR/Mail.php"); ?>
<hr><?php include($dbsec."BEHAVIOR/Web.php"); ?>
<hr><?php include($dbsec."BEHAVIOR/Sharing.php"); ?>
<hr><?php include($dbsec."BEHAVIOR/Malwares.php"); ?>
<hr><?php include($dbsec."BEHAVIOR/Remote.php"); ?>
<hr><?php include($dbsec."BEHAVIOR/Services.php"); ?>
<hr><?php include($dbsec."Cybersecurity.php"); ?>












