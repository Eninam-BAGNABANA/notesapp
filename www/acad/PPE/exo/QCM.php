<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>Test sur la Maîtrise des Protocoles et Technologies</h3>

<?php  $i=0; ?>
<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Quel est le port utilisé par le Client NTP ?</p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">1023</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Quel est le port utilisé par le serveur NTP ?</p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">123</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Quel est le Protocole de Transport utilisé par NTP ?</p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">UDP</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Quel Protocole de transport assure la qualité de transmission ?</p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">TCP</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Quel est le Port par défaut du protocole HTTP ?</p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">80</font><br><br>';     }   ?>

<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Quel est le port par défaut du protocole SSH ?</p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">22</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Quels sont les ports par défaut utilisés par le protocole SMB ?</p>
A- 139<br>
B- 445<br>
C- 444<br>
D- 76<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">AB</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Quel est le port par défaut utilisé par le protocole DNS ?</p>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">53</font><br><br>';     }   ?>



<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Pour quelle Taille d'information le DNS utilise le TCP comme protocole de Transport ?</p>
A- Plus de 512 Octets<br>
B- Plus de 256 Octets<br>
C- Plus de 128 Octets<br>
D- Exactement égale à 1024 Octets<br><br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">A</font><br><br>';     }   ?>


<h4>Question <?php $i++; echo "$i"   ?></h4>
<p>Le protocole DNS peut utiliser comme protocole de transport soit le UDP soit le TCP.</p>
A- Vrai <br>
B- Faux <br>
<?php   if ($mode=="on") { echo'<br>  <font color="blue">A</font><br><br>';     }   ?>


<?php   if ($mode=="on") { echo'<br>  <font color="blue"></font><br><br>';     }   ?>



<hr><hr>
<a target="_blank" href ="index.php?exo=QCM&mode=on">+ </a>Correction<BR>

<br><br>

----------------------------------------------------------
A- <br>
B- <br>
C- <br>
D- <br><br>
