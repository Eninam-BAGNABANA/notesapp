<h3>Kernel</h3>



<font color="blue">[root@redhat ~]# dmesg</font> :In the dmesg output, all kernel-related messages are shown. <br><br>


<h4>Modules</h4>
<font color="blue">[root@lab ~]# lsmod</font>	Lists currently loaded kernel modules<br>
<font color="blue">[root@lab ~]# modinfo <i>Module-Name</i></font>	Displays information about kernel modules<br>
<font color="blue">[root@lab ~]# modprobe</font>	Loads kernel modules, including all of their dependencies<br>
<font color="blue">[root@lab ~]# modprobe -r</font>	Unloads kernel modules, considering kernel module dependencies<br>
