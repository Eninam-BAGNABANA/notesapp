

<h4>Sending an e-mail directly from an SMTP Server CLI</h4>

<font color="blue">telnet localhost 25</font><br>
Connected to smtp.via.ecp.fr.<br>
220 sulfura.via.ecp.fr ESMTP Postfix<br><br>

<font color="blue">HELO ipnet.tg</font><br>
250 sulfura.via.ecp.fr<br><br>

<font color="blue">MAIL FROM: root@ipnet.tg</font><br>
250 2.1.0 Ok<br><br>

<font color="blue">RCPT TO: ipnet@ipnet.tg</font><br>
250 2.1.5 Ok<br><br>

<font color="blue">DATA</font><br>
354 End data with <CR><LF>.<CR><LF><br>
<font color="red">Hello, World !<br>
Ceci est un mail de test.</font><br>
<font color="blue">.</font><br>
250 2.0.0 Ok: queued as 6FEE36C37B<br><br>

<font color="blue">quit</font><br>
221 2.0.0 Bye<br>



