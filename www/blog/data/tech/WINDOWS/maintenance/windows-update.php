<h3>Windows Update</h3>

<p>Windows Update is a service that provides software updates that keep your computer up to date and
protected. In the Settings app, in the Update & Security section, on the Windows Update tab, you can
view the updates that are available for your Windows 10 device. Under Advanced options, you can
configure how Windows Update downloads and installs updates for your computer.
Generally, you must configure computers that are running Windows 10 to download and install updates
automatically to ensure that the computer has the most up-to-date and protected configuration possible.
Windows Update also can update non-Microsoft software components including drivers.</p>



<b>Note</b>: By default, Windows 10 will download and install updates automatically.<br>
You also can apply updates to Windows by using:<br>

<font color="green">
<ul>
<li>Microsoft System Center 2012 R2 Configuration Manager
<li>Microsoft Intune
<li>WSUS server
</ul></font>


<h4>Microsoft System Center 2012 R2 Configuration Manager</h4>

<p><font color="blue">Microsoft System Center 2012 R2 Configuration Manager</font>. System Center 2012 R2 Configuration
Manager performs many configuration management–based tasks in an enterprise, including update
management. You can use Configuration Manager to incorporate Windows Server Update Services
(WSUS) into your configuration management environment, and to provide greater control over
update scheduling, deployment, and reporting. You also can use Configuration Manager to deploy
non-Microsoft updates.</p>


<h4>Microsoft Intune</h4>

<p><font color="blue">Microsoft Intune</font>. Intune is a management tool that provides central update management. With
Intune, you can send out updates for Windows operating systems, and non-Microsoft updates for
non-Microsoft apps. With Microsoft Intune, you can perform the following tasks:</p>

<ul>
<li> Approve and deploy updates after you test them, and not immediately after Microsoft releases them.
<li> Approve different updates for different computer groups.
<li> Approve updates manually or automatically, based on several criteria.
<li> Uninstall updates.
<li> Deploy both Microsoft updates and non-Microsoft updates in the same way.
</ul>

<p>Intune also provides reports about which updates clients require, which updates are pending, and
which updates are installed already.
Microsoft updates are available through Intune automatically, as soon as Microsoft releases them to
Windows Update. However, with non-Microsoft updates, you must obtain and upload the updates to
Intune cloud storage before you can approve and deploy them to client computers.</p>



<h4>Using a WSUS server to deploy updates</h4>

<p>Organizations and home users use different methods to process updates. Within an organization, downloading updates and applying them to each individual computer is repetitive and inefficient. Consequently, Microsoft provides a number of ways for organizations to make the update process more manageable. One of these is the WSUS role.</p>

<p>The WSUS role provides a central management point for updates to your computers running the Windows operating system. By using WSUS, you can create a more efficient update environment in your organization. In addition, WSUS provides the overall update status of the computers on your network.</p>


<p>WSUS is a server role included in the Windows Server 2012 operating system that downloads and distributes updates to Windows clients and servers. WSUS can obtain updates that are applicable to the Windows operating system and common Microsoft programs, such as the Microsoft Office suite and Microsoft SQL Server.</p>

<p>In the simplest configuration, a small organization can have a single WSUS server that downloads updates from the Microsoft update website. The WSUS server then distributes the updates to computers that you have configured to obtain automatic updates from the WSUS server. You must approve the updates before clients can download them. Larger organizations can create a hierarchy of WSUS servers. In this scenario, a single centralized WSUS server obtains updates from Microsoft update, and other WSUS servers obtain updates from the centralized WSUS server.</p>









