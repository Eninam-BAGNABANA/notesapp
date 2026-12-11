<h3>Libraries</h3>

In managing your system’s applications, you need to understand libraries and, more specifically, shared libraries. 


<p>A system  library is a collection of items, such as program functions.  Functions are selfcontained code modules that perform a specific task within an application, such as opening and reading a data file. </p>


<p>The benefit of splitting functions into separate library files is that multiple applications that use the same functions can share the same library files. These files full of functions make it easier to distribute applications, but also make it more complicated to keep track of what library files are installed with which applications. </p>

Linux supports two different flavors of libraries. 

<p>■ <font color="red">Static libraries (also called  statically linked libraries )</font> that are copied into an application when it is compiled. </p>

<p>■ <font color="red">Shared libraries (also called  dynamic libraries )</font> where the library functions are copied into memory and bound to the application when the program is launched. This is called loading a library . </p>


On Linux, like application packages, library files have naming conventions. A shared library file employs the following filename format:<br> 
lib LIBRARYNAME .so. VERSION <br><br>

<h4>Locating Library Files</h4>

 When a program is using a shared function, the system will search for the function’s library file in a specific order; looking in directories stored within the 

<ol>
<li><font color="blue">LD_LIBRARY_PATH</font> environment variable
<li><font color="blue">Program’s  PATH</font> environment variable
<li><font color="blue">/etc/ld.so.conf.d/</font> folder 
<li><font color="blue">/etc/ld.so.conf</font> file
<li><font color="blue">/lib*/</font> 	 and  <font color="blue">/usr/lib*/</font> folders
</ol>


<p>Be aware that the order of #3 and #4 may be flip-flopped on your system. This is because the  /etc/ld.so.conf file loads configuration fi les from the  /etc/ld.so.conf.d/ folder. An example of this file from a CentOS distro is shown (along with files residing in the  /etc/ld.so.conf.d directory)</p>
 
Displaying the  /etc/ld.so.conf file contents on CentOS <br><br>
 
 $  cat /etc/ld.so.conf <br>
 include ld.so.conf.d/*.conf <br>
 $ <br><br>

 $  ls -1 /etc/ld.so.conf.d/<br>  dyninst-x86_64.conf  kernel-3.10.0-862.9.1.el7.x86_64.conf  kernel-3.10.0-862.el7.x86_64.conf  kernel-3.10.0-957.10.1.el7.x86_64.conf  libiscsi-x86_64.conf 
 mariadb-x86_64.conf <br>
 $  <br>
 
 <p>If another library is located in the  /etc/ld.so.conf fi le and it is listed above the  include operation, then the system will search that library directory before the fi les in the  /etc/ld.so.conf.d/ folder. This is something to keep in mind if you are troubleshooting library problems. </p>



 <p>It is important to know that the  /lib*/ folders, such as  /lib/ and  /lib64/ , are for libraries needed by system utilities that reside in the  /bin/ and  / sbin/ directories, whereas the  /usr/lib*/ folders, such as  /usr/lib/ and /usr/lib64/ , are for libraries needed by additional software, such as database utilities like MariaDB.</p>


<p>If you peer inside one of the files within the  /etc/ld.so.conf.d/ folder, you’ll find that it contains a shared library directory name. Within that particular directory are the shared library files needed by an application.</p>

Looking at the /etc/ld.so.conf.d/ file contents on CentOS<br><br>
$ cat /etc/ld.so.conf.d/mariadb-x86_64.conf <br>
/usr/lib64/mysql<br>
$<br>
$ ls /usr/lib64/mysql <br>
libmysqlclient.so.18  libmysqlclient.so.18.0.0  plugin $<br>


<h4>Loading Dynamically</h4>

<p>When a program is started, the dynamic linker (also called the dynamic linker/loader) is responsible for finding the program’s needed library functions. After they are located, the dynamic linker will copy them into memory and bind them to the program.</p>

<p>Historically, the dynamic linker executable has a name like ld.so and ld-linux.so*, but its actual name and location on your Linux distribution may vary. You can employ the locate utility  to find its actual name and location, as shown snipped on a CentOS distribution.</p>

Locating the dynamic linker executable on CentOS<br><br>

$ locate ld-linux<br>
/usr/lib64/ld-linux-x86-64.so.2<br>
/usr/share/man/man8/ld-linux.8.gz<br>
/usr/share/man/man8/ld-linux.so.8.gz<br>
$<br>

<p>When you’ve located the dynamic linker utility, you can try it out by using it to manually load a program and its libraries (it will run the program as well). An example of this on a CentOS distribution and employing the echo utility.</p>

Loading and running the echo command with the dynamic linker utility<br><br>

$ /usr/lib64/ld-linux-x86-64.so.2 /usr/bin/echo "Hello World"<br>
Hello World<br>
$<br>

<p>Unfortunately you cannot see all the shared libraries the dynamic linker loaded when it initiated the echo utility. However, if desired, you can use the ldd command to view a program’s needed libraries.</p>

<img src="/DATA/OS/LINUX/Packages/ldd-01.png">