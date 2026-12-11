<h3>pipes</h3>

<p>Piping is used to send the result of a command to another command</p>

<font color="blue"><i>command1</i> | <i>command2</i></font> redirect command1 output to command2 input<br>
<font color="blue"><i>command1</i> || <i>command2</i></font> command1 runs; in error case command2 runs<br>
<font color="blue"><i>command1</i> && <i>command2</i></font> command2 runs only if command1 runs correctly<br><br><br>


<fieldset><legend><font color="red">Examples</font></legend>
[user1@redhat ~]$ head /etc/passwd | nl<br><br>
[user1@redhat ~]$ head /etc/password || echo "Ce Fichier n'existe pas"<br>
[user1@redhat ~]$ head /etc/passwd || echo "Ce Fichier n'existe pas"<br><br>
</fieldset>