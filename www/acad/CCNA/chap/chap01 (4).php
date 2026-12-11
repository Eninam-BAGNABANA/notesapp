<h1>Chap 01: internetworking</h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Internetworking Basics
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Internetworking Models
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>The OSI Reference Model
</ul>
</font>


<h2 id="1"></h2><hr><h2>I  Internetworking Basics</h2>
<?php  include ($fsrootnotes."network/devices.php");  ?>



Hub

L’ensemble des équipements constitue un domaine de collision

BRIDGE
Chaque port constitue un domaine de collision


SWITCH
Equipement de niveau 2 (niveau 3 pour certains :routage inter VLans)
Possède une adresse MAC
Chaque interface constitue un domaine de collision


routeur

Equipement de niveau 3
Il y a une adresse MAC pour chaque port
Chaque port a une adresse IP
Chaque interface constitue un domaine de broadcast





<h2 id="2"></h2><hr><h2>II  Internetworking Models</h2>
<?php  include ($fsrootnotes."network/network-topologies.php");  ?>
<?php  include ($fsrootnotes."network/lan.php");  ?>
<?php  include ($fsrootnotes."network/wan/wan.php");  ?>


<h2 id="3"></h2><hr><h2>III  The OSI Reference Model</h2>
<?php  include ($fsrootnotes."network/osi.php");  ?>


