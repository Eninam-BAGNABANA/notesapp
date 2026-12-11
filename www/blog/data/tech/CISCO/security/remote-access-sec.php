<h3>Connection Security</h3>


<font color="blue">login on-success log</font> //generer un log a chaque success de connexion<br>
<font color="blue">login on-success log every 2</font> //generer un log a chaque 2 success de connexion (2 fois)<br>
<font color="blue">login on-failure log </font> //generer un log a chaque echec de connexion<br>
<font color="blue">login on-failure log every 2</font> //generer un log a chaque 2 echecs de connexion<br>
<font color="blue">login delay 10</font> //connexions telnet delai de temps entre une tentative non reussie de connexion et une autre tentative afin de casser la dynamique des robots qui tentent les connexions se basant sur le dictionnaire (10 s)<br><br>


<font color="blue">LAB-R1(config)# login block-for <i>blocking-Time</i> attempt <i>Attempts-number</i> within <i>Attempts-Period</i></font><br><br>


<font color="blue">LAB-R1(config)# login block-for <i>n</i> attempt <i>m</i> within <i>k</i></font> Si un user a essaye de se connecter m fois sans success durant une periode de k s, bloquer les tentatives de connexion a  l'equipement pendant n secondes.<br><br>

Durant k secondes si l’utilisateur fait m tentatives d’authentification sans succès Bloquer l’accès au routeur pendant n secondes<br><br>


<font color="blue">LAB-R1(config)# login block-for 300 attempt 2 within 10</font> Si un user a essaye de se connecter 2 fois sans success durant une periode de 10 s, bloquer les tentatives de connexion a  l'equipement pendant 5 min (300s). (Quiet Mode) une ACL est créée a cet effet faire show access-list

Durant 10 secondes si l’utilisateur fait 2 tentatives d’authentification sans succès Bloquer l’accès au routeur pendant 300 secondes
<br><br>

<font color="blue">LAB-R1(config)# login quiet-mode access-class PERMIT-ADMIN</font> La commande « login quiet-mode access-class PERMIT-ADMIN » est associée à la liste de contrôle d’accès “PERMIT-ADMIN” pour identifier les hôtes autorisés à se connecter<br><br>



<font color="blue">access-list 10 permit host 10.0.0.10</font> //Permettre malgre le blocage l'acces a l'administration via son IP<br>
<font color="blue">ip access-list standard ABC</font><br>
<font color="blue">7 permit host 10.0.0.10</font> meme chose avec l ACL nomme le 7 permet de positionner l ACL a la 7 eme position selon l'ordre<br>


<h4>Display Settings</h4>
<font color="blue">LAB-R1#sh login</font><br>
<font color="blue">LAB-R1#show login failures</font><br>
