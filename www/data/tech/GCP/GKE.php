<h3>Google Kubernetes Engine (GKE)</h3>

GKE stands for Google Kubernetes Engine, which is a managed Kubernetes service (container orchestration) tool provided by Google Cloud Platform (GCP).

It allows you to easily deploy, manage, and scale containerized applications on Kubernetes clusters in a Google-managed environment.


<h4>GKE Architecture</h4>
Here we look at the underlying architecture of Google Kubernetes Engine and focus on a few important components that facilitate its smooth functioning.


Two main options for deploying Kubernetes

Kubernetes is a powerful and complex platform for managing containerized workloads. There are two main options for using Kubernetes:

<p>1.
<font color="red">DIY Kubernetes</font>:
This involves setting up and managing Kubernetes on your own infrastructure, either on-premises or in the Cloud.</p>

<p>2.
<font color="red">Managed Kubernetes</font>:
This involves using a Cloud provider's managedKubernetes service, such as Google Kubernetes Engine (GKE), Amazon Elastic Kubernetes Service (EKS), Azure Kubernetes Service (AKS), or Oracle Kubernetes Engine (OKE).</p>

<h4>Types of GKE Clusters</h4>
Google Kubernetes Engine (GKE) provides
two types of Kubernetes clusters:
Standard and Autopilot.
<p>1.
<font color="red">Standard Cluster</font>:
A Standard cluster in GKE gives you full control overthe cluster's configuration, including the number and type of nodes, thenetworking, and the Kubernetes version.</p>

<p>2.
<font color="red">Autopilot Cluster</font>:
Autopilot cluster is a fully managed option for runningyour Kubernetes workloads on GKE.</p>



<h4>Regional & Zonal Deployments</h4>
Within Standard GKE you can deploy as: Regional vs Zonal
Regional -
Regional deployment means that your cluster's nodes arespread across multiple Google Cloud zones within a single region, and thecontrol plane is also replicated across multiple zones.
Zonal -
Zonal deployment means that your cluster's nodes and controlplane all reside in a single Google Cloud zone.
Note:
Autopilot GKE is always Regional.


<h4>Node Pool</h4>
Node pools are a way to manage the resources in your GKE cluster, allowingyou to create different sets of nodes with different configurations for differentpurposes.
It's time for some action. .


Tasks for You
Task 1:
Create a
Google Free Tier Account
if you don't have one already.(
Step-by-step video
)
Task 2:
Download the
Free Guide
on how to Create and Manage GoogleKubernetes Clusters.
Task 3:
Create a Kubernetes (GKE) cluster by following the steps in thevideo and guide.
Task 4:
Once you create the Kubernetes (GKE) Cluster successfully sharethe screenshot in our community:
k21academy.com/k8scommunity
Hit reply or leave a comment
on the video what more topics do you wantto see on this YouTube channel.

