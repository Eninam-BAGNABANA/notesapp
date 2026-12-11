

<b>Step 1 — Adding the EPEL Software Repository</b><br><br>

<text ID="cmd">[root@redhat ~]# yum install epel-release</text><br><br><br>

<b>Step 2 — Installing Nginx</b><br><br>

<text ID="cmd">[root@redhat ~]# yum install nginx</text><br><br>

<b>Step 3 — Starting Nginx</b><br><br>
<text ID="cmd">
[root@redhat ~]# systemctl start nginx<br><br>

[root@redhat ~]# systemctl status nginx<br><br>
</text>



<b>Step 4 — Exploring and Configuring Nginx</b><br><br>
<pre>
If you want to start serving your own pages or application through Nginx, you will want to know the locations of 
the Nginx configuration files and default server root directory.

Default Server Root
The default server root directory is /usr/share/nginx/html. Files that are placed in there will be served on your web server. 
This location is specified in the default server block configuration file that ships with Nginx, which is located at /etc/nginx/conf.d/default.conf.

Server Block Configuration
Any additional server blocks, known as Virtual Hosts in Apache, can be added by creating new configuration files in /etc/nginx/conf.d. 
Files that end with .conf in that directory will be loaded when Nginx is started.


Nginx Global Configuration
The main Nginx configuration file is located at /etc/nginx/nginx.conf. This is where you can change settings 
like the user that runs the Nginx daemon processes, and the number of worker processes that get spawned when Nginx is running, among other things.
</pre>