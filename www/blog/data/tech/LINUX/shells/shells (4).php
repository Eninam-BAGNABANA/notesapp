<h3>Linux Shells</h3>

Le shell est l'environnement qui permet à l'utilisateur d'interagir avec le système

<p>The shell to be used for entering commands is configured for each individual user, and Linux provides a range of available shells. A complete shell list would be quite long, but the following shells are among the more common choices:</p>

<font color="green">
<ul>
<li>The GNU Bourne Again Shell (bash)
<li>The Debian Almquist shell (Dash)
<li>The Bourne shell (sh)
<li>C shell (csh)
<li>The Korn shell (ksh)
<li>The Z shell (zsh) 
</ul></font>


<p><font color="blue">bash</font> The GNU Bourne Again Shell (bash) is based on the earlier Bourne shell for Unix but extends it in several ways. In Linux, bash is the most common default shell for user accounts, and it’s the one emphasized in this book and on the exam.</p>



<p><font color="blue">Dash</font> The Debian Almquist shell (Dash) was originally released in 2002. This smaller
shell does not allow command-line editing or command history ,
but it does provide faster shell program (also called a script) execution.</p>


<p><font color="blue">sh</font> The Bourne shell upon which bash is based goes by the name sh. It’s not often used in
Linux and the sh command is often a pointer to the bash shell or other shells.</p>


<p><font color="blue">tcsh</font> This shell is based on the earlier C shell (csh). It’s a fairly popular shell in some
circles, but no major Linux distributions make it the default shell. Although it’s similar to bash in many respects, some operational details differ. For instance, you don’t assign environment variables the same way in tcsh as in bash.</p>

<p>Originally released in 1981, the TENEX C shell is an upgraded version of the C
Shell. It added command completion, which was a nice feature in the TENEX operating
system. In addition, tcsh incorporates elements from the C programming language into shell scripts.</p>



<p><font color="blue">csh</font> The original C shell isn’t used much on Linux, but if a user is familiar with csh, tcsh makes a good substitute.</p>


<p><font color="blue">ksh</font> The Korn shell (ksh) was designed to take the best features of the Bourne shell and the C shell and extend them. It has a small but dedicated following among Linux users.</p>

<p>KornShell The KornShell was initially released in 1983 but was proprietary software until
2000. It was invented by David Korn of Bell Labs. It is a programming shell compatible
with the Bourne shell but supports advanced programming features, such as those available
in the C programming languages.</p>

<p><font color="blue">zsh</font> The Z shell (zsh) takes shell evolution further than the Korn shell, incorporating features from earlier shells and adding still more.</p>

<p>The Z shell was first released in 1990. This advanced shell incorporates features
from Bash, tcsh, and KornShell. Advanced programming features, shared history files, and
themed prompts are a few of the extended Bourne shell components it provides.</p>



<h4>Default Shell</h4>
<p>Be aware that there are two types of default shells. </p>

<p><b>The default interactive</b> shell is the
shell program a user uses to enter commands, run programs from the command line,
run shell scripts, and so on.</p>

<p>The other default shell type is a <b>default system shell</b>. The
default system shell is used by the Linux system to run system shell scripts, typically at startup.</p>


<p>The file /bin/sh is a pointer to the system’s default system shell—normally /bin/bash
for Linux. However, be aware that, on some distributions, the /bin/sh points to a different
shell. For example, on Ubuntu, /bin/sh points to the dash shell, /bin/dash.</p>