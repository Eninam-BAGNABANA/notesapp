<h3>Test des prérequis des nodes (ssh et Python)</h3>


<h4>Ansible ping test</h4>



<fieldset><legend>Syntax</legend>
<font color="blue">ansible-admin@manager:~$ ansible -i <i>Inventaire</i> -m ping <i>node</i> --user <i>remote-user</i> --ask-pass</font>
</fieldset><br>


<font color="red">Example</font><br>
<font color="blue">ansible-admin@manager:~$ ansible -i /etc/ansible/hosts -m ping web.ansible.bg --user user1 --ask-pass</font><br><br>




<h4>Test Python</h4>


<fieldset><legend>Syntax</legend>
<font color="blue">ansible-admin@manager:~$ ansible -i <i>Inventaire</i> -m raw -a "sudo apt install -y python3" <i>node</i> --user <i>remote-user</i> --ask-pass</font><br>
</fieldset><br>


<font color="red">Example</font><br>
<font color="blue">ansible-admin@manager:~$ ansible -i /etc/ansible/hosts -m raw -a "sudo apt install -y python3" web.ansible.bg --user user1 --ask-pass</font><br>