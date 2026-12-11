<h3>System Boot</h3>


<img src="/DATA/TECH/redhat/boot/boot-phases.jpg"><br>


<h4>Passing Kernel Boot Arguments</h4>
If your server does not boot normally, the GRUB boot prompt offers a convenient
way to stop the boot procedure and pass specific options to the kernel while booting.
In this section, you learn how to access the boot prompt and how to pass specific
boot arguments to the kernel while booting.

<h4>Accessing the Boot Prompt</h4>
<p>When your server boots, you briefly see the GRUB 2 menu. Look fast because it
will only last for a few seconds. From this boot menu you can type <b>e</b> to enter a mode
where you can edit commands, or <b>c</b> to enter a full GRUB command prompt, as
shown in Figure 19.1 . To pass boot options to a starting kernel, use <b>e</b> .</p>


<p>After passing an e to the GRUB boot menu, you’ll see the interface that is in Figure
19.2 . From this interface, scroll down to locate the section that begins with linux16
/vmlinuz followed by a lot of arguments. This is the line that tells GRUB how to
start a kernel, and by default it looks like this:</p>

<p>linux16 /vmlinuz-0-rescue-5dea58df1a3b4cb5947ddb6c78a6773f
root=UUID=432d640e-3339-45fa-a66d-89da9c869550 ro rd.lvm.lv=centos/
swap vconsole.font=latarcyrheb-sun16 rd.lvm.lv=centos/root
crashkernel=auto vconsole.keymap=us rhgb quiet</p>

<p>To start, it is a good idea to remove the rhgb and quiet parts from this line; these
arguments hide boot messages for you, and typically you do want to see what is happening
while booting. In the next section you learn about some troubleshooting
options that you can enter from the GRUB boot prompt.</p>
From


<p>After entering the boot options you want to use, press Ctrl+X to start the kernel
with these options. Notice that these options are used one time only and are not
persistent. To make them persistent you must modify the contents of the <font color="blue">/etc/
default/grub</font> configuration file and use <font color="blue">grub2-mkconfig -o /boot/grub2/grub.cfg</font>
to apply the modification.</p>