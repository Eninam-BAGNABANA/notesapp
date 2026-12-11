<h3>SELinux Running Modes</h3>
<font color="blue">Enforcing</font> active mode avec les règles en vigueur<br>
<font color="blue">Permissive</font> active mode mais les règles ne sont pas en vigueur<br>
<font color="blue">Disabled</font> desactive le mode<br>


<h4>Commands</h4>

<font color="blue">[root@lab ~]# getenforce</font> show mode<br>
<font color="blue">[root@lab ~]# sestatus</font> show mode with detailed infos. show SELinux status<br>
<font color="blue">[root@lab ~]# sestatus -v</font>  shows detailed information about the current status of SELinux on a server<br>
<font color="blue">[root@lab ~]# setenforce permissive</font> puts SELinux in permissive mode<br>
<font color="blue">[root@lab ~]# setenforce enforcing</font> puts SELinux in enforcing mode<br>
<font color="blue">[root@lab ~]# setenforce 0</font> puts SELinux in permissive mode<br>
<font color="blue">[root@lab ~]# setenforce 1</font> puts SELinux in enforcing mode.<br>