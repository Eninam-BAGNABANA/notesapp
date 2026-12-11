
<h2>SSH</h2>

<hr><h3>Accessing remote prompt</h3>

Daemon : sshd<br>
Client connection<br>
<font color="blue">ssh user@host.domain</font><br><br>

SSH host keys<br>

SSH sécurise la communication via le cryptage à clé publique. Lorsqu'un client ssh se connecte à un serveur SSH, avant que le client se connecte, le serveur lui envoie une copie de sa clé publique. Ceci est utilisé pour configurer le cryptage sécurisé pour le canal de communication et pour authentifier le serveur auprès du client.<br>

<hr><h3>SSH host keys</h3>

La première fois qu'un utilisateur utilise ssh pour se connecter à un serveur particulier, la commande ssh stocke la clé publique du serveur dans le fichier <font color="blue">~/ssh/known_hosts</font> file de l'utilisateur. Chaque fois que l'utilisateur se connecte après cela. Le client s'assure qu'il obtient la même clé publique du serveur en comparant l'entrée du serveur dans le fichier - /. ssh / known_hosts à la clé publique envoyée par le serveur. Si les clés ne correspondent pas, le client suppose que le trafic réseau est piraté ou que le serveur a été compromis et interrompt la connexion. Cela signifie que si la clé publique d'un serveur est modifiée (parce que la clé a été perdue en raison d'une défaillance du disque dur ou remplacée pour une raison légitime), les utilisateurs devront mettre à jour leurs fichiers <font color="blue">~/.ssh/known_hosts</font> et supprimer l'ancienne entrée. ouvrir une session.<br><br>

<b>SSH host keys</b><br><br>

<b>On Client System</b><br>
Host IDs are stored in ~/.ssh/known_hosts on your local client system:<br>
<font color="blue">[root@localhost student]# cat ~/.ssh/known_hosts</font><br><br>


<b>On Server System</b><br>
Host keys are stored in /etc/ssh/ssh_host_key* on the SSH server.<br>
 
<font color="blue">[root@localhost student]# ls -la /etc/ssh/*key*</font><br>
<font color="blue">[root@localhost student]# cat /etc/ssh/ssh_host_rsa_key</font><br>



<hr><h3>Configuring SSH Key-based Authentication</h3>


Les utilisateurs peuvent authentifier les connexions SSH sans mot de passe en utilisant l'authentification par clé publique. Ssh permet aux utilisateurs de s'authentifier à l'aide d'un schéma de clé public-privé. Cela signifie que deux clés sont générées, une clé privée et une clé publique. Le fichier de clé privée est utilisé comme authentification, informations d'identification, et comme un mot de passe, doit être gardé secret et sécurisé. La clé publique est copiée dans les systèmes sur lesquels l'utilisateur veut se connecter, et est utilisé pour vérifier la clé privée. La clé publique n'a pas besoin d'être secrète. Un serveur SSH disposant de la clé publique peut lancer un défi qui ne peut être géré que par un système contenant votre clé privée. Par conséquent, vous pouvez vous authentifier en utilisant la présence de votre clé. Cela vous permet d'accéder aux systèmes d'une manière qui ne nécessite pas de taper un mot de passe à chaque fois, mais qui reste sécurisée.
<br><br>

Configuring SSH Key-based Authentication<br>


Steps<br>
<font color="green">
<ul>
<li>Key generation<br>
<li>Copy key to another system<br>
</ul>
</font>

Key generation is done using the <font color="blue">ssh-keygen</font> command. This generates 
<ul>
<li>the private key <font color="blue">~/.ssh/id_rsa</font> 
<li>the public key <font color="blue">~/.ssh/id_rsa.pub</font>
</ul>

Once the SSH keys have been generated, they are stored by default in the .ssh/ directory of your home directory. Permissions should be 600 on the private key and 644 on the public key. Before key-based authentication can be used, the public key needs to be copied to the Destination system. This can be done with <font color="blue">ssh-copy-id</font>.<br>
<font color="blue">ssh-copy-id root@desktopY</font><br>

When the key is copied to another system using <font color="blue">ssh-copy-id</font>, it copies the <font color="blue">~/.ssh/id_rsa.pub</font> file by default.<br><br>


<hr><h3>Customizing SSH Service Configuration</h3><br>

The OpenSSH server configuration file<br>
While Open SSH server configuration usually does not require modification, additional security measures are available.<br>
Various aspects of the Open SSH server can be modified in the configuration file<br>
<font color="blue">/etc/ssh/sshd_config</font>.<br><br>


<b>Prohibit the root user from logging in using SSH</b><br>
From a security stand point. It is advisable to prohibit the root user from directly logging in to the system with ssh.<br>
The user name root exists on every Linux system by default, so a potential attacker only has to guess the password, instead of a valid username and password combination.<br>
The root user has unrestricted privileges.<br><br>

#PermitRootLogin yes<br>
Change to<br>
PermitRootLogin no<br>

and restart sshd service<br><br>


<b>Prohibit password authentication using SSH</b><br>
Only allowing key-based logins to the remote command line has various advantages:<br>
•SSH keys are longer than an average password, which adds security.<br>
•Less effort to initiate remote shell access after the initial setup.<br>
 
There is an option in the <font color="blue">/etc/ssh/sshd_config</font> configuration file which turns on password authentication by default:<br>

PasswordAuthentication yes<br><br>
To prevent password authentication, the PasswordAuthentication option has to be set to no and the ssh service needs to be restarted<br>
PasswordAuthentication no<br><br>
systemctl restart sshd<br>

