<h3>GRUB 2</h3>

There are also a few changes to the commands used in GRUB2.


 <p>The configuration process for GRUB2 is also somewhat different. Although GRUB2 uses the  /boot/grub/grub.cfg file as the configuration file, you should never modify that fi le. Instead, there are separate confi guration files stored in the  /etc/grub.d folder. This allows you (or the system) to create individual confi guration fi les for each boot option installed on your system (for example, one confi guration fi le for booting Linux and another for booting Windows).</p> 

<p>For global commands, the  /etc/default/grub confi guration fi le is used. Typically, you should not modify this fi le either, but again use the confi guration fi les in the  /etc/grub.d/ directory. The format for some of the global commands has changed from the GRUB Legacy commands, such as  GRUB_TIMEOUT instead of just  timeout . </p>

<p>Most Linux distributions generate a new  grub.cfg confi guration fi le automatically after certain events, such as when upgrading the kernel. Usually, the distribution will keep a boot menu option pointing to the old kernel fi le, which is handy just in case the new one fails. </p>


<h4>Installing GRUB2 </h4>

Unlike with GRUB Legacy, you don’t need to install GRUB2. All you need to do is to rebuild the main installation fi le. This is done by running either the  grub-mkconfi g or grub2-mkconfi g program. They are essentially equivalent programs but may not both be installed on your system. 
 The  grub2-mkconfig program reads confi guration files stored in the  /etc/grub.d folder and assembles the commands into the single  grub.cfg confi guration fi le. 
 You can update the confi guration fi le manually by using super user privileges and running the  grub2-mkconfig command: <br>

 <font color="blue">[root@linux ~]# grub2-mkconfig > /boot/grub2/grub.cfg</font><br><br>
 
 <p>Notice that you must either redirect the output of the  grub2-mkconfig program to the grub.cfg confi guration fi le or use the  –o (or  --output= ) option to specify the output file. By default, the  grub2-mkconfig program just outputs the new confi guration fi le commands to standard output. </p>


 <p>To further add to your GRUB installation choices, Ubuntu has the  updategrub utility. This program issues the command  grub-mkconfig -o /boot/ grub/grub.cfg for you. It’s always nice to save a few keystrokes. </p>



 <p>Changing the kernel parameters is not usually required, but it can be useful to detect and solve
operating system related problems. Kernel parameters must be added to the file /etc/default/grub
in the line GRUB_CMDLINE_LINUX to make them persistent across reboots. A new configuration file for
the bootloader must be generated every time /etc/default/grub changes, which is accomplished by
the command grub-mkconfig -o /boot/grub/grub.cfg. Once the operating system is running, the
kernel parameters used for loading the current session are available for reading in the file
/proc/cmdline.</p>