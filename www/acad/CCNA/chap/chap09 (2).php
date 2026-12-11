
<H1>  Chapter 09: IP Routing </H1><BR>

<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Routing mechanism 
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Routage statique
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>routage dynamique
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>Familles de protocoles de routage
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>ALGORITHMES DES PROTOCOLES DE ROUTAGE IGP
<li><a href="#6"><img src="/view/pics/eye.jpg"></a>METRICS 
<li><a href="#7"><img src="/view/pics/eye.jpg"></a>RIP Routing 
<li><a href="#8"><img src="/view/pics/eye.jpg"></a>OSPF Routing
<li><a href="#9"><img src="/view/pics/eye.jpg"></a>EIGRP Routing 
</ul>
</font>


<h2 id="1"></h2><hr><h2>Routing mechanism </h2>
<?php  include ($dbnet."routing/mechanism.php");  ?>

<h2 id="2"></h2><hr><h2>Routage statique</h2>
<?PHP include ($dbcisco."routing/static.php") ?>

<h2 id="3"></h2><hr><h2>Routage dynamique</h2>
<?php  include ($dbnet."routing/dynamic-routing.php");  ?>

<h2 id="4"></h2><hr><h2>Familles de protocoles de routage</h2>
<?php  include ($dbnet."routing/routing-protocols-families.php");  ?>

<h2 id="5"></h2><hr><h2>ALGORITHMES DES PROTOCOLES DE ROUTAGE IGP</h2>
<?php  include ($dbnet."routing/igp-family.php");  ?>

<h2 id="6"></h2><hr><h2>METRICS </h2>
<?php  include ($dbnet."routing/metrics.php");  ?>

<h2 id="7"></h2><hr><h2>RIP Routing </h2>
<?PHP include ($dbcisco."routing/rip.php") ?>


<h2 id="8"></h2><hr><h2>OSPF Routing</h2>
<?PHP include ($dbcisco."routing/ospf.php") ?>

<h2 id="9"></h2><hr><h2>EIGRP Routing </h2>
<?PHP include ($dbcisco."routing/eigrp.php") ?>
<?PHP include ($dbcisco."routing/commands.php") ?>





