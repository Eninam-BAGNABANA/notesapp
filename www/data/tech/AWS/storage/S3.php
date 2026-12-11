<h3>Simple Storage Service (S3) </h3>

- High Availability and Durability<br>
- Designed for frequent Access<br>
- Suitable for Most Workloads<br><br>


S3 Bucket
Securing bucket
Hosting a static website

<h4>Versioning Objects </h4>
All versions of an object are stored and can be retrieved, including deleted objects

S3 Storage classes


<h4>Lifecycle Management</h4>
Define rules to automatically transition objects to a cheaper storage tier or delete objects that are no longer required after a set of period of time


<h4>S3 Object Lock</h4>

<hr><h4>Encrypting S3 Objects</h4>
<p><font color="red">Server-Side Encryption</font> : You can set default encryption on a bucket to encrypt all new objects when they are stored in the bucket</p>

<p><font color="red">Access Control Lists (ACLs)</font> : Define which AWS accounts or groups are granted access and the type of access. You can attach S3 ACLs to individual objects within a bucket</p>

<p><font color="red">Bucket Policies</font> : S3 bucket policies specify what actions are allowed or denied (e.g allow user Alice to PUT but not DELETE objects in the bucket)</p><hr>