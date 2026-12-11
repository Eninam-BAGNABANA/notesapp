<h3>Configure une redirection de http vers https</h3>

<ol>
	 <li><font color="blue"><b> Vérifier si le module "rewrite_module" est bien installé et chargé</b></font>

<pre>
[root@ip-172-31-37-139 httpd]# httpd -M | grep rewrite
 rewrite_module (shared)
</pre><br><br>
	
	<li> <font color="blue"><b>Configurer la redirection dans la configuration de votre vhost</b></font>

<pre>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</pre><br><br>

    <li> <font color="blue"><b>Redémarrer votre service httpd</b></font><br><br>

<text ID="cmd">  [root@ip-172-31-37-139 blog]# systemctl restart httpd</text>
    	<br><br>

    <li> <font color="blue"><b>Vérifier la redirection. Indices code 301 et le paramètre Location</b></font>



<?php
echo "<pre>" . htmlspecialchars(file_get_contents("doc/curl.dav")) . "</pre>";
?>


</ol>