<h1>Chapter 01: Network Fundamentals</h1>



<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Internetworking Basics
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Internetworking Models
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>The OSI Reference Model
<li><a href="#4"><img src="/view/pics/eye.jpg"></a>COLLISION and BROADCAST DOMAINS
<li><a href="#5"><img src="/view/pics/eye.jpg"></a>Carrier Sense Multiple Access with Collision Detection (CSMA/CD)
<li><a href="#6"><img src="/view/pics/eye.jpg"></a>Transmission
<li><a href="#7"><img src="/view/pics/eye.jpg"></a>Ethernet
<li><a href="#8"><img src="/view/pics/eye.jpg"></a>Data Encapsulation
<li><a href="#9"><img src="/view/pics/eye.jpg"></a>Binary Conversion
</ul>
</font>


<h2 id="1"></h2><hr><h2>Internetworking Basics</h2>
<hr><?php  include ($dbnet."DEVICES/devices.php");  ?>
<hr><?php  include ($dbnet."collision-and-broadcast-domains.php");  ?>



<h2 id="2"></h2><hr><h2>Internetworking Models</h2>
<?php  include ($dbnet."network-topologies.php");  ?>
<?php  include ($dbnet."lan.php");  ?>
<?php  include ($dbnet."wan/wan.php");  ?>


<h2 id="3"></h2><hr><h2>The OSI Reference Model</h2>
<?php  include ($dbnet."OSI/osi.php");  ?>



<hr><h2 id="4"></h2><h2>COLLISION and BROADCAST DOMAINS</h2><hr>
<hr><?php  include ($dbnet."collision-and-broadcast-domains.php");  ?>

<hr><h2 id="5"></h2><h2>Carrier Sense Multiple Access with Collision Detection (CSMA/CD)</h2><hr>
<hr><?php  include ($dbnet."OSI/Errors.php");  ?>
<hr><?php  include ($dbnet."csma-cd.php");  ?>

<hr><h2 id="6"></h2><h2>Transmission</h2><hr>
<hr><?php  include ($dbnet."TRANSMISSION/transmission.php");  ?>

<hr><h2 id="7"></h2><h2>Ethernet</h2><hr>
<hr><?php  include ($dbnet."cabling/cables.php");  ?>
<hr><?php  include ($dbnet."cabling/connectors.php");  ?>
<hr><?php  include ($dbnet."ethernet.php");  ?>

<hr><h2 id="8"></h2><h2>Data Encapsulation</h2><hr>
<hr><?php  include ($dbnet."OSI/encapsulation.php");  ?>

<hr><h2 id="9"></h2><h2>Binary Conversion</h2><hr>
Binary to decimal conversion<br>
Binary to hexadecimal conversion<br>

<hr><?php  include ($dbits."Binary-Conversions.php");  ?>
<hr><?php  include ($dbits."Binary-Operations.php");  ?>
