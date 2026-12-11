<h3>modprobe Command</h3>

<p>When looking for problems during system diagnostics, it may be useful to unload specific modules
currently loaded. Command modprobe can be used to both load and to unload kernel modules: to
unload a module and its related modules, as long as they are not being used by a running process,
command modprobe -r should be used.</p>

<fieldset><legend><font color="red">Syntax</font></legend>

<font color="blue">[root@redhat ~]# modprobe <i>Options</i> <i>Module-name</i>  </font><br><br>

</fieldset>


<h4>Options</h4>
-r : unload a module