<h3>The  /dev Directory </h3>

 <p>After the Linux kernel communicates with a device on an interface, it must be able to transfer data to and from the device. This is done using  device files . Device fi les are fi les that the Linux kernel creates in the special  /dev directory to interface with hardware devices. </p>

 <p>To retrieve data from a specific device, a program just needs to read the Linux device file associated with that device. The Linux operating system handles all the unsightliness of interfacing with the actual hardware. Likewise, to send data to the device, the program just needs to write to the Linux device file. </p>


 <p>As you add hardware devices such as USB drives, network cards, or hard drives to your system, Linux creates a fi le in the  /dev directory representing that hardware device. Application programs can then interact directly with that file to store and retrieve data on the device. This is a lot easier than requiring each application to know how to directly interact with a device. </p>
 
 There are two types of device files in Linux, based on how Linux transfers data to the device: 

<p>■ 	Character device files: Transfer data one character at a time. This method is often used for serial devices such as terminals and USB devices.</p>

<p>■ 	Block device files: Transfer data in large blocks of data. This method is often used for high-speed data transfer devices such as hard drives and network cards.</p> 
