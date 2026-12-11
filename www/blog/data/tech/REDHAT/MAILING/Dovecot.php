<h3>Dovecot</h3>

Incoming mail server : POP ,IMAP<br><br>


Uses dovecot service<br><br>


<h4>Configuration Files</h4>

/etc/dovecot/dovecot.conf<br>
protocols = pop imap lmtp<br>

listen = *, ::<br>
* all ipv4 interfaces<br>
:: all ipv6 interfaces<br>

mail_location = maildir:~/Maildir server mail storage directory it must be the same specified in smtp server configuration<br><br>



/etc/dovecot/conf.d/10-auth.conf<br>
disable_plaintext_auth = no  activate  authentication<br>
auth_mechanism = plain login<br><br>




/etc/dovecot/conf.d/10-mail.conf<br>
mail location = maildir:~/Maildir<br>




<h4>Commands</h4>
<font color="blue">doveconf –n</font> show settings<br>
<font color="blue">postconf –a</font> verify if postfix consider dovecot. If yes you will see dovecot in result<br>



<h4>Console commands</h4>
<font color="blue">user username</font><br>
<font color="blue">pass password</font><br>
<font color="blue">list</font> show messages number<br>
<font color="blue">quit</font> quit console<br>
