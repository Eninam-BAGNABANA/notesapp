<h3>Postfix</h3>

<p>Postfix is an MTA and handles the delivery of messages between servers and locally within a system. It does not handle any POP or IMAP communications.</p>



master
The master daemon is the brain of the Postfix mail system.
It spawns all other daemons.


smtpd : The smtpd daemon (server) handles incoming connections.<br><br>
smtp: The smtp client handles outgoing connections.<br><br>
qmgr: The qmgr-Daemon is the heart of the Postfix mail system.
It processes and controls all messages in the mail queues.<br><br>
local: The local program is Postfix’ own local delivery agent. It
stores messages in mailboxes.<br><br>


<h4>Configuration Files</h4>

La configuration de postfix est centralisée dans deux fichiers dans
/etc/postfix : main.cf et master.cf<br><br>

<font color="red">/etc/postfix/main.cf</font> : configuration des options de Postfix : mails à accepter, à refuser ou à jeter (spam) et où acheminer ceux qui restent.<a target="_blank" href="index.php?fdoc=/DATA/OS/REDHAT/servers/POSTFIX/file-main.cf"> [+]</a><br><br>


<font color="red">/etc/postfix/master.cf</font> règle les différents processus postfix et leurs droits.<br><br>

A chaque changement des fichiers main.cf ou master.cf, lancez la commande suivante en tant que root pour prendre en considération ces changements :<br>
# postfix reload<br><br>


<font color="red">/etc/postfix</font> : Configuration files and lookup tables<br>
<font color="red">/usr/libexec/postfix</font>: Postfix daemons<br>
<font color="red">/var/spool/postfix</font> :Queue files<br>
<font color="red">/usr/sbin</font> :Postfix commands<br>



