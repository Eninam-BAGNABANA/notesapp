<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Exercise: ACL</h3>
<a href="/courses/ccna/exo/acl-02/topo.rar">Topologie</a><br><br>


<h4>Infos</h4>
Network A: 192.168.1.0/24<br>
Network B: 192.168.3.0/24<br>
Password: "lab"<br>

<hr><h4>Part I: Testing Connectivity</h4>

<ol>
<li>Depuis la machine marie faire un ping sur la machine de jack avec la commande "ping jack"<br><br>
<li>Depuis la machine pierre ouvrir le web browser et aller sur la page suivante "https://www.facebook.com"<br><br>
<li>Depuis la machine anne envoyer un email a paul "paul@gmail.com" (configurer le client mail si c'est pas encore fait)<br><br>
<li>Depuis la machine paul verifier si le mail est recu (configurer le client mail si c'est pas encore fait)<br><br>
<li>Depuis la machine jean ouvrir le web browser et aller sur la page suivante "http://www.facebook.com" puis "http://www.yahoo.com"<br><br>
</ol>


<hr><h4>Part II: Standard ACL</h4>
<ol>

<li>Sur R1 Configurer une liste "list 1" avec les paramètres suivants:<br>
■ Empêcher anne de communiquer avec le réseau A<br>
■ Empêcher le réseau A d'accéder a facebook<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">R1(config)#access-list 1 deny host 192.168.3.4<br>
R1(config)#access-list 1 deny host 41.10.30.3<br>
R1(config)#access-list 1 permit any</font><br><br>';     }   ?>


<li>Appliquer la liste sur l'interface s0/0/0 (tester puis annuler)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">R1(config)#int s0/0/0<br>
R1(config-if)#ip access-group 1 in<br>
R1(config-if)#no ip access-group 1 in</font><br><br>';     }   ?>


<li>Appliquer la liste sur l'interface f0/0 (tester puis annuler)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">R1(config-if)#int f0/0<br>
R1(config-if)#ip access-group 1 out<br>
R1(config-if)#no ip access-group 1 out</font><br><br>';     }   ?>




<li>Sur R1 Configurer une liste "list 2" avec les parametres suivants:<br>
■ Empecher paul de communiquer hors de son reseau<br><br>


<li>Appliquer la liste sur l'interface s0/0/0 (tester puis annuler)
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Appliquer la liste sur l'interface f0/0 (tester puis annuler)
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<li>Sur R3 Configurer une liste "list 1" avec les parametres suivants:<br>
■ Empecher le reseau B de communiquer avec le reseau du serveur DNS<br><br>


<li>Appliquer la liste sur l'interface s0/0/0 (tester puis annuler)
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Appliquer la liste sur l'interface f0/0 (tester puis annuler)
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>


<li>Sur R2 Autoriser l'acces telnet uniquement qu'à anne (appliquer sur le line vty)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">R2(config)#access-list 50 permit host 192.168.1.4<br>
R2(config)#line vty 0 4<br>
R2(config-line)#access-class 50 in</font><br><br>';     }   ?>

</ol>



<hr><h4>Part III: Extended ACL</h4>
<ol>

<li>Sur R1 Configurer une liste "list 100" avec les paramètres suivants:<br><br>
■ Afin de crypter toutes les communications web du reseau A vers l'extérieur, autoriser uniquement  https pour les communications web<br>
■ Empêcher pierre l'usage du service DNS<br>
■ Marie peut recevoir des emails mais ne peut pas envoyer<br>
■ Paul peut envoyer des emails mais ne pas recevoir<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#access-list 100 deny tcp 192.168.1.0 0.0.0.255 any eq 80<br>
R1(config)#access-list 100 deny udp host 192.168.1.3 any eq 53<br>
R1(config)#access-list 100 deny tcp host 192.168.1.2 any eq 25<br>
R1(config)#access-list 100 deny tcp host 192.168.1.4 any eq 110<br>
R1(config)#access-list 100 deny tcp host 192.168.1.4 any eq 143<br>
R1(config)#access-list 100 permit ip any any<br>
</font><br><br>';     }   ?>


<li>Appliquer la liste sur l'interface s0/0/0 (tester puis annuler)
<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R1(config)#int s0/0/0<br>
R1(config-if)#ip access-group 100 out<br>
</font><br><br>';     }   ?>


<li>Appliquer la liste sur l'interface f0/0 (tester puis annuler)
<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<li>Configurer R3 de façon à respecter les exigences ci-dessous<br>
		■ Seul jack peut utiliser le service smtp<br>
■ Empêcher Anne d'aller sur la page web facebook<br>
■ Jean ne doit communiquer a l' extérieur qu'avec les protocoles dns, http et https<br>
■ Empêcher jack de pinger le réseau A<br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
R3(config)#access-list 100 permit tcp host 192.168.3.3 any eq 25<br>
R3(config)#access-list 100 deny tcp 192.168.3.0 0.0.0.255 any eq 25<br>
R3(config)#access-list 100 deny tcp host 192.168.3.4 host 41.10.30.3 eq 80<br>
R3(config)#access-list 100 deny tcp host 192.168.3.4 host 41.10.30.3 eq 443<br>
R3(config)#access-list 100 permit udp host 192.168.3.2 any eq 53<br>
R3(config)#access-list 100 permit tcp host 192.168.3.2 any eq 80<br>
R3(config)#access-list 100 permit tcp host 192.168.3.2 any eq 443<br>
R3(config)#access-list 100 deny ip host 192.168.3.2 any<br>
R3(config)#access-list 100 deny icmp host 192.168.3.3 192.168.1.0 0.0.0.255<br>
R3(config)#access-list 100 permit ip any any<br><br>
R3(config)#int f0/0<br>
R3(config-if)#ip access-group 100 in<br>
</font><br><br>';     }   ?>

<li>Afficher les access-lists sur R3
<?php   if ($mode=="on") { echo'<br>  <font color="blue">R3#sh access-lists <br>
Extended IP access list 100<br>
    10 permit tcp host 192.168.3.3 any eq smtp (6 match(es))<br>
    20 deny tcp 192.168.3.0 0.0.0.255 any eq smtp (12 match(es))<br>
    30 deny tcp host 192.168.3.4 host 41.10.30.3 eq www (12 match(es))<br>
    40 deny tcp host 192.168.3.4 host 41.10.30.3 eq 443<br>
    50 permit udp host 192.168.3.2 any eq domain (2 match(es))<br>
    60 permit tcp host 192.168.3.2 any eq www (6 match(es))<br>
    70 permit tcp host 192.168.3.2 any eq 443<br>
    80 deny ip host 192.168.3.2 any (4 match(es))<br>
    90 deny icmp host 192.168.3.3 192.168.1.0 0.0.0.255 (4 match(es))<br>
    100 permit ip any any (16 match(es))<br></font><br><br>';     }   ?>


</ol>

<hr><h4>Part IV: Named ACL</h4>
Reprendre les parties II et III avec des ACL nommés


<hr><hr>
<a target="_blank" href ="index.php?exo=10/acl-02/exo&mode=on">+ </a>Correction<BR>

