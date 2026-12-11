<h3>Security Enhanced Linux (SELinux)</h3>


<h4>Understanding SELinux Working and Modes</h4>
<p>If SELinux is enabled and nothing else has been configured, all system calls are
denied. To specify what exactly is allowed, a policy is used. In this policy, rules
define which source domain is allowed to access which target domain. </p>

<p><font color="red">The source domain</font> is the object that is trying to access something. Typically, this is a process or a user.</p> 

<p><font color="red">The target domain</font> is the object that is accessed. Typically, that is a file,
directory, or a network port to define exactly what is allowed; context labels are
used. Using these labels is the essence of SELinux because these labels are used to define access rules.</p>

<h4>SELinux Core Elements</h4>

<table>
  <tr> <td> <font color="red">Policy<br><br></font> </td> <td> A collection of rules that define which source has access to which target.<br><br> </td></tr>
  <tr> <td><font color="red">Source domain<br><br></font>  </td> <td> The object that is trying to access a target. Typically a user or a process.<br><br> </td></tr>
  <tr> <td><font color="red">Target domain<br><br></font>  </td> <td> The thing that a source domain is trying to access. Typically a file or port.<br><br> </td></tr>
  
  <tr> <td><font color="red">Context<br><br></font>  </td> <td> A security label that is used to categorize objects in SELinux.<br><br> </td></tr>
  
  <tr> <td> <font color="red">Rule<br><br></font> </td> <td> A specific part of the policy that determines which source domain has which access permissions to which target domain.<br><br> </td></tr>
  <tr> <td><font color="red">Labels<br><br></font>  </td> <td> Same as context label, defined to determine which source domain has access to which target domain.<br><br> </td></tr>

</table>

 


<p>On a Linux system, you can choose to enable or disable SELinux. When SELinux is enabled, kernel support for SELinux is loaded, and some applications that are
SELinux aware change their behavior, because specific libraries are used on a system that has SELinux enabled. If SELinux is disabled, no SELinux activity will be happening at all. Changing between SELinux enabled and SELinux disabled mode requires a reboot of your system. This is because SELinux is a feature that is deeply interwoven with the Linux kernel.</p>


<p>If on a system SELinux is enabled, you can select to put SELinux in enforcing mode or in permissive mode. In enforcing mode, SELinux is fully operational and enforcing all SELinux rules in the policy. If SELinux is in permissive mode, all SELinuxrelated activity is logged, but no access is blocked. This makes SELinux permissive mode an excellent mode to do troubleshooting. Permissive mode is also a great way to do something and see the result from an SELinux perspective. That can help in building new and more efficient policies.</p>




<h4>Principe</h4>

<p>SELinux (Security Enhanced Linux) est un système de contrôle d’accès obligatoire (Mandatory Access Control) qui s’appuie sur l’interface Linux Security Modules fournie par le noyau Linux. Concrètement, le noyau interroge SELinux avant chaque appel système pour savoir si le processus est autorisé à effectuer l’opération concernée.</p>


<p>SELinux s’appuie sur un ensemble de règles (policy) pour autoriser ou interdire une opération. Ces règles sont assez délicates à créer, mais heureusement deux jeux de règles standards (targeted et strict) sont fournies pour éviter le plus gros du travail de configuration.</p>


<h4>SELinux security Concept</h4>
<p>Security Enhanced Linux (SELinux) is an additional layer of system security. A primary goal of SELinux is to protect user data from system services that have been compromised.</p>



<h4>Configuration files and directories</h4>
<font color="blue">/etc/selinux/</font> SELinux configuration directory<br>
<font color="blue">/selinux/</font> rules boolean values directory<br>
<font color="blue">/etc/sysconfig/selinux</font> SELinux modes configuration file<br>
<font color="blue">/var/log/audit/</font> permissive mode rules violation logs directory<br>
<font color="blue">/var/log/audit/audit.log</font> SELinux logfile<br>





