<h3>Redirection</h3>

Check if "rewrite_module" module is intalled and loaded<br><br>

<b>http to https</b>
<pre>
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</pre>