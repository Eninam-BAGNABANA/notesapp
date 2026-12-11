<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCISE-AAA Radius Authentication</h3>

<img src="/courses/ccna/exo/13/aaa-01/1.jpg"><br>


<hr>
<h4>Configuration de l'authentification depuis le serveur Radius</h4><br>

<b>Config on Packet Tracer</b><br><br>


<ol>
<li>Réalisez la topologie ci-dessus avec les paramètres suivants:<br><br>

<table border cols=1>
	<tr> <td valign="top">
		Network : 10.0.0.0 /24<br>
        Gateway: 10.0.0.254<br><br>
	</td>  <td valign="top">
		PC-Alice 10.0.0.2 <br>
        PC-Nicole 10.0.0.3<br>
        Server: 10.0.0.1<br><br>
	</td>  <td valign="top">
		Router(config)#hostname R1<br>
R1(config)#int f0/0<br>
R1(config-if)#no shut<br>
R1(config-if)#ip address 10.0.0.254 255.255.255.0<br>
	</td>  </tr>
	
</table><br><br>


	<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>

<li>Configure on Server Radius Authentication with users accounts
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/courses/ccna/exo/13/aaa-01/2.png"><br><br>
	</font><br><br>';     }   ?>


<li>Configure AAA on R1 to authenticate users on RADIUS server
	<?php   if ($mode=="on") { echo'<br>  <font color="blue">

R1(config)#aaa new-model<br>
R1(config)#aaa authentication login default group radius local<br>
R1(config)#radius-server host 10.0.0.1<br>
R1(config)#radius-server key admin<br><br>

	</font><br><br>';     }   ?>

<li>Configure line console users to use radius Authentication<br>

	<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#line console 0<br>
R1(config-line)#login authentication default<br><br>
</font><br><br>';     }   ?>

<li>Configuration telnet users to use radius Authentication<br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#enable password lab<br>
R1(config)#line vty 0 4<br>
R1(config-line)#transport input telnet<br>
R1(config-line)#login authentication default<br>
</font><br><br>';     }   ?>




</ol>

<hr><hr>
<a target="_blank" href ="index.php?exo=13/aaa-01/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>