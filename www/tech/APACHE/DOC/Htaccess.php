<pre>

AllowOverride All



[root@ip-172-31-37-139 pp.blog]# cat .htaccess
AuthType Basic
AuthName "Accès Restreint"
AuthUserFile /data/web/pp.blog/.htpasswd
Require valid-user


httpd tools


[root@ip-172-31-37-139 pp.blog]# htpasswd -c /data/web/pp.blog/.htpasswd david

[root@ip-172-31-37-139 pp.blog]# cat .htpasswd
david:$apr1$xkHx90pr$7iI.wGBJK.G9nOj1dEVE71


Test

</pre>