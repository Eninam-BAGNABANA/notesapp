<h3>SELinux Context label</h3>



<h4>Context Settings and the Policy</h4>
<p>Context settings are an important part of SELinux operations. The context is a label that can be applied to different elements:</p>

■ Files and directories<br>
■ Ports<br>
■ Processes<br>
■ Users<br>


<p>Context labels define the nature of the item, and SELinux rules are created to match
context labels of source objects to the context labels of target objects. So, setting
correct context labels is a very important skill for system administrators.</p>


<h4>Monitoring Current Context Labels</h4>
To see current context settings on these objects, many commands offer support for the -Z option.<br><br>

<font color="blue">[root@lab ~]# ls -Z</font> shows context settings for some directories in the / file system. <br><br>


Other commands also support the -Z option to show
current context label settings. Some examples are <br><br>

<font color="blue">[root@lab ~]# ps Zaux</font> , which shows a list of all processes, including their context label, or <br><br>
<font color="blue">[root@lab ~]# netstat -Ztulpen</font> , which shows all network ports and the current context label associated with each port.<br><br>


<h4>Commands</h4>

<font color="blue">[root@lab ~]# ls –Z <i>directory</i></font> display contents with SELinux context label<br>
<font color="blue">[root@lab ~]# id –Z</font> user security context label <br>
<font color="blue">[root@lab ~]# ps –Z</font> process context label <br>



<h4>Label Parts</h4>
Every context label always consists of three different parts:

<p>■ <font color="red">User:</font> The user can be recognized by <b>_u</b> in the context label; it is set to
system_u on most directories. SELinux users are not the same
as Linux users, and they are not important on the RHCSA or RHCE exams.</p>

<p>■ <font color="red">Role:</font> The role can be recognized by <b>_r</b> in the context label. 
most objects are labeled with the object_r role. In advanced SELinux management,
specific SELinux users can be assigned permissions to specific SELinux
roles. For the RHCSA and RHCE exams, you do not have to know how to configure these.</p>

<p>■ <font color="red">Type:</font> The type context can be recognized by <b>_t</b> in the context label.  you can see that a wide variety of context types is applied to the
directories in the / file system. Make sure that you know how to work with context types, because they are what it is all about on the exams.</p>

