<h3>Authentication, Authorization, and Accounting (AAA)</h3>

AAA est un modèle de contrôle d'accès

<p><font color="blue">L' authentification</font> est le processus d'identification d'une personne, généralement basé sur un nom d'utilisateur et un mot de passe.
Une fois qu'un utilisateur est authentifié, les utilisateurs peuvent accéder aux ressources réseau en fonction de l'autorisation de l'utilisateur.</p>

<p><font color="blue">L'autorisation</font> est le processus permettant aux indivudus d'accéder aux objets système en fonction de leur identité</p>

<p><font color="blue">La Comptabilité</font>, également connus sous le nom d'audit, est le processus de suivi de l'activité d'un utilisateur lors de l'accès aux ressources du réseau, y copris le temps passé sur le réseau, les services auxqueks il a accès et la quantité de données transférées pendant la session</p>




<h4>Configuring RADIUS</h4>
<p>To configure a RADIUS server for console and VTY access, first you need to enable AAA
services in order to configure all the AAA commands. Configure the aaa new-model
command in the global configuration mode.</p>
<font color="blue">Router(config)# aaa new-model</font><br><br>

The aaa new-model command immediately applies local authentication to all lines and
interfaces (except line con 0). So, to avoid being locked out of the router or switch, you
should define a local username and password before starting the AAA configuration.<br>
Now, configure a local user:<br>
<font color="blue">Router(config)#username Todd password Lammle</font><br><br>

Creating this user is super important because you can then use this same locally created user
if the external authentication server fails! If you don’t create this and you can’t get to the
server, you’re going to end up doing a password recovery.
Next, configure a RADIUS server using any name and the RADIUS key that is configured on
the server.<br><br>
<font color="blue">
Router(config)#radius server SecureLogin<br>
Router(config-radius-server)#address ipv4 10.10.10.254<br>
Router(config-radius-server)#key MyRadiusPassword<br><br>
</font>


Now, add your newly created RADIUS server to an AAA group of any name.<br>
<font color="blue">Router(config)#aaa group server radius MyRadiusGroup</font><br><br>

<font color="blue">Router(config-sg-radius)#server name SecureLogin</font><br>
Last, configure this newly created group to be used for AAA login authentication. 
If the RADIUS server fails, the fallback to local authentication should be set.<br>
<font color="blue">Router(config)# aaa authentication login default group MyRadiusGroup local </font><br><br>


<h4>Configuring TACACS+</h4>
<p>This is pretty much identical to the RADIUS configuration.
To configure a TACACS+ server for console and VTY access, first you need to enable AAA services in order to configure all the AAA commands. 
Configure the aaa new-model command in the global configuration mode (if it isn’t already enabled).</p>

<font color="blue">Router(config)# aaa new-model</font><br><br>

Now, configure a local user if you haven’t already.<br>
<font color="blue">Router(config)#username Todd password Lammle</font><br><br>

Next, configure a TACACS+ server using any name and the key that is configured on the server.<br>

<font color="blue">Router(config)#radius server SecureLoginTACACS+</font><br>
<font color="blue">Router(config-radius-server)#address ipv4 10.10.10.254</font><br>
<font color="blue">Router(config-radius-server)#key MyTACACS+Password</font><br>

Now, add your newly created TACACS+ server to a AAA group of any name.<br><br>

<font color="blue">Router(config)#aaa group server radius MyTACACS+Group</font><br>
<font color="blue">Router(config-sg-radius)#server name SecureLoginTACACS+</font><br>

Last configure this newly created group to be used for AAA login authentication. 
If the TACACS+ server fails, the fallback to local authentication should be set.<br>
<font color="blue">Router(config)# aaa authentication login default group MyTACACS+Group local</font><br>


