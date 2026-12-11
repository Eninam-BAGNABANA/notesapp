<h3>Helm</h3>


<p>Helm is a package manager for Kubernetes, similar to how apt works for Ubuntu or yum for CentOS, but specifically designed to deploy and manage applications on Kubernetes clusters.</p>


Add repository<br><br>

<text ID="cmd">$ helm repo add repo_name repo_url</text><br><br>

Install Package<br><br>

<text ID="cmd">$ helm install pacakage_name repo_name/chart_name</text><br><br>

Example<br><br>
<text ID="cmd">
helm repo add bitnami https://charts.bitnami.com/bitnami<br>
helm install my-mysql bitnami/mysql<br>
</text>