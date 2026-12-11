<h4>Boot files</h4>
<font color="blue">/boot/grub/grub.conf</font> contains installed OS list and their boot order<br>
Settings<br>
<font color="red">default=<i>n</i></font> by default start the system number n+1 <br>
<font color="red">timeout=<i>n</i> </font>seconds which permit to choose an option at boot<br>
<font color="red">hiddenmenu</font> hide OS menu<br>
<font color="red">splashimage grub <i>background picture</i></font><br>
<font color="red">title <i>OS name</i></font><br>
<font color="red">root boot <i>partition</i></font> exple (hd0 , 0) hd0 first hard disk 0 first partition<br><br>


<font color="blue">/etc/inittab</font> lists the default runlevel to boot into and the system initialization<br><br>