<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>

<h3>EXERCICE 3 -STP</h3>

<ol>
<li>Déterminer le root Bridge
<li>Déterminer les root ports sur les non-root bridges
<li>Déterminer les designed ports
<li>Déterminer les ports Blocked
<li>Faire le schéma de l'arbre	
</ol>

<hr>PART I<br><br>
<img src="/courses/ccna/exo/09/stp-03/stp-pic1.jpg"><br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/courses/ccna/exo/09/stp-03/stp-pic2.jpg"><br><br>
</font><br><br>';     }   ?>
<hr>PART II<br><br>
<img src="/courses/ccna/exo/09/stp-03/stp-pic3.jpg"><br><br>

<?php   if ($mode=="on") { echo'<br>  <font color="blue">
<img src="/courses/ccna/exo/09/stp-03/stp-pic4.jpg"><br><br>
<img src="/courses/ccna/exo/09/stp-03/stp-pic5.jpg"><br><br>
</font><br><br>';     }   ?>


<a target="_blank" href ="index.php?exo=09/stp-03/exo&mode=on"><button id="sectionbutton2">Correction</button></a><BR>

