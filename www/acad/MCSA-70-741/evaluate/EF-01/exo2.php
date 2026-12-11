
<hr><h3>Exercice <?php $i++; echo "$i"   ?>: Accès à distance, DNS, IPv6  (10 Points)</h3>

<ol>
<li>Quelles sont les 4 technologies d'accès à distance offertes par Windows Server 2016?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Le réseau privé virtuel (VPN)<br>
DirectAccess<br>
Le routage<br>
Le proxy d’application web<br>

	</font><br><br>';     }   ?>

<li>Lesquelles de ces technologies font usage du tunelling?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Le réseau privé virtuel (VPN)<br>
DirectAccess<br>
	</font><br><br>';     }   ?>


<li>Décrire le fonctionnement de chacune de ces 4 technologies
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Donner les ressources auxquelles font référence les enrégistrements DNS suivants:
	SOA, NS, A, AAAA, MX, CAA
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
<li>Construire l'arbre hiérarchique DNS en précisant clairement les différents niveaux DNS et se basant sur les noms suivants:<br>
	www.ipnetinstitute.com, etudiants.ipnet.tg, www.etudiants.ipnet.tg, ipnetexperts.edu, www.wikipedia.org<br>
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Citer les 3 techniques de coexistence des protocoles IPv4 et IPv6

	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Citer les 3 principales catégories d' addresses  IPv6
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Unicast<br>
Multicast<br>
Anycast<br>


</font><br><br>';     }   ?>

<li>Citer les 3 types d’addresses unicast
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
Global unicast addresses (2000::/3)<br>
Link-local addresses (FE80::/10)<br>
Unique local addresses (FC00::/7)<br>

</font><br><br>';     }   ?>
<li>Dans un environnment de domaine AD DS, citez les 3 étapes post-installation du serveur DHCP.
<?php   if ($mode=="on") { echo'<br>  <font color="blue">

La création des groupes de sécurité DHCP <br>
Le redémarrage du service du serveur DHCP <br>
L’autorisation du serveur DHCP dans AD DS<br>

</font><br><br>';     }   ?>
<li>Malgré les avantages du DHCP, qu'est ce qui peut vous pousser à faire une configuration statique ?
	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


</ol>