<h4>Requirements</h4>
<ul>
	<li>Your site Certificate and Key
	<li>Certification Authority Certificate (CA)
	<li>Certification Authority Authority Certificate
</ul>

<hr>
Install ssl Module and openssl Tool : <text ID="cmd">[root@redhat ~]# yum install mod_ssl openssl </text><br><br>

Generate auto-signed Certificate :<br>

<text ID="cmd">[root@redhat ~]# openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout <text ID="var1">private_key.key</text> -out <text ID="var1">certificate.crt</text></text><br><br>

<text ID="cmd">[root@redhat ~]#  openssl req -x509 -nodes -days 365 -newkey rsa:2048 -keyout /etc/pki/tls/private/apache.key -out /etc/pki/tls/certs/apache.crt</text><br><br>


Use Certification Authority (CA) Certificate
<ol>
<li>Generate your csr file and Private key
<li>Send your csr file to CA
<li>Receive crt file from CA
</ol>
  