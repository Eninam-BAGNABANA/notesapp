<h1>Chapter 04 : Easy Subnetting</h1>

<h4>II  Sous-réseaux</h4>

Méthode du nombre magique<br>
256 = Masque de sous réseau + Taille du sous réseau<br><br>
 
Exemple :<br>
On vient de faire du Subnetting sur une classe C, on a donc un masque résultant en 255.255.255.224.<br>
On applique le nombre magique, 256-224=32, il va donc y avoir 32 hôtes par sous réseau (30 utilisables).<br>
On peut également extrapoler, et ce résultat indique donc que les plages de sous réseau seront espacées de 32.<br><br>
 
256 = Taille du sous réseau * Nombre de sous Réseaux<br>


<h4>II  Sous-réseaux TP1</h4>

Considérant l'adresse IP suivante: 128.130.0.0
<ol>
<li>Quelle est la classe de cette adresse?
<li>Quel est le masque associé?
<li>On veut avoir 40 sous-réseaux , quel masque allons nous choisir?
<li>Combien de machines aura-t-on par sous-réseau?
<li>Quelles sont les adresses IP des 5 premiers sous-réseaux?
</ol>

<h4>II  Sous-réseaux TP2</h4>

Considérant l'adresse IP suivante: 192.168.230.0
<ol>
<li>Quelle est la classe de cette adresse?
<li>Quel est le masque associé?
<li>On veut avoir 15 machines par sous réseau, quel masque allons nous choisir?
<li>Combien de sous-réseau aura-t-on ?
</ol>


<h4>II  Sous-réseaux TP3</h4>

Considérant l'adresse IP suivante: 128.130.0.0
<ol>
<li>Quelle est la classe de cette adresse?
<li>Quel est le masque associé?
<li>On veut avoir 100 sous-réseaux au maximum et 200 machines au maximum par sous réseaux, quel masques pouvons nous choisir?
</ol>


<?php  include ($fsrootnotes."network/addressing/cidr.php");  ?>

