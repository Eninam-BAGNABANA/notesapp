<?php if(isset($_GET['mode']))      $mode=$_GET['mode'];       else      $mode=""; ?>


<h3>Exercise: Subnetting</h3>


<h4>PART I</h4>

Considérant l'adresse IP suivante: 128.130.0.0
<ol>
<li>Quelle est la classe de cette adresse?
<?php   if ($mode=="on") { echo'  <br><font color="blue">Classe B</font><br><br>';     }   ?>

<li>Quel est le masque associé?
<?php   if ($mode=="on") { echo'  <br><font color="blue">255.255.0.0</font><br><br>';     }   ?>

<li>On veut avoir 40 sous-réseaux , quel masque de sous-réseaux allons nous choisir?
<li>Combien de machines aura-t-on par sous-réseau?
<li>Quelles sont les adresses IP des 5 premiers sous-réseaux?

<?php
          if ($mode=="on")
     	     {
     	       echo'<font color="blue"><br>';
     	       echo'Pas = 256-252=4 (Octet significatif = Octet 3)<br><br>';
               echo'192.130.0.0<br>';
               echo'192.130.4.0<br>';
               echo'192.130.8.0<br>';
               echo'192.130.12.0<br>';
               echo'192.130.16.0<br><br>';
               echo'</font>';
              } 
?>

</ol>

<h4>PART II</h4>

Considérant l'adresse IP suivante: 192.168.230.0
<ol>
<li>Quelle est la classe de cette adresse?
<li>Quel est le masque associé?
<li>On veut avoir 15 machines par sous réseau, quel masque de sous-réseaux allons nous choisir?
<li>Combien de sous-réseau aura-t-on ?
</ol>


<h4>PART III</h4>

Considérant l'adresse IP suivante: 128.130.0.0
<ol>
<li>Quelle est la classe de cette adresse?
<li>Quel est le masque associé?
<li>On veut avoir 100 sous-réseaux au maximum et 200 machines au maximum par sous réseaux, quel masques pouvons nous choisir?
</ol>