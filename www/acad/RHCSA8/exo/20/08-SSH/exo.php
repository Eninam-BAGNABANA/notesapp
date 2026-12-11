<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercise - SSH Configuration</h3>


Create 2 machines virtuelles de type Server infrastructure<br>
Desktop1  192.168.70.10/24<br>
Server1   192.168.70.70/24<br><br>

First user during installation user0 on Desktop1 and admin0 on Server1<br>
root password: lab<br>

<ol>
<li>Renommer la machine Desktop1 par "Desktop1.lab.tg"
<li>Renommer la machine Server1 par "Server1.lab.tg"
<li>creer les utilisateurs user1 et user2 avec comme mot de passe user1 et user2 sur Desktop1
<li>creer les utilisateurs admin1 et admin 2 avec comme mot de passe admin1 et admin2 sur Server1
<li>Depuis Desktop1 et avec le compte user1, acceder à Server1 via ssh en utilisant le compte du root
<li>Afficher la clef publique utilisee par user1
<li>Afficher la clef publique sur Server1
<li>Afficher la clef privee sur Server1
<li>Configurer le SSH Key-based Authentication (password:training) a partir de user2 et envoyer la clef publique a admin1
<li>Toujours à partir de user2 connecter vous a Server1 via ssh en utilisant le compte admin1
<li>Sur Server1 sécuriser le ssh afin que le compte "root" ne se connecte pas via ssh et que seuls les utilisateurs ayant configuré le key based authentication se connectent
<li>Depuis Desktop1 (user2) connectez vous à Server1 via le compte  "root".
</ol>


<hr><hr>
<a target="_blank" href ="index.php?exo=20/08-ssh/exo&mode=on">+ </a>Correction<BR>