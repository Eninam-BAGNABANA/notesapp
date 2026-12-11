<h3>Attributes</h3>

<font color="blue">[root@redhat ~]# lsattr file</font> show file attributes<br>

<font color="blue">[root@redhat ~]# chattr <i>+ or -</i> <i>Attributes</i> <i>filename</i></font><br>

<h4>Options</h4>
+ add  - remove<br>
a deny file deleting permit adding<br>
d deactivate backup of file with dump command<br>
u deny file deleting<br>
i deny deleting and modification (same for root)<br><br>


<font color="red">Example</font><br><br>

[root@redhat DATA]# lsattr file<br>
[root@redhat DATA]# chattr +a file<br>
[root@redhat DATA]# lsattr file<br>
[root@redhat DATA]# rm -f file<br>
