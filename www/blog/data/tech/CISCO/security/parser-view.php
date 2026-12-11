

<hr><h3>Parser View</h3>

<h4>Definir les commandes pour un utilisateur</h4>
Dans ce cas il n'accede pas aux commandes du mode mais aux commandes qu'on lui aurait attribuees<br>

Il va tout d abord configurer AAA Athentication Authorization Accounting<br>
Accounting (logs)<br>

ACS Serveur CISCO permattant de faire l'AAA aussi appele ISE<br><br>


enable secret cisco<br>
username senior privilege 15 secret senior<br>
aaa new-model<br>
aaa authentication login default local<br>
line vty 0 15<br>
login authentication default<br><br>

Configure View Profile<br>
Tout d abord configurer le root view<br><br>

<font color="blue">R1#enable view</font><br>
Password: <br>
R1#%PARSER-6-VIEW_SWITCH: successfully set to view 'root'.<br><br>

// creer le profil pour configurer les interfaces<br>
R1(config)#parser view profil-Interfaces<br>
R1(config-view)#%PARSER-6-VIEW_CREATED: view 'profil-Interfaces' successfully created.<br>

R1(config-view)#secret labint<br><br>

//Tester l access<br>
Username: admin
Password: 
R1>enable view profil-Interfaces
Password: 
R1#%PARSER-6-VIEW_SWITCH: successfully set to view 'profil-Interfaces'.<br><br>

<font color="blue">//Liste les commades qu'on peut y utiliser</font><br>
R1#?<br>
Exec commands:<br>
  configure   Enter configuration mode<br>
  disable     Turn off privileged commands<br>
  enable      Turn on privileged commands<br>
  exit        Exit from the EXEC<br>
  logout      Exit from the EXEC<br>
  show        Show running system information<br><br>

<font color="blue">//Commandes auxquelles on donne access</font><br>
R1(config-view)#command exec include conf t<br>
R1(config-view)#command configure include all int<br>
R1(config-view)#command exec include sh run <br><br>

<p>NB: Dans ce cas on autorise les commandes conf t, toutes les commandes de configuration specifiques aux interfaces et la commande sh run</p>

<font color="blue">//creation d un identifiant pour ce profil</font><br>
R1(config)#username user1 view profil-Interfaces secret user1<br>



<font color="blue">Creation d'un nouveau profil</font>
R1(config)#parser view profil-Router
R1(config-view)#%PARSER-6-VIEW_CREATED: view 'profil-Router' successfully created.


R1(config-view)#secret labrouter

<font color="blue">//Configuration du profil pour executer les commandes du routage</font>
Username: admin
Password: 
R1>en view
Password: 
R1#%PARSER-6-VIEW_SWITCH: successfully set to view 'root'.


R1#conf t
Enter configuration commands, one per line.  End with CNTL/Z.
R1(config)#parser view profil-Router
R1(config-view)#command exec include conf t
R1(config-view)#command configure include all router




<font color="blue">//Creation d'une super vue (Combinaison de plusieurs profils)</font>
Aller en profil root "en view"


parser view profil-Super superview
secret labsuper
view profil-Interfaces
view profil-Router