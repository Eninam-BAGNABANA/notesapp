<h3>Multipath</h3>

<p>The Linux kernel now supports Device Mapper (DM) multipathing, which allows you to configure multiple paths between the Linux system and network storage devices. Multipathing aggregates the paths providing for increased throughout while all paths are active, or fault tolerance if one of the paths becomes inactive. The Linux DM multipathing tools include</p>


■ 	<font color="blue">dm-multipath</font>: The kernel module that provides multipath support<br><br>
■ 	<font color="blue">multipath</font>: A command-line command for viewing multipath devices<br><br>
■ <font color="blue">multipathd</font>: A background process for monitoring paths and activating/deactivating paths<br><br>
■ 	<font color="blue">kpartx</font>: A command-line tool for creating device entries for multipath storage devices<br><br>
