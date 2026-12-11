<h3>Containers</h3>


List active containers<br>

<text ID="cmd"># docker ps</text>  <br><br>


List all containers<br>
<text ID="cmd"># docker ps -a</text>  <br><br>





Display logs  <br>      
<text ID="cmd"># docker logs container_name   </text>  <br><br>  

Get container shell<br>
<text ID="cmd"># docker exec -it container_ID /bin/bash   </text>  <br><br>      


Create a container<br>  

<text ID="cmd"># docker run -d --name container_name -p 8080:80 image_name</text>  <br><br>  

<fieldset ID="cli-1">
	<pre>
[root@eni-vm-1 ~]# docker run -d --name my-php -p 8081:80 my-php-app
e1df5d59a34af3cc6d7505465bb4b744d3cda6e4cd922c0458d2739f4ca95c07

[root@eni-vm-1 ~]# docker ps -a
CONTAINER ID   IMAGE        COMMAND                  CREATED              STATUS              PORTS                                   NAMES
e1df5d59a34a   my-php-app   "docker-php-entrypoi…"   About a minute ago   Up About a minute   0.0.0.0:8081->80/tcp, :::8081->80/tcp   my-php
6f85dbf609b8   nginx        "/docker-entrypoint.…"   45 minutes ago       Up 45 minutes       0.0.0.0:8080->80/tcp, :::8080->80/tcp   my-php-app

</pre>
</fieldset><br><br> 


Remove a container <br>  

<text ID="cmd"># docker rm container_id_or_name</text>  <br><br>  
<fieldset ID="cli-1">
	<pre>
[root@eni-vm-1 ~]# docker rm ff00d76afd2d
ff00d76afd2d 
</pre>
</fieldset><br><br> 



Remove all stopped containers<br>
<text ID="cmd"># docker container prune</text>  <br><br>  


Force-remove ALL containers (running and stopped):<br>
<text ID="cmd"># docker rm -f $(docker ps -aq)</text>  <br><br>  