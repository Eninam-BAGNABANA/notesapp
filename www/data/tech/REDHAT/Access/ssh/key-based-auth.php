
<h3>Configuring SSH Key-based Authentication</h3>


<p>Les utilisateurs peuvent authentifier les connexions SSH sans mot de passe en utilisant l'authentification par clé publique. Ssh permet aux utilisateurs de s'authentifier à l'aide d'un schéma de clé public-privé. Cela signifie que deux clés sont générées, une clé privée et une clé publique. Le fichier de clé privée est utilisé comme authentification, informations d'identification, et comme un mot de passe, doit être gardé secret et sécurisé. La clé publique est copiée dans les systèmes sur lesquels l'utilisateur veut se connecter, et est utilisé pour vérifier la clé privée. La clé publique n'a pas besoin d'être secrète. Un serveur SSH disposant de la clé publique peut lancer un défi qui ne peut être géré que par un système contenant votre clé privée. Par conséquent, vous pouvez vous authentifier en utilisant la présence de votre clé. Cela vous permet d'accéder aux systèmes d'une manière qui ne nécessite pas de taper un mot de passe à chaque fois, mais qui reste sécurisée.</p>


<br><br><br>


<ol>
<li><b>Ensure for Key Based Authentication configuration on server	</b><br><br>

<fieldset><legend><font color="red">/etc/ssh/sshd_config</font></legend>
PubkeyAuthentication <text ID="var1">yes</text>
</fieldset><br><br>





<li><b>Keys generation</b><br><br>

Keys generation is done using the <text ID="bluelink"><a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/Access/ssh/cmd-ssh-keygen">ssh-keygen</a></text>  command. This generates 
<ul>
<li>the private key <font color="blue">~/.ssh/id_rsa</font> 
<li>the public key <font color="blue">~/.ssh/id_rsa.pub</font>
</ul>

You can generate keys with or without passphrase. Generate keys without passphrase is useful for automation actions (Just enter when prompt asks you for passphrase)


<p>Once the SSH keys have been generated, they are stored by default in the .ssh/ directory of your home directory. Permissions should be 600 on the private key and 644 on the public key. </p><br><br><br>



<li><b>Check your keys</b><br><br>
Comparer les empreintes des clés<br>
Pour confirmer qu'une clé publique est valide et correspond à une clé privée, comparez leurs empreintes :<br><br>

- Empreinte de la clé privée<br>
<text ID="cmd"># ssh-keygen -lf ~/.ssh/id_rsa</text><br><br>

- Empreinte de la clé publique<br>
<text ID="cmd"># ssh-keygen -lf ~/.ssh/id_rsa.pub</text><br><br>

Si les empreintes sont identiques, la clé privée correspond bien à la clé publique.<br><br><br>




<li><b>Copy key to SSH Server system user</b><br><br>

<p>Before key-based authentication can be used, the public key needs to be copied to the Destination system. This can be done with <font color="blue">ssh-copy-id</font>.</p>

<text ID="cmd"># ssh-copy-id <i>remote-user</i>@<i>remote-host</i></text><br>

When the key is copied to another system using <font color="blue">ssh-copy-id</font>, it copies the <font color="blue">~/.ssh/id_rsa.pub</font> file by default.<br><br>


On Server authorized connections keys are stored in <font color="blue">~/.ssh/authorized_keys</font> file<br><br><br>






<li><b>Initiate your ssh connection</b><br><br>

<text ID="cmd"> # ssh  <i>remote-user</i>@<i>remote-host</i> -i pub_key_file</text>



</ol>
