<h3>Variable Lenght Subnet Mask (VLSM)</h3>

<h4>Illustration Exercise</h4>

Steps
<font color="green">
<ol>
<li>Réordonner les subnets par ordre décroissant selon le nombre d'hotes par subnet
<li>Trouver pour cahque subnet le nombre de bits pour l'adressage des hotes
<li>En déduire pour chaque subnet le masque
<li>Caluler le pas dans chaque subnet
<li>Trouver les adresses IP de chaque subnet
</ol>
</font>


192.168.1.0 /24<br>
<p>On veut faire du subnetting VLSM en ayant des soux-réseaux de  45 PC, 2 PC, 5 PC, 60 PC</p>
2<sup>k</sup>-2>=60     2k>=62    k=6      /26<br>
2<sup>k</sup>-2>=45     2k>=47    k=6      /26<br>
2<sup>k</sup>-2>=5       2k>=7      k=3       /29<br>
2<sup>k</sup>-2>=2       2k>=4      k=2       /30<br><br>


NM= 256-192 = 64<br>
NM= 256-192 = 64<br>
NM= 256-248 = 8<br>
NM= 256-252 = 4<br><br>

192.168.1.0       /26       60 PC<br>
192.168.1.64    /26        45PC<br>
192.168.1.128   /29        5 PC<br>
192.168.1.136   /30          2PC<br>

<hr>
47.0.0.0/8<br><br>
A 10<br>
B 257<br>
C 3<br>
D 126<br>
E 34<br>
F 12<br>

<ol>
<li>Trouver les adresses  des differents sous reseaux en utilisant le VLSM
<li>Trouver les adresses des differents sous reseaux en utilisant le subnetting a masque fixe
<li>Trouver le nombre d'adresses non utilisees avec le VLSM
<li>Trouver le nombre d'adresses non utilisees avec le subnetting a masque fixe
<li>Comparer les nombres d'adresses non utilisees
</ol>


