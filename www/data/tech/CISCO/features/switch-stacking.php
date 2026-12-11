<h3>SWITCH STACKING</h3>
<p>A typical access closet contains access switches placed next to each other in the same rack and uses high-speed redundant links with copper, or more typically fiber, to the distribution layer switches.</p>

Here are three big drawbacks to a typical switch topology:<br><br>

<font color="green">
-	Management overhead is high.<br>
-	STP will block half of the uplinks.<br>
-	There is no direct communication between switches.<br><br>
</font>


<p>Cisco StackWise technology connects switches that are mounted in the same rack together so they basically become one larger switch. By doing this, you can incrementally add more access ports for each closet while avoiding the cost of upgrading to a bigger switch.</p>

<p>And since these stacks are managed as a single unit, it reduces the management in your network. All switches in a stack share configuration and routing information, so you can easily add or remove switches at any time without disrupting your network or affecting its performance. </p>

<img src="/DATA/NETWORK/cisco/features/switch-stacking-pic-01.jpg"><br><br>




<p>To create a StackWise unit, you combine individual switches into a single, logical unit using special stack interconnect cables as shown in Figure 22.1. This creates a bidirectional, closed loop path in the stack.</p>

Here are some other features of StackWise:<br><br>

<font color="green">
-	Any changes to the network topology or routing information are updated continuously through the stack interconnect.<br>
-	A master switch manages the stack as a single unit. The master switch is elected from one of the stack member switches.<br>
-	You can join up to nine separate switches in a stack.<br>
-	Each stack of switches has only a single IP address, and the stack is managed as a single object. Each stack has only one configuration file, which is distributed to each switch in the StackWise.<br>
-	Using Cisco StackWise will produce some management overhead, but at the same time, multiple switches in a stack can create an EtherChannel connection, eliminating the need for STP.<br><br>
</font>

These are the benefits to using StackWise technology, specifically mapped to the CCNA objectives to memorize:<br><br>

<font color="green">
-	StackWise provides a method to join multiple physical switches into a single logical switching unit.<br>
-	Switches are united by special interconnect cables.<br>
-	The master switch is elected.<br>
-	The stack is managed as a single object and has a single management IP address.<br>
-	Management overhead is reduced.<br>
-	STP is no longer needed if you use EtherChannel.<br>
-	Up to nine switches can be in a StackWise unit.<br><br>
</font>

<p>One more very cool thing…When you add a new switch to the stack, the master switch automatically configures the unit with the currently running IOS image as well as the configuration of the stack. So you don’t have to do anything to bring up the switch before its ready to operate…nice!</p>

