<h3>APPLICATION PROGRAMMING INTERFACES (APIs)</h3>


There are two sets of APIs that SDN uses and they are very different.<br>
Communication with the data plane is defined with southbound interfaces, while services are offered to the application plane using the northbound interface.<br><br>

<h4>Southbound APIs</h4>
Logical southbound interface (SBI) APIs (or device-to-control-plane interfaces) are used for communication between the controllers and network devices. They allow the two devices to communicate so that the controller can program the data plane forwarding tables of your routers and switches.<br><br>

<img src="/DATA/NETWORK/cisco/features/SDN/sdn-pic1.png"><br><br>


<h4>Northbound APIs</h4>
To communicate from the SDN controller and the applications running over the network, you’ll use northbound interfaces (NBIs).<br><br>
<img src="/DATA/NETWORK/cisco/features/SDN/sdn-pic2.png"><br><br>