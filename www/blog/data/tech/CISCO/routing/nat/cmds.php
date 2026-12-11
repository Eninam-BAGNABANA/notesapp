<h3>Commands</h3>


<font color="blue">ISP2(config)#sh ip nat translations</font>  show translated addresses <br><br>

You can also verify your NAT configuration via the debug ip nat command. <br>
This output will show the sending address, the translation, and the destination address on each debug line:<br><br>

<font color="blue">ISP2(config)#debug ip nat</font><br><br>


But wait—how do you clear your NAT entries from the translation table? Just use the <br>
<font color="blue">clear ip nat translation</font> command, and if you want to clear all entries from the NAT table,<br>
just use an asterisk (*) at the end of the command.<br><br>



<p>Supposedly the sky’s the limit regarding the number of mappings the NAT table can hold. But
this is reality, so things like memory and CPU, or even the boundaries set in place by the
scope of available addresses or ports, can cause limitations on the actual number of entries.
Consider that each NAT mapping devours about 160 bytes of memory. And sometimes the
amount of entries must be limited for the sake of performance or because of policy
restrictions, but this doesn’t happen very often. In situations like these, just go to the </p>

<font color="blue">ip nat translation max-entries</font> command for help.<br><br>
Another handy command for troubleshooting is <br><br>


<p><font color="blue">show ip nat statistics</font>. Deploying this
gives you a summary of the NAT configuration, and it will count the number of active
translation types too. Also counted are hits to an existing mapping as well any misses, with
the latter causing an attempt to create a mapping. This command will also reveal expired
translations. If you want to check into dynamic pools, their types, the total available
addresses, how many addresses have been allocated and how many have failed, plus the
number of translations that have occurred, just use thepool keyword after statistics.</p>
