<h3>Virtual Local Area Network (VLAN)</h3>

<font color="red">Introduction</font>  <BR>

Un VLAN est un groupe logique d’un reseau d' utilisateurs et de ressources   <BR>
La création d un VLAN nous donne un petit domaine de diffusion regroupant l’ensemble des ports appartenant au meme VLAN.<BR>  <BR>


<font color="red">Avantages </font> <br>
■ Augmente le nombre de domaines de diffusion (segmente le domaine de diffusion) <BR>
■ Augmente la sécurité en transférant les trames uniquement que sur les interfaces appartenant au meme vlan que l'expediteur<BR><BR>


Default VLAN: VLAN 1<br><br>

We can create Vlan 2-1001<br>
1002-1005 Other Protocols<br>

<h4>Configurations</h4>

Par défaut on a VLAN 1 et tous les ports du switch y appartiennent. On peut en créer d’autres :  <BR>
<font color="blue">LAB-SW(config)# vlan <i>n</i>  <BR>
LAB-SW(config-vlan)# name <i>name</i></font> Nommer le vlan  <BR>  <BR>

<font color="red">Example</font><br>
LAB-SW(config)#vlan 10<br>
LAB-SW(config-vlan)#name INGENIEURS<br>
LAB-SW(config-vlan)#vlan 20<br>
LAB-SW(config-vlan)#name TECHNICIENS<br><br>



Ajout de ports au vlan 2  <BR>
<font color="blue">int f0/3  <BR>
switchport mode access  <BR>
switchport access vlan 2  <BR>  <BR>
</font>

si l’on veut affecter plusieurs ports on peut faire   <BR>
int range f0/1 - 10  <BR>  <BR>

Switch(config)#int range f0/1-10<BR>
Switch(config-if-range)#switchport access vlan 10<BR>
Switch(config-if-range)#int range f0/11-20<BR>
Switch(config-if-range)#switchport access vlan 20<BR><BR>


NB: Lorsqu'on ajoute une interface dans un vlan qui n'existe pas le VLAN se crée<BR><BR>


<font color="red">Delete vlan</font><br>
<font color="blue">LAB-SW(config)#no vlan <i>n</i></font><br><br>

NB:VLAN 1 can't be deleted<br><br>
LAB-SW(config)#vlan 1<br>
LAB-SW(config-vlan)#name TOTAL<br>
Default VLAN 1 may not have its name changed.<br><br>


<font color="red">Example</font><br>
LAB-SW(config)#vlan 2<br>
LAB-SW(config-vlan)#exit<br>
LAB-SW(config)#no vlan 2<br><br>



<font color="blue">LAB-SW1#sh vlan </font> Display VLANs


