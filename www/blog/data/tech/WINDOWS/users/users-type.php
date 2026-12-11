<h3>Types of Users</h3>


<b>Standard users</b><br>
In previous Windows operating-system versions, many users were configured to use administrative permissions rather than standard user permissions.<br><br>

This was because previous Windows versions required that users have administrator permissions to perform basic system tasks, such as adding a printer or configuring a time zone. In Windows 10, many of these tasks no longer require administrative permissions.<br><br>

When users have administrative permissions on their computers, they can install additional software.<br>
Despite organizational policies against installing unauthorized software, many users still do it, which can make their systems less stable and drive up support costs.<br>
When you enable UAC, and a user needs to perform a task that requires administrative permissions, UAC
prompts the user for administrative credentials. In an enterprise environment, the help desk can give a
user temporary credentials that have local administrative permissions to complete a task. The default UAC
setting allows a standard user to perform the following tasks without receiving a UAC prompt:

<font color="green">
<ul>
<li>Install updates from Windows Update.
<li>Install drivers from Windows Update or those that the operating system includes.
<li>View Windows settings. However, a standard user is prompted for elevated permissions when changing Windows settings.
<li>Pair Bluetooth devices with their computer.
<li>Reset a network adapter and perform other network-diagnostic and repair tasks.
</ul></font>	<br><br>



<b>Administrative users</b><br>
Administrative users automatically have:

<font color="green">
<ul>
<li>Read/write/enact permissions for all resources.
<li>All Windows permissions.
</ul></font>	<br>

While it might seem clear that all users will not be able to read, alter, and delete any Windows resource, many enterprise IT departments that run older versions of Windows operating systems had no other option but to assign all users to the local Administrators group.<br><br>



