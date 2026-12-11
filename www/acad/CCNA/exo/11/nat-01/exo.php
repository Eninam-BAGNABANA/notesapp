<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: NAT 1</h3>
<a href ="/courses/ccna/exo/11/nat-01/topo-nat1.rar"><button id="morebutton">TELECHARGER LA TOPOLOGIE</button> </a> <BR>  <BR>


Password: lab <BR> <BR>

<ol>
<li>Configurer le NAT Statique pour que le serveur local ait accès à internet et qu'il soit aussi accessible depuis internet (internaute) <BR><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">
LOCAL(config)#ip nat inside source static 192.168.1.1 40.40.40.1<BR>
LOCAL(config)#int f0/0<BR>
LOCAL(config-if)#ip nat inside<BR>
LOCAL(config-if)#int s0/0/0<BR>
LOCAL(config-if)#ip nat outside<BR><BR></font>
<font color="green"></font></font>';     }   ?>

<li>Depuis le web browser de la machine "internaute" et accéder à la page 40.40.40.1<BR><br>


<li>Configurer le NAT Dynamique avec la marge d'adresses 40.40.40.3 - 40.40.40.10 pour le réseau 192.168.1.0<BR><BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue"><font color="blue">
LOCAL(config)#ip nat pool CISCO 40.40.40.3  40.40.40.10  netmask 255.255.255.0<BR>
LOCAL(config)#access-list 1 permit 192.168.1.0 0.0.0.255<BR>
LOCAL(config)#ip nat inside source list 1 pool CISCO<BR><BR>
</font>
<font color="green"></font><BR><BR></font><br><br>';     }   ?>

<li>Depuis PC1 et PC2 tester l'accès vers google en tapant google dans le web browser<BR><BR>



<li>Configurer le PAT pour le réseau 192.168.3.0 <BR><BR>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">LOCAL(config)#int f0/1<BR>
LOCAL(config-if)#ip nat inside<BR><BR>

LOCAL(config)#access-list 10 permit 192.168.3.0 0.0.0.255<BR>
LOCAL(config)#ip nat inside source list 10 int s0/0/0 overload<BR></font><br><br>';     }   ?>


<li>Afficher les différentes translations effectuées
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">LOCAL#sh ip nat translations</font><br><br>';     }   ?>


</ol>
<BR><BR>

<?php /* ?>
<hr>
<H4>>Correction</h4><BR>
<font color="red">STATIC NAT</font> <BR>


LOCAL(config)#ip nat inside source static 192.168.1.3 40.40.40.3<BR>
LOCAL(config)#ip nat inside source static 192.168.1.1 40.40.40.4<BR><BR>


LOCAL(config)#no ip nat inside source static 192.168.1.2 40.40.40.1<BR>
LOCAL(config)#no ip nat inside source static 192.168.1.3 40.40.40.3<BR><BR>

<?php */ ?>


<hr><hr>
<a target="_blank" href ="index.php?exo=11/nat-01/exo&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>