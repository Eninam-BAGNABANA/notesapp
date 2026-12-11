<h3>Automatic Private IP Addressing (APIPA)</h3>


<p>Okay, so what happens if you have a few hosts connected together with a switch or hub
and you don’t have a DHCP server? You can add IP information by hand, known as static
IP addressing, but later Windows operating systems provide a feature called Automatic
Private IP Addressing (APIPA). With APIPA, clients can automatically self-configure an
IP address and subnet mask—basic IP information that hosts use to communicate—when a DHCP server isn’t available.</p>

<p>The IP address range for APIPA is <font color="blue">169.254.0.1</font> through <font color="blue">169.254.255.254</font>. The client also configures itself with a default Class B subnet mask of <font color="blue">255.255.0.0</font>.</p>