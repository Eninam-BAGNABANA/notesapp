<h3>Virtual Hosts</h3>

<p>Many companies host more than one website. Fortunately, it is not necessary to install a new Apache server for every website that you want to run. Apache can be configured to work with virtual hosts. A virtual host is a distinct Apache configuration file or section that is created for a unique hostname. </p>

When working with virtual hosts, the procedure to access the host is roughly like the following:<br><br>
<font color="blue">

1.	The client starts a session to a specific virtual host, normally by starting a browser and entering the URL to the website the client wants to use.<br><br>
2.	DNS helps resolve the IP address of the virtual host, which is the IP address of the Apache server that can host different virtual hosts.<br><br>
3.	The Apache process receives requests for all the virtual hosts it is hosting.<br><br>
4.	The Apache process reads the HTTP header of each request to analyze which virtual host this request needs to be forwarded to.<br><br>
5.	Apache reads the specific virtual host configuration file to find which document root is used by this specific virtual host.<br><br>
6.	The request is forwarded to the appropriate contents file in that specific document root.<br><br>
</font>

When working with virtual hosts, there are a few things to be aware of:<br><br>

<p>If your Apache server is configured for virtual hosts, all servers it is hosting should be handled by virtual hosts. To create a catch-all entry for all HTTP requests that are directed to this host but that do not have a specific virtual host file, you can create a virtual host for _default_:80. If you don’t do that, packages that successfully arrive on your server via DNS name resolution but don’t find a matching virtual host are sent to the virtual host whose configuration the Apache process finds first. That leads to unpredicted results.</p>

<font color="red">Name-based virtual hosting</font> is the most common solution. In this solution, virtual hosts use different names but the same IP address.<br><br>

<font color="red">IP-based virtual hosts</font> are less common but are required if the name of a web server must be resolved to a unique IP address. IP-based virtual hosts do require several IP addresses on the same machine and are common in configurations where the Apache server uses TLS to secure connections.<br><br>



<h4>Vhost Configuration</h4>
&lt;VirtualHost *:80>
# COMMENTS<br>
DocumentRoot C:\DAVID\WEB<br>
ServerName www.test.dav<br>
ServerAlias web.test.dav # Other name which can be used to access web site<br><br>
 
 &lt;Directory "C:/DAVID/WEB"><br>
        AllowOverride All<br>
        Require all granted<br>
 &lt;/Directory><br><br>

&lt;/VirtualHost>

