<h3>Network Organization</h3>

<p>Once a network is created using appropriate network technology like Ethernet, users need to be able to
share resources in some organized fashion. Resources such as folders and printers need a way to
determine who can and cannot use them and how they can be used. Microsoft designed Windows
networks to work in one of three categories: workgroups, domains, or homegroups. (These are the
Microsoft terms, but the concepts have been adopted by the entire computer industry and apply to Mac
OS X and other operating systems.) These three organizations differ in control, number of machines
needed, compatibility, and security.
Let’s start with the oldest network organization: workgroups.</p>

<font color="green">
<ul>
<li>Workgroups
<li>Domains
<li>Homegroups
</ul></font>

<h4>Workgroups</h4>

<p>Workgroups are the most basic and simplistic of the three network organizations. They are also the
default for almost every fresh installation of Windows. Workgroups have been around since the ancient
Windows for Workgroups came out back in the early 1990s.
By default, all computers on the network are assigned to a workgroup called WORKGROUP. You can
see your workgroup name by opening the System applet (press WINDOWS KEY-PAUSE or go to Start |
Control Panel | System applet), .</p>

<p>There’s nothing special about the name WORKGROUP, except that every computer on the network
needs the same workgroup name to be able to share resources. If you want to change your workgroup
name, you need to use the System applet. Click the Change settings button to open the System Properties
dialog box. Then click the Change button to change your workgroup name .
Workgroups lack centralized control over the network; all systems connected to the network are equals.
This works well for smaller networks because there are fewer users, connections, and security concerns to
think about. But what do you do when your network encompasses dozens or hundreds of users and
systems? How can you control all of that?</p>

User Names and Passwords
As you’ll recall from Chapter 4, when you log on to a Windows computer, you need to enter a user name
and password. Windows 7 makes this easy by giving you a pretty logon interface, 

The user names and their passwords are stored in an encrypted format on your computer. User names
have a number of jobs on your computer, but at this point the job most interesting to us is to give a user
access to the computer. User names work well when you access your own computer, but these same user
names and passwords are used to access shared resources on other computers in the network—and that’s
where we run into trouble. To appreciate this problem, let’s watch a typical folder share take place on a
network of Windows 7 systems.
Sharing a Folder
All Windows computers can share folders and printers out of the box. Sharing a folder in Windows 7 is
easy—just right-click on the folder and select Share with | Specific people to get to the File Sharing
dialog box (see Figure 5-24). On most Windows 7 systems, you’ll see options called Homegroup in the
context menu—ignore these for now as all will be explained in the next section.


<h4>Domains</h4>

Larger networks that need more control use domains. Opposite the decentralized nature of workgroups, domains require a specific server to control access to the network’s resources. This means tracking each user, each resource, and what each user can do to each resource.
To use a domain on a network of Windows machines, you must have a computer running a version of
Windows Server . Windows Server is a completely different, much more powerful, and
much more expensive version of Windows. Current editions of this specialized OS include Windows
Server 2008 and Windows Server 2008 R2.
An administrator creates a domain on the Windows Server system, which makes that system the domain
controller (DC). The administrator also creates new user accounts on the domain controller. These
accounts are called domain accounts. Once a network is set up as a domain, each PC on the network
needs to join the domain (which kicks you off the workgroup). When you log on to a computer that’s a
member of a domain, Windows will prompt you for a user name instead of showing you icons for all the
users on the network
When using a domain, you don’t log on to your computer. Instead, you log on directly to the domain. All
user accounts are stored on the domain controller, . A lot of domains have names
that look like Web addresses, like total-home.com, totalhome.local, or even just totalhome. Using the
previous nomenclature, you can log on to a domain using <domain>\<domain user name>. If the domain
totalhome.local has a user account called Mike, for example, you would use totalhome. local\Mike to log
on.
One of the best features of domains is that you can log on to any computer on the domain using the same
domain account. You don’t have to set up local accounts on each computer. We call this feature single
sign-on, and for most users, this is the biggest benefit to using a Windows domain


<h4>Homegroups</h4>

<p>The problem with workgroups is that they provide almost no security and require lots of signing on to
access resources. Domains provide single sign-on and lots of security, but require special servers and lots
of administration. To address this, Microsoft introduced a feature in Windows 7 called HomeGroup.</p>

NOTE Homegroups are not available in Windows XP or Windows Vista.
HomeGroup uses the idea that people want to connect data, not folders. Most people want to share their
music, not their My Music folder. So homegroups skip folders completely and share Windows 7 libraries.
NOTE You may want to review what you learned about libraries in the previous chapter
A homegroup connects a group of computers using a common password—no special user names
required. Each computer can be a member of only one homegroup at a time. Let’s make a homegroup and
see how this works.
EXAM TIP Microsoft refers to the technology as HomeGroup, but drops the capitalization to
homegroup when talking about the groups themselves. Look for it to appear either way on the CompTIA
A+ exams.
To make a homegroup, open the HomeGroup Control Panel applet. Assuming you currently connect to a
workgroup and haven’t already created a homegroup, you’ll see a dialog box like the one shown in
Notice the five options: Pictures, Music, Videos, Documents, and Printers. Remember that those first four
are the libraries you learned about in Chapter 4? The Documents checkbox is probably not checked, but
go ahead and check it to share all five things. Click Next to see the homegroup’s password



<h4>Network Modes</h4>

<font color="green">
<ul>
<li>Ad Hoc Mode
<li>Infrastructure Mode
</ul></font>

<h4>Ad Hoc Mode</h4>

How to Create an Ad Hoc Connection with Windows
Create an Ad Hoc connection between your iPad and computer by following the appropriate steps below.

Part 1: Windows 7
Open the Start Menu.
Click Control Panel.
Click Network and Internet.
Click Network and Sharing Center.
Under Change your networking settings, click Set up a new connection or network.
Select Set up a wireless ad hoc (computer-to-computer) network.
Click on Next twice.
Enter the Network name such as "UplinkNetwork".
Select the Security WAP (or WEP).
Enter the Security Key or password.
Check Save this network check box.
Click Turn on Internet connection sharing.
Continue with Part 2 below.

Part 1: Windows 8, 8.1, or 10
Open the Command Prompt (CMD) as an Administrator
Windows 8 & 8.1 - Press the Windows key + X + A

Windows 10 - Right click on the Start button and select Command Prompt (Admin).

To ensure that your network interface supports the Hosted Network feature, type the following command and press Enter: netsh wlan show driver
If “Hosted network supported” shows “Yes”, proceed to step 4. If it says “No”, you can try to update your wireless driver. If the updated driver still does not help, then you will need to upgrade your hardware.
To configure Ad Hoc Wireless connection, type this command in the command prompt and press Enter: netsh wlan set hostednetwork mode=allow ssid=<your desired network name> key=<your desired password>
To start your new network, type this command and press Enter: netsh wlan start hostednetwork
Navigate to Control Panel > Network and Sharing Center. Click on “Change adapter settings”
Right-click on Wi-Fi adapter > select Properties
Select the Sharing tab > Check the box to "Allow other network users to connect through this computer's Internet connection" > Click on OK button.
Continue with Part 2 below.



Part 2: Connect your iPad device
Tap on the Settings icon in your iPad main menu
Click on Wi-Fi
Your ad hoc network "UplinkNetwork" should appear in the list.
Click on your network.
Enter the Password.
Start  Skanect on your computer.

Start  Structure App on your iPad.

You should now see "Uplink" on your iPad.

<h4>Command Prompt</h4>

<font color="blue">C:\Users\eninam>arp -a</font>  : show arp table
