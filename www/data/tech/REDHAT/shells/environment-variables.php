
<h3>Environment Variables</h3>


<b>Commands</b><br>
<font color="blue">[root@lab ~]# env</font> Display all Environment Variables<br>
<font color="blue">[root@lab ~]# echo $<i>var</i></font> show a variable<br>
<font color="blue">[root@lab ~]# <i>var</i> = "<i>value</i>" </font> create a local variable<br>
<font color="blue">[root@lab ~]# export <i>var</i> </font>add local variable in environment variables<br>
<font color="blue">[root@lab ~]# export <i>var</i> = "<i>value</i>" </font> add local variable in environment variables<br>
<font color="blue">[root@lab ~]# unset <i>var</i> </font> delete an environment variable<br><br>

NB: all modifications on environment variables are temporary<br><br>



<h4>Variables</h4>
<font color="green">PATH</font> scripts and binaries executables directories<br>
<font color="green">USER</font> Username<br>
<font color="green">LOGNAME</font> connected user<br>
<font color="green">PWD</font> current directory<br>
<font color="green">OLDPWD</font> last visited directory<br>
<font color="green">HOME</font> user personal directory<br>


<h4>Example</h4>
[root@redhat ~]# echo $PATH<br>
/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/root/bin<br>
[root@redhat ~]# export PATH="$PATH:/root/SCRIPTS"<br>
[root@redhat ~]# echo $PATH<br>
/usr/local/sbin:/usr/local/bin:/usr/sbin:/usr/bin:/root/bin:/root/SCRIPTS<br>
[root@redhat ~]# table<br>
Saisir la table que vous voulez:<br>
4<br>
TABLE DE MULTIPLICTION PAR 4<br>
4 x 0 = 0<br>
4 x 1 = 4<br>
4 x 2 = 8<br>
4 x 3 = 12<br>
4 x 4 = 16<br>
4 x 5 = 20<br>
4 x 6 = 24<br>
4 x 7 = 28<br>
4 x 8 = 32<br>
4 x 9 = 36<br>
4 x 10 = 40<br>
4 x 11 = 44<br>
4 x 12 = 48<br>


<p>Pour modifier de facon permanente le PATH relatif à un utilisateur il faudrait ajouter la commande export dans son fichier .bashrc</p>

Add this line in the file to use a specific directory as scripts or binary PATH <BR>
export PATH="$PATH: directory path" <BR> <BR>
