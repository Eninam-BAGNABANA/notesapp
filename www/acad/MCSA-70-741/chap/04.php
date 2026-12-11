<h1>Module 04: Implémentation de DNS</h1>


<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li><a href="#1"><img src="/view/pics/eye.jpg"></a>Mise en œuvre de serveurs DNS
<li><a href="#2"><img src="/view/pics/eye.jpg"></a>Configuration des zones DNS
<li><a href="#3"><img src="/view/pics/eye.jpg"></a>Configuration de la résolution de noms entre les zones DNS
</ul>
</font>


<h2 id="1"></h2><hr><h2>Mise en œuvre de serveurs DNS</h2>
<hr><?php  include ($dbnet."Protocols/DNS/dns.php");  ?>
<hr><?php  include ($dbnet."Protocols/DNS/Terms.php");  ?>


<h2 id="2"></h2><hr><h2>Configuration des zones DNS</h2>
<hr><?php  include ($dbnet."Protocols/DNS/Records.php");  ?>
<hr><?php  include ($dbnet."Protocols/DNS/SOA.php");  ?>
<hr><?php  include ($dbnet."Protocols/DNS/PTR.php");  ?>
<hr><?php  include ($dbnet."Protocols/DNS/SRV.php");  ?>

<h2 id="3"></h2><hr><h2>Configuration de la résolution de noms entre les zones DNS</h2>
<hr><?php  include ($dbwindows."Network/DNS.php");  ?>



