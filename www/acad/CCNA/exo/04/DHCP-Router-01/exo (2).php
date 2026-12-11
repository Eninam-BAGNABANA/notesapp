<h3>Exercice: Configuration du DHCP Sur un Routeur</h3>

<a href="/learning/exo/cisco/DHCP-Router-01/Topo.rar">topologie</a><br>

Sur la topologie
<h4>Switch S1</h4>
1.	Renommer le Switch par S1<br>
2.	Créer l’utilisateur "admin" et son mot de passe "cisco"<br>
3.	Activer l’accès via le compte utilisateur sur la console <br>
4.	Sécuriser l'accès au mode privilège par le mot de passe "lab"<br>
5.	Crypter tous les mots de passe du switch<br>

<h4>Routeur R1</h4>
1.	Renommer le routeur par R1<br>
2.	Créer l’utilisateur "user1" et son mot de passe "pass1"<br>
3.	Activer l’access via le compte utilisateur sur la console <br>
4.	Sécuriser l acces au mode privilège par le mot de passe "cisco"<br>
5.	Crypter tous les mots de passe du routeur<br>
6.	Alumer l’interface f0/0 du routeur<br>
7.	Addresser l'interface f0/0 du routeur par l’IP 192.168.1.254/24<br>
8.	Allumer l’interface f0/1 du routeur<br>
9.	Addresser l'interface f0/1 du routeur par l’IP 192.168.2.254/24<br>
10.	Configurer le pool DHCP "LAB1" sur le routeur (passerelle= interface f0/0 de R1)<br>
11.	Configurer le pool DHCP "LAB2" sur le routeur (passerelle= interface f0/1 de R1)<br>
12.	Exclure les addresses des interfaces du routeur dans la configuration DHCP<br>
13.	Tester le client DHCP sur les machines A,B,C,D,E,F<br>
14.	Afficher les attributions d’adresses avec la commande "show ip dhcp binding"<br>
15.	fournir les nombres de messages DHCP envoyés et reçus avec la commande "show ip dhcp server statistics"<br>
16.	Vérifier s’il y a eu conflit d’adresses avec la commande "show ip dhcp conflict"<br>

