<h3>WAN Terms</h3>


<h4>Customer premises equipment (CPE)</h4> 
<p>Customer premises equipment (CPE) is
equipment that’s typically owned by the subscriber and located on the subscriber’s premises.</p>


<b>CSU/DSU</b> 
<p>A channel service unit/data service unit (CSU/DSU) is a device that is used to
connect data terminal equipment (DTE) to a digital circuit, such as a T1/T3 line. A device is
considered DTE if it is either a source or destination for digital data—for example, PCs,
servers, and routers. In Figure 21.4, the router is considered DTE because it is passing data to
the CSU/DSU, which will forward the data to the service provider. Although the CSU/DSU
connects to the service provider infrastructure using a telephone or coaxial cable, such as a T1
or E1 line, it connects to the router with a serial cable. The most important aspect to
remember for the CCNA objectives is that the CSU/DSU provides clocking of the line to the
router. You really need to understand this completely, which is why I’ll cover it in depth later
in the cabling the serial WAN interface configuration section!</p>


<b>Demarcation point</b> 
<p>The demarcation point (demarc for short) is the precise spot where the
service provider’s responsibility ends and the CPE begins. It’s generally a device in a
telecommunications closet owned and installed by the telecommunications company (telco).
It’s your responsibility to cable (extended demarc) from this box to the CPE, which is usually
a connection to a CSU/DSU, although more recently we see the provider giving us an
Ethernet connection. Nice!</p>

<b>Local loop</b> The local loop connects the demarc to the closest switching office, referred to as the central office.<br><br>

<b>Central office (CO)</b> This point connects the customer’s network to the provider’s switching
network. Make a mental note that a central office (CO) is sometimes also referred to as a point of presence (POP).<br><br>

<b>Toll network</b> The toll network is a trunk line inside a WAN provider’s network. This
network is a collection of switches and facilities owned by the Internet service provider (ISP).<br><br>

<b>Optical fiber converters</b> 
<p>Even though I’m not employing this device in Figure 21.4, optical
fiber converters are used where a fiber-optic link terminates to convert optical signals into
electrical signals and vice versa. You can also implement the converter as a router or switch module.</p>


Definitely familiarize yourself with these terms, what they represent, and where they’re
located, as shown in Figure 21.4, because they’re key to understanding WAN technologies.