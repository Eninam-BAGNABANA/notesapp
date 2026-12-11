<font color="blue">date</font>	Manages local time<br>
<font color="blue">hwclock</font>	Manages hardware time<br>
<font color="blue">timedatectl</font>	Developed to manage all aspects of time on RHEL 8<br>


<h4>Using date</h4>
<p>The date command enables you to manage the system time. You can also use it to show the current time in different formats. Some common usage examples of date are listed here:</p>
•	<font color="blue">date</font>: Shows the current system time<br>
•	<font color="blue">date +%d-%m-%y</font>: Shows the current system day of month, month, and year<br>
•	<font color="blue">date -s 16:03</font>: Sets the current time to 3 minutes past 4 p.m.<br>



<h4>Using hwclock</h4>
<p>The date command enables you to set and show the current system time. Using the date command will not change the hardware time that is used on your system. To manage hardware time, you can use the hwclock command. The hwclock command has many options, some of which are of particular interest:</p>
•	<font color="blue">hwclock --systohc</font>: Synchronizes current system time to the hardware clock<br>
•	<font color="blue">hwclock --hctosys</font>: Synchronizes current hardware time to the system clock<br>


<h4>Using timedatectl</h4>

<p>A new command that was introduced in RHEL 7 that enables you to manage many aspects of time is timedatectl. As shown in Example 25-1, when used without any arguments, this command shows detailed information about the current time and date. It also displays the time zone your system is in, in addition to information about the use of NTP network time and information about the use of DST.</p>
