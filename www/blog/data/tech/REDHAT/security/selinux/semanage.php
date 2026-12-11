<h3>semanage command</h3>

<h4>Installation</h4>
semanage command provided by <font color="red">policycoreutils-python</font> Package<br><br>

<font color="blue">[root@sun yum.repos.d]# yum install *policycoreutils-python*</font><br><br>


<h4>Commands</h4>
<p><font color="blue">[root@lab ~]# semanage login -l</font> liste les correspondances existantes entre identifiants
d’utilisateurs et identités SELinux. Si un utilisateur n’a pas de correspondance explicite, il aura l’identité indiquée en face de __default__. </p>


<p><font color="blue">[root@lab ~]# semanage login -a -s user_u <i>utilisateur</i></font> va associer l’identité user_u à l’utilisateur.</p>
<p><font color="blue">[root@lab ~]# semanage login -a -s xguest_u <i>utilisateur</i></font> va associer l’identité xguest_u à l’utilisateur.</p>
<p><font color="blue">[root@lab ~]# semanage login -d <i>utilisateur</i></font> va retirer la correspondance affectée à l’utilisateur.</p>


<fieldset><legend><font color="red">Example</font></legend>

[root@lab ~]# semanage login -a -s xguest_u user2<br>
 va associer l’identité xguest_u à l’utilisateur user2.<br><br>

Faire logout, se connecter avec user2<br>
faire ping 127.0.0.1 ca va pas passer<br>
ouvrir firefox et aller sur une page<br>

</fieldset>

<p>Chaque module SELinux fournit un ensemble de règles d’étiquetage des
fichiers mais il est également possible de rajouter des règles d’étiquetage
spécifiques afin de les adapter à un cas particulier. Ainsi pour rendre toute
l’arborescence /srv/www/ accessible au serveur web on pourrait exécuter</p>

<font color="blue">[root@lab ~]# semanage fcontext -a -t httpd_sys_content_t "/srv/www(/.*)?"</font> puis<br>
<font color="blue">[root@lab ~]# restorecon -R /srv/www/</font>.<br>


<p>La première commande enregistre la nouvelle
règle d’étiquetage et la deuxième restaure les bonnes étiquettes en fonction des règles enregistrées.
D’une manière similaire, les ports TCP/UDP sont étiquetés afin que
seuls les démons correspondants puissent y écouter. Ainsi, si l’on veut
que le serveur web puisse également écouter sur le port 8080, il faut exécuter la commande </p>
<p><font color="blue">[root@lab ~]# semanage port -m -t http_port_t -p tcp 8080</font></p>
