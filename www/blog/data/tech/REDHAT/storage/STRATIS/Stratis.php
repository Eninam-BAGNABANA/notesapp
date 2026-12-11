<h3>Stratis</h3>

<p>In RHEL 8, Red Hat has added two advanced storage types: Stratis and VDO. </p>

<p>Stratis is a so-called volume-managing file system, and it introduces advanced storage features that were not available in previous versions of RHEL:</p>

<p>•<font color="blue">	Thin provisioning:</font> This feature enables a Stratis file to present itself to users as much bigger than it really is. This is useful in many environments, such as virtual desktops, where each user may see 20 GiB of available storage in total although a much lower amount is actually provisioned to each user.</p>

<p>•<font color="blue">	Snapshots:</font> A Stratis snapshot allows users to take a “picture” of the current state of a file system. This snapshot makes it easy to revert to the previous state of a file system, rolling back any changes that have been made.</p>


<p>•<font color="blue">	Cache tier:</font> Cache tier is a Ceph storage feature that ensures that data can be stored physically closer to the Ceph client, which makes data access faster.</p>


<p>•<font color="blue">	Programmatic API:</font> The programmatic API ensures that storage can easily be configured and modified through API access. This is particularly interesting in cloud environments, where setting up storage directly from cloud-native applications is extremely useful.</p>


<p>•<font color="blue">	Monitoring and repair:</font> Whereas old file systems need tools like fsck to verify the integrity of the file system, Stratis has built-in features to monitor the health of the file system and repair it if necessary.</p>