<h1>Chapter 04 Creating, Viewing, and Editing Text Files </h1>

<hr><h2>Sommaire</h2>
<font color="green">
<ul>
<li>Creating Files<a href="#1"><img src="/view/pics/eye.jpg"></a>
<li>Viewing Files<a href="#2"><img src="/view/pics/eye.jpg"></a>
<li>Pipes & Redirections<a href="#3"><img src="/view/pics/eye.jpg"></a>
<li>Editing Files<a href="#4"><img src="/view/pics/eye.jpg"></a>
</ul>
</font>


<h2 id="1"></h2><hr>
Creating Files
Touch command

<h2 id="2"></h2><hr>
<h3>Viewing Files</h3>
Cat command
Les filtres
Les filtres sont des outils qui permettent d’afficher le contenu les fichiers en filtrant les infos qu’on désire

Viewing Files

<?php include($fsrootnotes."redhat/files/filters.php"); ?>


<h2 id="3"></h2><hr>
<h3>Pipes & Redirections</h3>
Piping is used to send the result of a command to another command
redirection sends the output of a command to a file. This file doesn’t necessarily need to be a regular file, but it can also be a device file

[root@redhat ~]# cat /home 2> red2
[root@redhat ~]# cat /home 2>> red2


<?php include($fsrootnotes."redhat/shells/pipes.php"); ?>


<h2 id="4"></h2><hr>
<?php  include ($rhroot."files/files-editors.php");  ?>
<?php include($fsrootnotes."redhat/files/vim.php"); ?>



