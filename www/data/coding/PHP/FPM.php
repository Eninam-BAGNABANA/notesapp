FPM (FastCGI Process Manager) is a primary PHP FastCGI implementation containing some features (mostly) useful for heavy-loaded sites.

These features include:

<ul>

<li>advanced process management with graceful stop/start;

<li>pools that give ability to start workers with different uid/gid/chroot/environment, listening on different ports and using different php.ini (replaces safe_mode);

<li>configurable stdout and stderr logging;

<li>emergency restart in case of accidental opcode cache destruction;

<li>accelerated upload support;

<li>"slowlog" - logging scripts (not just their names, but their PHP backtraces too, using ptrace and similar things to read remote process' execute_data) that are executed unusually slow;

<li>fastcgi_finish_request() - special function to finish request and flush all data while continuing to do something time-consuming (video converting, stats processing etc.);

<li>dynamic/ondemand/static child spawning;

<li>basic and extended status info (similar to Apache mod_status) with various formats like json, xml and openmetrics supported;

<li>php.ini-based config file.

</ul>

<h4>Installation on Redhat, CentOS</h4>

To install PHP-FPM on a CentOS server, you can use the following steps:<br><br>

Update the system packages:
sudo yum update<br>


Install the PHP-FPM package:<br>
<font color="blue">[root@redhat ~]#sudo yum install php-fpm</font><br><br>


Start the PHP-FPM service:<br>
<font color="blue">[root@redhat ~]#sudo systemctl start php-fpm.service</font><br><br>


Enable the PHP-FPM service to start at boot:<br>
<font color="blue">[root@redhat ~]# systemctl enable php-fpm.service</font><br><br>


To verify that PHP-FPM is running, you can run the following command:<br>
<font color="blue">[root@redhat ~]# sudo systemctl status php-fpm.service</font><br><br>



Once you have verified that PHP-FPM is running, you can start using it to serve your PHP applications.

Note: If you are using a web server such as Nginx or Apache, you will need to configure your web server to use PHP-FPM. 