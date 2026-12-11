<h3>Devoir Final</h3>

NB : Présentation de la copie (2points)

<h4>Exercice 1 : Mise en place de la supervision d’un réseau (5 points)</h4>

Rédiger un document qui va permettre à un ingénieur d’implémenter la supervision d’un réseau de 3 machines (2 machines Windows 10 et une machine RHEL 7) d’un Switch et d’un routeur.
Les 5 équipements doivent être supervisés depuis l’une des machines Windows via l’application PRTG
Ce document doit relater clairement (avec toutes les commandes et/ou étapes de clic) les parties suivantes :<br><br>
1.	Adressage<br><br>
2.	Installation et configuration de SNMP sur la machine RHEL 7<br><br>
3.	Installation et configuration de SNMP sur les machines Windows<br><br>
4.	Installation et configuration de SNMP sur le Switch et le routeur (CISCO)<br><br>
5.	Téléchargement et installation de PRTG<br><br>
6.	Ajout d’équipements et de capteurs (décrire et expliquer juste comment ajouter un capteur quel que soit le paramètre que nous voulons afficher).<br><br>

<hr><h4>Exercice 2 : Protocole SNMP (13 Points)</h4>
1.	Citer les différentes versions du protocole SNMP<br><br>
2.	Décrire les rôles du SNMP Manager, SNMP Agent et la MIB.<br><br>
3.	Lequel des 3 outils envoie les messages d’alerte ?<br>

<font color="blue">SNMP Agent</font><br><br>

4.	Quels sont les ports utilisés pas le SNMP Manager et le SNMP Agent ?<br><br>
<font color="blue">L'agent utilise le port 161 et le manager, le port 162.</font><br><br>



5.	Citer les 6 fonctions basiques qui permettent de faire des opérations via SNMP<br><br>
6.	Définir OID et dire ce que ça représente.<br><br>
7.	Sous linux Quel outil faut-il installer pour activer le protocole SNMP ?<br>
<font color="blue">net-snmp</font><br><br>


8.	Ecrire la commande qui nous permet d’installer toutes les composantes de l’outil sous RHEL7<br><br>
9.	Décrire les étapes de l’activation et de la configuration de SNMP sous Windows<br><br>
10.	Sous RHEL7 Quel est le fichier de configuration de base du SNMP ?<br><br>

<font color="blue">/etc/snmp/snmpd.conf</font><br><br>



11.	Se basant sur les infos ci-dessous Afficher sur RHEL7<br><br>
	La Taille totale de la mémoire RAM<br>
	La taille de la mémoire RAM disponible<br>
	La taille de la quantité de mémoire libre<br>
	Le contact et la Localisation<br>
Community : Public<br>
IP : 192.168.1.1<br>
memTotalReal.0		.1.3.6.1.4.1.2021.4.5.0	Taille totale de la mémoire RAM<br>
memAvailReal.0		.1.3.6.1.4.1.2021.4.6.0	Total RAM disponible<br>
memTotalFree.0		.1.3.6.1.4.1.2021.4.11.0	Free RAM<br><br>

<font color="blue">
[root@lab ~]# snmpget -v 1 -c public 192.168.1.1 .1.3.6.1.4.1.2021.4.5.0<br>
[root@lab ~]# snmpget -v 1 -c public 192.168.1.1 .1.3.6.1.4.1.2021.4.6.0<br>
[root@lab ~]# snmpget -v 1 -c public 192.168.1.1 .1.3.6.1.4.1.2021.4.11.0<br>
[root@redhat ~]# snmpget -v 1 -c public 192.168.1.1 sysContact.0<br>
[root@redhat ~]# snmpget -v 1 -c public 192.168.1.1 sysLocation.0<br>
</font>

<center>……………………BON DEVOIR……………………</center>



