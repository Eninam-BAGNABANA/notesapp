


<h3>Setting Context Types</h3>
<p>As an administrator, it is important that you know how to set context types. You
can set these context types on files and directories (RHCSA requirement) and other
objects such as network ports (RHCE requirement). Because setting context types
on files is what you really need to know for RHCSA, let’s focus on that task first.
You can use two commands to set context type:</p>

<p>■ <font color="red">semanage:</font> This is the command you want to use. The semanage command
writes the new context to the SELinux policy, from which it is applied to the file system.</p>

<p>■ <font color="red">chcon</font>: This command is for use in specific cases only and normally should be
avoided. The chcon command writes the new context to the file system and
not to the policy. Everything that is applied with chcon is overwritten when
the file system is relabeled, or the original context is restored from the policy to the file system. Do not use this command!</p>



