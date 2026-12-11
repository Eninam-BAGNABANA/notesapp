<h3>Ansible</h3>

<h4>Etapes d'un déploiement automatisé via Ansible</h4>
<font color="green">
<ol>
<li>- Installation des Nodes
<li>- Installation d'Ansible sur le Manager
<li>- Configuration et préparation des Nodes et du Manager pour l'automatisation
<li>- Ecrire le Script de déploiement
<li>- Effectuer le déploiement    
</ol></font>

<img src="/DATA/OS/UBUNTU/AUTOMATION/ANSIBLE/install.png">

<h4>Configuration et préparation des Nodes et du Manager pour l'automatisation</h4>

<font color="green">
<ol>
<li>Inventaire des Nodes
<li>Test des prérequis des nodes (ssh et Python)
<li>Création des comptes utilisateurs
<li>Etablir les connexions ssh avec les clefs
<li>Accorder les permissions sudo
</ol></font>

<hr><?php  include ($dbubuntu."AUTOMATION/Ansible/Inventaire.php");  ?>
<hr><?php  include ($dbubuntu."AUTOMATION/Ansible/Test-Nodes.php");  ?>



(ansible) user-ansible@node-manager:~$ ansible localhost -i inventaire.ini -m debug -a "msg={{'passforce'|password_hash('sha512','secretsalt')}}" 


localhost | SUCCESS => {
    "msg": "$6$secretsalt$X5YDmUgDphPxnMkByvHbNaiP4T5Uk0WjEZ9TukWKQnXmXN81jG3DcGZnNJiSz9ltgPhplH92HOR/RqgmyS.zN1"
} 

Generate password hash
<font color="blue">ansible-admin@manager:~$ ansible web.ansible.bg -i /etc/ansible/hosts -m debug -a "msg={{'user'|password_hash('sha512','secretsalt')}}"</font><br><br>


Creation d utilisateur <br>

<font color="blue">ansible-admin@manager:~$ ansible -i /etc/ansible/hosts -m user -a 'name=ansible-user password=$6$secretsalt$WyCDdNvJSrm5SuhKnEPT52E6qrkYPW2owpQrtUBeWWZQXsJCbsj.ZV7KhLS3Ndahwgyk2VR2uAUyL7INJeSdz1' --user root --ask-pass all</font><br><br>



Ajout de l utilisateur dans le groupe sudo<br>
<font color="blue">ansible-admin@manager:~$ ansible -i /etc/ansible/hosts -m user -a 'name=ansible-user groups=sudo append=yes ' --user root --ask-pass all</font><br><br>


Vérifier si l utilisateur a afectivement la permission sudo<br>
<font color="blue">ansible-admin@manager:~$ ansible -i /etc/ansible/hosts -m user -a 'name=ansible-user groups=sudo append=yes ' --user ansible-user --ask-pass --become --ask-become-pass all</font><br><br>


Envoi clef SSh aux Nodes<br>
<font color="blue">ansible-admin@manager:~$ ansible -i /etc/ansible/hosts -m authorized_key -a 'user=ansible-user state=present key="{{lookup("file", "/home/ansible-admin/.ssh/id_ecdsa.pub") }}"' --user ansible-user --ask-pass --become --ask-become-pass all</font><br>


<h4>Ecrire le Script de déploiement</h4>
<hr><?php  include ($dbubuntu."AUTOMATION/Ansible/Deploy-Script.php");  ?>





