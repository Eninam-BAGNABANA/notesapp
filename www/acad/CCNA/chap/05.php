<h1>Chapter 05: IP Routing</h1>

<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Routing mechanism 
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Static Routing
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Dynamic Routing
<li><a href="#7"><img src="/view/pics/eye.jpg"></a>RIP Routing 
<li><a href="#8"><img src="/view/pics/eye.jpg"></a>OSPF Routing
<li><a href="#9"><img src="/view/pics/eye.jpg"></a>EIGRP Routing 
</ul>
</font>


<h2 id="1"></h2><hr><h2>Routing mechanism </h2>
<?php  include ($dbnet."routing/mechanism.php");  ?>

<h2 id="2"></h2><hr><h2>Static Routing</h2>
<?PHP include ($dbcisco."routing/Static/static.php") ?>

<h2 id="3"></h2><hr><h2>Dynamic Routing</h2>
<hr><?php  include ($dbnet."routing/dynamic-routing.php");  ?>
<hr><?php  include ($dbnet."routing/routing-protocols-families.php");  ?>
<hr><?php  include ($dbnet."routing/igp-family.php");  ?>
<hr><?php  include ($dbnet."routing/metrics.php");  ?>
<hr><?php  include ($dbcisco."routing/EIGRP/eigrp-metrics.php");  ?>

<h2 id="7"></h2><hr><h2>RIP Routing </h2>
<hr><?PHP include ($dbcisco."routing/RIP/rip.php") ?>


<h2 id="8"></h2><hr><h2>OSPF Routing</h2>
<hr><?PHP include ($dbcisco."routing/OSPF/ospf.php") ?>

<h2 id="9"></h2><hr><h2>EIGRP Routing </h2>
<hr><?PHP include ($dbcisco."routing/EIGRP/eigrp.php") ?>
<hr><?PHP include ($dbcisco."routing/commands.php") ?>




