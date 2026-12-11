<h4>Introduction</h4>
<p>Since the earliest days of Linux, file permissions have been the standard method
of securing Linux systems. In some cases, file permissions are just not enough
for getting a secured server. Let’s take a look at an example:</p>

<p>One morning I found out that my server was hacked. An intruder had broken through
a bad script on my web server and had obtained shell access as the httpd user. Using this
file access, he managed to create thousands of little PHP scripts that were involved in a massive DDoS attack.</p>

<p>From a security perspective, it is interesting that nothing really was wrong with
the security settings on this server. All permissions were set in a decent way, and
the httpd user, like any other user on a Linux server, does have permissions to
create files in /var/tmp, as in /tmp. So, what would have been a good solution to prevent this kind of problem?</p>

<p>You could, of course, argue that the administrator of the web server should
have been doing a better job and should have been watching what the scripts
on the server were doing. But that is not how Linux servers are normally used.
The Linux server administrator does not know all the applications running on
his server, and the application administrator does not understand enough about
Linux to ensure that something like this can never happen.</p>


<p>Another solution is to apply further security measures. For instance, this specific
situation would have been prevented if the permission to run program files
from the /tmp and /var/tmp directory would have been taken away by using the
noexec mount option. But even if that would have worked for this specific situation,
it is not a good overall security solution that prevents applications from doing things they are not supposed to be doing.</p>


<p>That is why SELinux was invented. SELinux provides mandatory access control
to a Linux server, where every system call is denied unless it has been specifically
allowed. This chapter explains how to use SELinux to make sure that serious security incidents will never happen on your server.</p>