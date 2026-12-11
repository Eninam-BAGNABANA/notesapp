<h3>Linux Shells</h3>


<p>The shell is a special interactive
utility that allows users to run programs, manage files,
supervise processes, and so on. The shell provides a prompt at which you can enter textbased
commands. These commands are actually programs.</p>

<p>The shell to be used for entering commands is configured for each individual user, and Linux provides a range of available shells. A complete shell list would be quite long, but the following shells are among the more common choices:</p>

<font color="green">
<ul>
<li>

<details><summary><b>The GNU Bourne Again Shell (bash)</b></summary>
	<p><font color="black">The GNU Bourne Again Shell (bash) is based on the earlier Bourne shell for Unix but extends it in several ways. In Linux, bash is the most common default shell for user accounts, and it’s the one emphasized in this book and on the exam.</font></p>
</details>


<li>
<details><summary><b>The Debian Almquist shell (Dash)</b></summary>
<font color="black"><p>The Debian Almquist shell (Dash) was originally released in 2002. This smaller
shell does not allow command-line editing or command history ,
but it does provide faster shell program (also called a script) execution.</p></font>	
</details>



<li>

<details><summary><b>The Bourne shell (sh)</b></summary>
<font color="black"><p>The Bourne shell upon which bash is based goes by the name sh. It’s not often used in
Linux and the sh command is often a pointer to the bash shell or other shells.</p></font>	
</details>


<li>


<details><summary><b>C shell (csh)</b></summary>
<font color="black"><p>The original C shell isn’t used much on Linux, but if a user is familiar with csh, tcsh makes a good substitute.</p></font>	
</details>


<li><details><summary><b>TENEX C shell (tcsh)</b></summary>
<font color="black"><p><font color="blue">tcsh</font> This shell is based on the earlier C shell (csh). It’s a fairly popular shell in some
circles, but no major Linux distributions make it the default shell. Although it’s similar to bash in many respects, some operational details differ. For instance, you don’t assign environment variables the same way in tcsh as in bash.</p>

<p>Originally released in 1981, the TENEX C shell is an upgraded version of the C
Shell. It added command completion, which was a nice feature in the TENEX operating
system. In addition, tcsh incorporates elements from the C programming language into shell scripts.</p>

</font>	
</details>

<li>

<details><summary><b>The Korn shell (ksh)</b></summary>
<font color="black"><p><font color="blue">ksh</font> The Korn shell (ksh) was designed to take the best features of the Bourne shell and the C shell and extend them. It has a small but dedicated following among Linux users.</p>

<p>KornShell The KornShell was initially released in 1983 but was proprietary software until
2000. It was invented by David Korn of Bell Labs. It is a programming shell compatible
with the Bourne shell but supports advanced programming features, such as those available
in the C programming languages.</p></font>	
</details>


<li> 

<details><summary><b>The Z shell (zsh)</b></summary>
<font color="black"><p> The Z shell (zsh) takes shell evolution further than the Korn shell, incorporating features from earlier shells and adding still more.</p>

<p>The Z shell was first released in 1990. This advanced shell incorporates features
from Bash, tcsh, and KornShell. Advanced programming features, shared history files, and
themed prompts are a few of the extended Bourne shell components it provides.</p></font>	
</details>

</ul></font>





Display your current shell<br>
<text ID="cmd">  [user1@redhat ~]$ echo $SHELL</text>
