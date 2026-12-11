<h4>Exercise - Users Management</h4>
<font color="blue">[root@lab ~]# useradd user2</font> add  user2<br>
<font color="blue">[root@lab ~]# adduser user3 </font> add user3<br><br>
<font color="blue">[root@lab ~]# ls -la /home/</font><br><br>
<font color="blue">[root@lab ~]# userdel user3</font> Remove user3<br>
<font color="blue">[root@lab ~]# ls -la /home/</font><br><br>


<fieldset><legend>
<font color="red">Exercise</font></legend>
<ol>
<li>Créer 3 groupes utilisateurs : COMMERCIAUX, INGENIEURS et TECHNICIENS<br><br>
<font color="blue">
[root@lab ~]# groupadd COMMERCIAUX<br>
[root@lab ~]# groupadd INGENIEURS<br>
[root@lab ~]# groupadd TECHNICIENS<br><br></font>

<li>Afficher la liste des groupes<br><br>

<font color="blue">[root@lab ~]# cat /etc/group</font><br><br>

<li>Supprimer le groupe TECHNICIENS<br><br>

<font color="blue">
[root@lab ~]# groupdel TECHNICIENS<br><br>
[root@lab ~]# cat /etc/group
</font>
</ol>
</fieldset>



<fieldset><legend><font color="red">Example</font></legend>
<font color="blue">
[root@lab ~]# usermod -aG INGENIEURS user1<br>
[root@lab ~]# usermod -aG INGENIEURS user2<br>
[root@lab ~]# cat /etc/group<br>
</font>

</fieldset>