<h3>Exercise : Basic Configurations</h3>

<img src="/learning/exo/ccna/basic-config-02/topo.jpg"><br>


Network Address: 10.0.0.0/24<br><br>

1. Donner le masque et la classe de cette adresse<br>
<font color="blue">
Masque : 255.255.255.0<br>
Classe : A<br><br></font><br>

2. Cette adresse est une adresse de sous réseau ?<br>
<font color="blue">OUI parce qu’elle n’utilise pas le masque par défaut<br><br></font>

3. Combien d’adresses utilisables avons-nous dans ce réseau ?<br>
<font color="blue">254 (8 bits pour la partie Hosts nous avons donc n=28-2=256-2=254)<br></font><br>

4. Renommer le Switch 1 par LAB-SW1 depuis le PC ADMIN<br>
<font color="blue">Switch>en<br>
Switch#conf t<br>
Switch(config)#hostname LAB-SW1<br>
LAB-SW1(config)#<br></font><br>

5. Faire une description sur les interfaces utilisées<br>
<font color="blue">LAB-SW1(config)#int f0/1<br>
LAB-SW1(config-if)#description JEAN<br>
LAB-SW1(config-if)#int f0/2<br>
LAB-SW1(config-if)#description MARIE<br>
LAB-SW1(config-if)#int f0/3<br>
LAB-SW1(config-if)#description ROUTER<br>
LAB-SW1(config-if)#int f0/4<br>
LAB-SW1(config-if)#description SERVER<br></font><br>


6. Renommer le Routeur 1 par LAB-R1 depuis le PC ADMIN<br>
<font color="blue">Router(config)#hostname LAB-R1<br>
LAB-R1(config)#<br></font><br>


7. Créer les utilisateurs jean et marie ayant pour mot de passe leurs noms sur le routeur<br>
<font color="blue">LAB-R1(config)#username jean password jean<br>
LAB-R1(config)#username marie password marie</font><br><br>

8. Créer l’utilisateur admin de telle sorte qu’il entre automatiquement en mode privilège lorsqu’il se connecte au routeur<br>
<font color="blue">LAB-R1(config)#username admin privilege 15 secret admin</font><br><br>


9. Sécuriser l’accès au mode privilège par le mot de passe secret cisco<br>
<font color="blue">LAB-R1(config)#enable secret cisco</font><br><br>

10. Crypter tous les mots de passe sur le routeur<br>
<font color="blue">LAB-R1(config)#service password-encryption</font><br><br>

11. Configurer le line console 0 pour qu’il se déconnecte après 30 min 30 secondes d’inactivité <br>
<font color="blue">LAB-R1(config)#line console 0<br>
LAB-R1(config-line)#exec-timeout 30 30</font><br><br>

12. Synchroniser la sortie du terminal et la ligne de commande<br>
<font color="blue">LAB-R1(config-line)#logging synchronous</font><br><br>

13. Configurer l’adressage du réseau en attribuant la première adresse utilisable a l’interface du routeur et la seconde adresse utilisable au serveur<br>
SERVER 10.0.0.2<br>
Jean 10.0.0.3<br>
Marie 10.0.0.4<br>
<font color="blue">LAB-R1(config-line)#int f0/0<br>
LAB-R1(config-if)#ip address 10.0.0.1 255.255.255.0<br>
LAB-R1(config-if)#no shut</font><br><br>


14. Configurer le serveur TFTP sur SERVER<br><br>

15. Configurer l’accès distant telnet sur le Routeur 1<br>
<font color="blue">LAB-R1(config-if)#line vty 0 15<br>
LAB-R1(config-line)#transport input telnet<br>
LAB-R1(config-line)#login local</font><br><br>


16. Connectez-vous au LAB-R1 depuis la machine de jean mais en utilisant les identifiants d’admin<br><br>

17. Copier la configuration active sur le serveur TFTP<br>
<font color="blue">LAB-R1#copy running-config tftp<br>
Address or name of remote host []? 10.0.0.2<br>
Destination filename [LAB-R1-confg]? <br>
Writing running-config....!!<br>
[OK - 870 bytes]<br>
870 bytes copied in 3.081 secs (282 bytes/sec)</font><br><br>

18. Faire une sauvegarde de l’IOS sur le serveur TFTP<br>
<font color="blue">LAB-R1#copy flash tftp<br>
Source filename []? c1841-advipservicesk9-mz.124-15.T1.bin<br>
Address or name of remote host []? 10.0.0.2<br>
Destination filename [c1841-advipservicesk9-mz.124-15.T1.bin]? LAB-R1-IOS.bin</font><br><br>


19. Supprimer la NVRAM<br>
<font color="blue">LAB-R1#erase startup-config</font><br><br>


20. Redémarrer le routeur<br>
<font color="blue">LAB-R1#reload</font><br><br>

21. Recharger la configuration sauvegardée sur le serveur TFTP<br>
<font color="blue">Router(config)#int f0/0<br>
Router(config-if)#no shut<br>
Router(config-if)#ip address 10.0.0.1 255.255.255.0<br><br>

Router#copy tftp running-config<br>
Address or name of remote host []? 10.0.0.2<br>
Source filename []? LAB-R1-confg<br>
Destination filename [running-config]?</font><br><br>

22. Configurer le serveur DHCP sur le routeur LAB-R1 puis configurer le client DHCP sur les machines de Jean et Marie<br>



 
