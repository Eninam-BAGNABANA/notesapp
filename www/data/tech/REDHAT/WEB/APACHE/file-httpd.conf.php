/etc/httpd/conf/httpd.conf<br><br>

<font color="blue"># COMMENTS</font><br><br>
<font color="blue">ServerRoot "/etc/httpd"</font>   # The top of the directory tree under which the server's configuration, error, and log files are kept.<br><br>
<font color="blue">Listen 80</font><br><br>
<font color="blue">Listen 12.34.56.78:80</font> # prevent Apache from glomming onto all bound IP addresses.<br><br>
<font color="blue">ServerAdmin root@localhost</font><br><br>
<font color="blue">DocumentRoot "/var/www/html"</font> The directory out of which you will serve your  documents.<br><br>
