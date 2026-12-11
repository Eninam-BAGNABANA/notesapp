<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE - Backup</h3>

<a href="/courses/ccna/exo/04/backup-01/topo.rar">Topologie</a><br><br>

Enable secret : lab<br>
SERVER: 192.168.1.1/24<br>
S1 (int VLAN 1) : 192.168.1.2<br>
SERVER: 192.168.1.3<br>


<oL>
	<li>Renommer S1 par "SWITCH-CISCO"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">S1(config)#hostname SWITCH-CISCO</font><br><br>';     }   ?>
	<li>Securiser l'acces a la console de S1 par le mot de passe "passw"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">SWITCH-CISCO(config)#enable password passw</font><br><br>';     }   ?>
	<li>Sauvegarder la configuration de demarrage sur le serveur tftp "S1-start"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">SWITCH-CISCO#copy startup-config  tftp<br>
Address or name of remote host []? 192.168.1.1<br>
Destination filename [SWITCH-CISCO-confg]? S1-start<br><br>

Writing startup-config...!!<br>
[OK - 1101 bytes]<br>

1101 bytes copied in 0.001 secs (1101000 bytes/sec)</font><br><br>';     }   ?>
	<li>Sauvegarder la configuration active sur le serveur tftp	"S1-running"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">SWITCH-CISCO#copy running-config tftp<br>
Address or name of remote host []? 192.168.1.1<br>
Destination filename [SWITCH-CISCO-confg]? S1-running<br><br>

Writing running-config...!!<br>
[OK - 1133 bytes]<br><br>

1133 bytes copied in 0 secs</font><br><br>';     }   ?>
	<li>Supprimer la configuration de demarrage
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">SWITCH-CISCO#erase startup-config </font><br><br>';     }   ?>
	<li>Redemarrer le Switch
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">SWITCH-CISCO#reload</font><br><br>';     }   ?>
	<li>Recharger la configuration de demarrage depuis le serveur tftp
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">Switch(config)#int vlan 1<br>
Switch(config-if)#no shut<br>
Switch(config-if)#ip address 192.168.1.2 255.255.255.0<br>
Switch#copy tftp running-config <br>
Address or name of remote host []? 192.168.1.1<br>
Source filename []? S1-start<br>
Destination filename [running-config]? <br><br>

Accessing tftp://192.168.1.1/S1-start....<br>
Loading S1-start from 192.168.1.1: !<br>
[OK - 1101 bytes]<br><br>

1101 bytes copied in 3.011 secs (365 bytes/sec)<br>

</font><br><br>';     }   ?>
	<li>Recharger la configuration active depuis le serveur tftp
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">S1#copy tftp running-config <br>
Address or name of remote host []? 192.168.1.1<br>
Source filename []? S1-running<br>
Destination filename [running-config]? <br><br>

Accessing tftp://192.168.1.1/S1-running...<br>
Loading S1-running from 192.168.1.1: !<br>
[OK - 1133 bytes]<br><br>

1133 bytes copied in 0.001 secs (1133000 bytes/sec)<br>
SWITCH-CISCO#<br>
%SYS-5-CONFIG_I: Configured from console by console</font><br><br>';     }   ?>
	<li>Renommer R1 par "ROUTER-CISCO"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	<li>Securiser l'acces a la console de R1 par le mot de pass "passw"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	<li>Sauvegarder la configuration de demarrage sur le serveur tftp "R1-start"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	<li>Sauvegarder la configuration active sur le serveur tftp	"R1-running"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	

	<li>Sauvegarder l'IOS de R1 sur le serveur tftp "R1-IOS"
		<?php   if ($mode=="on") { echo'<br>  <font color="blue">R1#dir<br>
Directory of flash:/<br><br>

    3  -rw-    33591768          <no date>  c1841-advipservicesk9-mz.124-15.T1.bin<br>
    2  -rw-       28282          <no date>  sigdef-category.xml<br>
    1  -rw-      227537          <no date>  sigdef-default.xml<br>

64016384 bytes total (30168797 bytes free)<br><br>

R1#copy flash tftp<br>
Source filename []? c1841-advipservicesk9-mz.124-15.T1.bin<br>
Address or name of remote host []? 192.168.1.1<br>
Destination filename [c1841-advipservicesk9-mz.124-15.T1.bin]? R1-IOS<br><br>

Writing c1841-advipservicesk9-mz.124-15.T1.bin....!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!!<br>
[OK - 33591768 bytes]<br>

33591768 bytes copied in 3.955 secs (891781 bytes/sec)<br>

</font><br><br>';     }   ?>



	<li>Supprimer la configuration de demarrage
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	<li>Redemarrer  R1
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	<li>Recharger la configuration de demarrage depuis le serveur tftp
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	<li>Recharger la configuration active depuis le serveur tftp
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	<li>Supprimer l'IOS du router
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>
	<li>Recopier l'IOS depuis le serveur tftp
		<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

</oL>


<hr><hr>
<a target="_blank" href ="index.php?exo=backup-01/exo&mode=on">+ </a>Correction<BR>