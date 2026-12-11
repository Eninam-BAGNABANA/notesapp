<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercice: Configuration du DHCP Sur un Routeur</h3>

<a href="/courses/ccna/exo/04/DHCP-Router-01/Topo.rar"><button id="morebutton">Télécharger la Topologie</button></a><br>

Sur la topologie
<h4>Switch S1</h4>
<ol>
<li>	Renommer le Switch par S1 par "S1"<br>
<?php   if ($mode=="on") { echo'  <font color="blue">Switch(config)#hostname S1<br>';
                           echo 'S1(config)#<br><br></font>';     }   ?>


<li>	Créer l’utilisateur "admin" et son mot de passe "cisco"<br>
<?php   if ($mode=="on") { echo'  <font color="blue">S1(config)#username admin password cisco</font><br><br>';     }   ?>


<li>	Activer l’accès via le compte utilisateur sur la console <br>
<?php   if ($mode=="on") { echo'  <font color="blue">S1(config)#line console 0<br>';   echo'S1(config-line)#login local</font><br><br>';  }   ?>


<li>	Sécuriser l'accès au mode privilège par le mot de passe "lab"<br>
<?php   if ($mode=="on") { echo'  <font color="blue">S1(config)#enable password lab<br><br></font>';     }   ?>

<li>	Crypter tous les mots de passe du switch<br>
<?php   if ($mode=="on") { echo'  <font color="blue">S1(config)#service password-encryption <br><br></font>';     }   ?>


</ol>

<h4>Routeur R1</h4>
<ol>
<li>	Renommer le routeur par R1<br>
<?php   if ($mode=="on") { echo'  <font color="blue">Router(config)#hostname R1<br><br></font>';     }   ?>


<li>	Créer l’utilisateur "user1" et son mot de passe "pass1"<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config)#username user1 password pass1<br><br></font>';     }   ?>


<li>	Activer l’access via le compte utilisateur sur la console <br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config)#line console 0<br>'; echo 'R1(config-line)#login local<br><br></font>';     }   ?>


<li>	Sécuriser l' acces au mode privilège par le mot de passe secret "cisco"<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config)#enable secret cisco<br><br></font>';     }   ?>


<li>	Crypter tous les mots de passe du routeur<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config)#service password-encryption <br><br></font>';     }   ?>


<li>	Alumer l’interface f0/0 du routeur<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config)#int f0/0<br>'; echo 'R1(config-if)#no shut<br><br></font>';     }   ?>



<li>	Addresser l'interface f0/0 du routeur par l’IP 192.168.1.254/24<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config-if)#ip address 192.168.1.254 255.255.255.0<br><br></font>';     }   ?>


<li>	Allumer l’interface f0/1 du routeur<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config-if)#int f0/1<br>'; echo'R1(config-if)#no shutdown<br><br></font>';     }   ?>



<li>	Addresser l'interface f0/1 du routeur par l’IP 192.168.2.254/24<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config-if)#ip address 192.168.2.254 255.255.255.0<br><br></font>';     }   ?>


<li>	Configurer le pool DHCP "LAB1" sur le routeur (passerelle= interface f0/0 de R1)<br>
<?php   if ($mode=="on") { echo'  <font color="blue">
R1(config)#ip dhcp pool LAB1<br>
R1(dhcp-config)#network 192.168.1.0 255.255.255.0<br>
R1(dhcp-config)#default-router 192.168.1.254<br>
R1(dhcp-config)#dns-server 8.8.8.8<br><br></font>';     }   ?>


<li>	Configurer le pool DHCP "LAB2" sur le routeur (passerelle= interface f0/1 de R1)<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config)#ip dhcp pool LAB2<br>
R1(dhcp-config)#network 192.168.2.0 255.255.255.0<br>
R1(dhcp-config)#default-router 192.168.2.254<br>
R1(dhcp-config)#dns-server 8.8.8.8<br><br></font>';     }   ?>


<li>	Exclure les addresses des interfaces du routeur dans la configuration DHCP<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1(config)#ip dhcp excluded-address 192.168.1.254<br>
R1(config)#ip dhcp excluded-address 192.168.2.254<br><br></font>';     }   ?>



<li>	Tester le client DHCP sur les machines A,B,C,D,E,F<br>
<?php   if ($mode=="on") { echo'  <font color="blue"><br><br></font>';     }   ?>


<li>	Afficher les attributions d’adresses <br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1#show ip dhcp binding<br><br></font>';     }   ?>


<li>	fournir les nombres de messages DHCP envoyés et reçus avec la commande ""<br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1#show ip dhcp server statistics<br><br></font>';     }   ?>


<li>	Vérifier s’il y a eu conflit d’adresses <br>
<?php   if ($mode=="on") { echo'  <font color="blue">R1#sh ip dhcp conflict<br><br></font>';     }   ?>
</ol>


<hr>
<a target="_blank" href ="index.php?exo=04/DHCP-Router-01/exo&mode=on"><button id="sectionbutton2">Correction</button> </a><BR>