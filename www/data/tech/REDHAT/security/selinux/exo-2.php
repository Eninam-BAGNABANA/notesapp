<h3>Exercise 21.2 Setting a Context Label on a Nondefault Apache Document Root</h3>

1. Open a root shell and type yum install httpd elinks –y .<br><br>
2. Still from the root shell, type mkdir /web .<br><br>
3. Type vim /web/index.html and put the following contents in the file:
welcome to my web server .<br><br>
4. Type vim /etc/httpd/conf/httpd.conf to open the Apache configuration file
and find the DocumentRoot parameter. Change it so that it reads
DocumentRoot “/web” .<br><br>

5. In the same httpd.conf configuration file, add the following section:<br>
<b><</b>Directory "/web"><br>
AllowOverride None<br>
Require all granted<br>
<b><</b>/Directory><br><br>

6. Type systemctl restart httpd; systemctl enable httpd to start and enable the
httpd service.<br><br>

7. Type elinks http://localhost . You’ll see the default Red Hat web page and not
the contents of the index.html file you have just created.<br><br>

8. Type setenforce 0 to switch SELinux to permissive mode.<br><br>

9. Repeat Step 7. You’ll now get access to your custom web page, which proves
that SELinux was doing something to block access.<br><br>

10. Type semanage fcontext -a -t httpd_sys_content_t "/web(/.*)?" to apply the
new context label to /web.<br><br>

11. Type restorecon -R -v /web . The -v (verbose) option ensures that you see
what is happening and that you will see the new context being applied to /web.<br><br>

12. Set SELinux back in enforcing mode, using setenforce 1 .<br><br>

13. Type elinks http://localhost . You’ll now get access to your custom web page.<br><br>