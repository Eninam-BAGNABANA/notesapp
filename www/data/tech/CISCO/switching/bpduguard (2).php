

<h3>BPDU Guard</h3>
If you turn on PortFast for a switch port, it’s a really good idea to turn on BPDU Guard as
well. In fact, it’s such a great idea, I personally feel that it should be enabled by default
whenever a port is configured with PortFast!<br><br>
This is because if a switch port that has PortFast enabled receives a BPDU on that port, it will
place the port into error disabled (shutdown) state, effectively preventing anyone from
accidentally connecting another switch or hub port into a switch port configured with PortFast. 
Basically, you’re preventing (guarding) your network from being severely crippled or even brought down. 
So let’s configure our S1 interface, which is already configured with PortFast, with BPDU Guard now—it’s easy!<br><br>
 
Here’s how to set it globally:
<font color="blue">S1(config)# spanning-tree portfast bpduguard default</font><br>
And specifically on an interface:
<font color="blue">S1(config-if)#spanning-tree bpduguard enable</font><br>
It’s important to know that you would only configure this command on your access layer switches—switches where users are directly connected.<br><br>