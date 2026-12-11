<h3>Shared folders</h3>

<b>Shared folders permissions</b><br>

When you share a folder, you must configure the permissions that a user or group will have when they
connect to the folder through the share. These are called sharing permissions, and there are three options:

<ul>
<li>Read. Users can view content, but they cannot modify or delete it.
<li>Change. Users can modify, delete, and create content, but they cannot modify permissions. Includes the Read permission.
<li>Full Control. Users can perform all actions, including modifying the permissions. Includes the Change permission.
</ul>

There are two simplified options for basic sharing permissions:
<ul>
<li>Read. Users can open, but not modify or delete a file.
<li>Read/Write. The Full Control option; users can open, modify, or delete a file, and modify permissions.
</ul>



<b>Viewing shared folders</b><br>
Windows 10 creates several shared folders by default. You can view all shared folders in the Computer
Management console, by clicking the Shared Folders node. You also can run the <font color="blue">net view \\localhost /all</font> command or the <font color="blue">Get-SmbShare</font> cmdlet.<br><br>

Note: In older Windows versions, you could recognize shared folders in File Explorer,
because there was a different icon for folders that were shared than for folders that were not
shared. In File Explorer in Windows 10, the same icon appears regardless of whether a folder is shared.<br><br>

<b>Connecting to a shared folder</b><br>
Users can connect to a shared folder over the network by using its Universal Naming Convention (UNC)
address. The UNC address contains the name of the computer that is hosting the folder and the shared
folder name, separated by a backslash (\), and preceded by two backslashes (\\). <br>
For example, the UNC name for the Sales shared folder on the LON-CL1 computer in the Adatum.com domain would be <font color="blue">\\LON-CL1.Adatum.com\Sales</font>.<br>

