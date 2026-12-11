<h3>Exercise: Subnetting</h3>


<h4>TP1</h4>
<p>Soit l’adresse IP Suivante  128.130.0.0</p>
1.	Quelle est la classe de cette adresse?<br>
2.	Quel est le masque associé?<br>
3.	On veut avoir 40 sous-réseaux, quel masque allons nous choisir?<br>
4.	Combien de machines aura-t-on par sous-réseau?<br>
5.	Quelles sont les adresses IP des 5 premiers sous-réseaux?<br>



<h4>TP2</h4>
<p>Soit l’adresse IP Suivante  192.168.230.0</p>
1.	Quelle est la classe de cette adresse?<br>
2.	Quel est le masque associé?<br>
3.	On veut avoir 15 machines par sous réseau, quel masque allons nous choisir?<br>
4.	Combien de sous-réseau aura-t-on ?<br>



<h4>TP3</h4>
<p>Soit l’adresse IP Suivante  128.130.0.0</p>
1.	Quelle est la classe de cette adresse?<br>
2.	Quel est le masque associé?<br>
3.	On veut avoir 100 sous-réseaux au maximum et 200 machines au maximum par sous réseau, quels masques pouvons nous choisir?<br>

<hr>
Résolution<br>
1 Classe B<br>
2 Masque asoocié : 255.255.0.0<br>
3<br>
2<sup>nSR</sup> >= 100    ==>   nSR=7<br>
2<sup>nH</sup> -2 >= 200  ==>   nH=8<br><br>

255.255.00000000.00000000<br>
255.255.11111110.00000000    255.255.254.0<br>
255.255.11111111.00000000    255.255.255.0<br>
