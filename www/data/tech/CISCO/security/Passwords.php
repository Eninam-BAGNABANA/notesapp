
<h3>Passwords and Encryption</h3>

<font color="blue">Router(config-line)# password <i>password</i> </font>(console or vty mode)<br><br> 
<font color="blue">Router(config)# enable password <i>password</i> </font>(global)<br><br> 
<font color="blue">Router(config)# enable password 7 <i>password</i> </font>(global) : crypter les mots de passe avec l’algorithme de niveau7<br><br>



<font color="blue">Router(config)# service password-encryption</font> This command encrypts passwords that are normally held as clear text
<br><br> 


<p>The Cisco enable secret command protects the password value by never even storing the clear-text password in the configuration.
First, by default, IOS uses a hash function called Message Digest 5 (MD5) to store an alternative value in the configuration, rather than the clear-text password. Think of MD5 as a rather complex mathematical formula. In addition, this formula is chosen so that even if you know the exact result of the formula—that is, the result after feeding the clear-text password through the formula as input—it is computationally difficult to compute the original clear-text password.</p>  

<font color="blue">Router(config)# enable secret <i>password</i> </font><br><br>

<p><font color="red">Step 1.</font> IOS computes the MD5 hash of the password in the enable secret command and stores the hash of the password in the configuration.

<p><font color="red">Step 2.</font> When the user types the enable command to reach enable mode, a password that needs to be checked against that configuration command, IOS hashes the clear-text password as typed by the user.</p>

<p><font color="red">Step 3.</font> IOS compares the two hashed values: if they are the same, the user-typed password must be the same as the configured password.</p>


<hr>
 
<font color="red">Router(config)# </font><font color="blue">security authentication failure rate log</font> : syslog généré au bout de 3 tentatives de connexion sans succès<br><br>
<font color="red">Router(config)# </font><font color="blue">security password min-length <i>n</i></font> : taille minimale d’un password a n<br><br>
