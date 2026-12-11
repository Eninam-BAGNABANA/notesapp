<h3>UMASK</h3>

The setting which determines what permissions are applied to a newly created file or directory <BR>
is called a umask and is configured in the <font color="red">/etc/.bashrc</font> file<BR><BR>


<h4>Displaying umask</h4>
<font color="blue">[root@lab ~]# umask</font> Display umask value<BR>
by default <BR>
umask=002 for users<BR>
umask=022 for root<BR><BR>


<font color="blue">[root@lab ~]# umask</font><br>
0002<br><br>

A breakdown of the output:<br>
•	The first 0 indicates that the umask is given as an octal number.<br>
•	The second 0 indicates which permissions to subtract from the default user owner's permissions.<br>
•	The third 0 indicates which permissions to subtract from the default group owner's permissions.<br>
•	The last number 2 indicates which permissions to subtract from the default other's permissions.<br>



<h4>Default Permissions Determination</h4>


We can determine directories and files default permissions using umask value<BR><BR>

<b>Method 1</b><BR>

777 - <i>umask</i> = <i>abc</i> directories default access rights<BR>
<i>abc</i> - <i>klm</i> = <i>xyz</i> files default  access rights<BR><BR>

k =1 si a est impair et k= 0 si a est pair<BR>
l =1 si b est impair et l= 0 si b est pair<BR>
m =1 si c est impair et l= 0 si c est pair<BR><BR>

NB:Plus precisement on retire les permissions x sur les permissions des repertoires pour trouver les permissions des fichiers<BR><BR>


<font color="blue">Example</font><BR>
777 – 002 = 775 – 111 = 664<BR>
775= directories default access rights<BR>
664= files default  access rights<BR><BR>





<table>
  <tr>   	<td> <img  src="/DATA/OS/REDHAT/Files/Umask-01.png"> </td> </tr>
  	<tr><td> <img  src="/DATA/OS/REDHAT/Files/Umask-02.png"> </td>  </tr>
</table>

<h4>Modify umask</h4>

<font color="blue">[user1@lab ~]# umask <i>value</i> </font> change temporary umask value

Insert command in .bashrc file for permanent Modification
