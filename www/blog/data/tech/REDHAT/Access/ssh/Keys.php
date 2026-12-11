<h3>SSH Keys</h3>

<h4>SSH host keys</h4>

<p>SSH sécurise la communication via le cryptage à clé publique. Lorsqu'un client ssh se connecte à un serveur SSH, avant que le client se connecte, le serveur lui envoie une copie de sa clé publique. Ceci est utilisé pour configurer le cryptage sécurisé pour le canal de communication et pour authentifier le serveur auprès du client.</p>

<hr><h3>SSH host keys</h3>

<p>La première fois qu'un utilisateur utilise ssh pour se connecter à un serveur particulier, la commande ssh stocke la clé publique du serveur dans le fichier <font color="blue">~/.ssh/known_hosts</font> file de l'utilisateur. Chaque fois que l'utilisateur se connecte après cela. Le client s'assure qu'il obtient la même clé publique du serveur en comparant l'entrée du serveur dans le fichier ~/.ssh/known_hosts à la clé publique envoyée par le serveur. </p>

<p>Si les clés ne correspondent pas, le client suppose que le trafic réseau est piraté ou que le serveur a été compromis et interrompt la connexion. Cela signifie que si la clé publique d'un serveur est modifiée (parce que la clé a été perdue en raison d'une défaillance du disque dur ou remplacée pour une raison légitime), les utilisateurs devront mettre à jour leurs fichiers <font color="blue">~/.ssh/known_hosts</font> et supprimer l'ancienne entrée. ouvrir une session.</p>

<h4>SSH host keys</h4>

<b>On Client System</b><br>
Host IDs are stored in <font color="blue">~/.ssh/known_hosts</font> on your local client system:<br>
<font color="blue">[root@lab student]# cat ~/.ssh/known_hosts</font><br><br>


<b>On Server System</b><br>
Host keys are stored in <font color="blue">/etc/ssh/</font> on the SSH server.<br><br>

ECDSA Private Key :<font color="blue"> /etc/ssh/ssh_host_ecdsa_key</font><br>
ECDSA Public Key :<font color="blue"> /etc/ssh/ssh_host_ecdsa_key.pub</font> <br><br>
RSA Private Key :<font color="blue"> /etc/ssh/ssh_host_rsa_key</font><br>
RSA Public Key :<font color="blue"> /etc/ssh/ssh_host_rsa_key.pub</font> <br><br>

<font color="blue">[root@lab student]# ls -la /etc/ssh/*key*</font><br>
<font color="blue">[root@lab student]# cat /etc/ssh/ssh_host_rsa_key</font><br><br>


<font color="blue">[root@redhat ~]# ls -la /etc/ssh/</font><br>

