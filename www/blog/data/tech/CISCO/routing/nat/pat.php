
<h3>Port Address Translation (PAT)</h3>
<p>Le PAT (Port Address Translation) ou Overloading permet d’attribuer une seule adresse IP publique pour la translation de plusieurs adresses IP privées.</p>
<p>Chaque utilisateur est différencié grâce à un numéro de port unique qui lui est attribué lorsqu’il souhaite communiquer.</p>
<p>Etant donné qu’il existe 65536 ports différents, un routeur pourrait translater jusqu’à 65536 adresses IP privées différentes.</p>
<p>Cependant en réalité, un équipement ne peut gérer en moyenne que la translation d’environ 4000 ports par adresse IP publique.</p>

<h4>Avantages</h4>
<ul>
<li>Grande économie d’adresses IP<br>
<li>Ne pas avoir à refaire tout l’adressage IP lorsque l’on change de fournisseur d’accès internet.<br>
<li>Apporte également de la sécurité au sein du réseau interne puisque les machines qui s’y trouvent ne sont pas accessibles depuis l’extérieur.
</ul>

<h4>Exemple de  Configuration</h4>

<font color="blue">
ISP2(config)#access-list 10 permit any<br>
ISP2(config)#ip nat inside source list 10 int s0/0/0 overload<br><br>

ISP2(config)#int f0/0<br>
ISP2(config-if)#ip nat inside<br>
ISP2(config-if)#int s0/0/0 <br>
ISP2(config-if)#ip nat outside<br><br>
</font>