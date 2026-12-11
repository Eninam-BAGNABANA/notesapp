<H2> Port security </H2>  <BR>

<B>Configuration Steps </B> <br>
<font color="blue" >
int f0/1  <BR>
switchport mode access   <BR>
switchport port-security    <BR>
switchport port-security maximum <mark> n </mark>  <BR>
switchport port-security mac-address <mark> mac @ </mark>     <BR>
switchport port-security violation <mark> reaction </mark>  <BR>   <BR>
</font>

<B>Configurations </B> <br>
<font color="blue" >switchport port-security </font> :<br>
 active la sécurité du port   <BR>  <BR>

<font color="blue" >switchport port-security maximum <mark>n</mark> </font>   <BR>
N= nombre limite de machines autorisées a se connecter le maximum est 132   <BR>  <BR>


<font color="blue" >switchport port-security mac-address <mark>mac @</mark>  </font>  <br>
specifie les adresses MAC des machines autorisées a se connecter.   <BR>
Si on veut le faire de facon dynamique on tape  “sticky” a la place de l’adresse MAC .   <BR>
Dans ce cas les n premieres machines qui vont envoyer des paquets sur ce port seront enregistrees   <BR>  <BR>


<font color="blue" >switchport port-security violation <mark>reaction</mark> </font> <br>
spécification de la réaction suite a une violation des règles. Nous avons 3 réactions 

<font color="green">
<ul>
<li>shutdown
<li>restrict
<li>protect
</ul>
</font>

shutdown  
<ul>
<li>port goes to down 
<li>Envoi d’un message de  violation
</ul>

restrict
<ul>
<li>port locked
<li>Envoi d’un message de  violation
<li>Si une machine autorisée se connecte le port s’allume et envoie un message
</ul>

protect 
<ul>
<li>port locked
<li>Pas de message
<li>si une machine autorisée se connecte le port se débloque
</ul>

<font color="blue" >sh port-security int interface </font> : voir la sécurité d’un port   <BR>
