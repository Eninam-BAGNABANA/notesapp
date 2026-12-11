
<h3>POD</h3>



list of Pods<br>
<text ID="cmd">
# kubectl get pod  <br>     
# kubectl get pods -o yaml<br><br>
</text>

Display ressources of all namespaces<br> 
<text ID="cmd">
# kubectl get pods -A   <br> 
# kubectl get pods --all-namespaces<br> 
</text>

<br><br>


<fieldset ID="cli-1">
<pre>
# kubectl get pods 
NAMESPACE     NAME                          READY
kube-system   coredns-xxxxx                 1/1

READY : conteneurs prêts / conteneurs totaux
</pre>
</fieldset> 


<br> <br> 
Connect to pod<br> 
<text ID="cmd">
$ kubectl exec pod_name -n namespace_name -it -- /bin/sh
</text>

