<h3>Kubernetes</h3>

What is Kubernetes?

<p>Kubernetes is a portable, extensible, open-source platform for managing containerized
workloads and services, that facilitates both declarative configuration and automation. It
has a large, rapidly growing ecosystem. Kubernetes services, support, and tools are
widely available.</p>

<p>The name Kubernetes originates from Greek, meaning helmsman or pilot. K8s as an
abbreviation results from counting the eight letters between the "K" and the "s".</p>

<p>Google
open-sourced the Kubernetes project in 2014. Kubernetes combines over 15 years of
Google's experience running production workloads at scale with best-of-breed ideas and
practices from the community.</p>



Going back in time

Let's take a look at why Kubernetes is so useful by going back in time.

<img src="/DATA/CONTAINER/FUND/container-01.png">


<p><font color="red">Traditional deployment era</font>: Early on, organizations ran applications on physical
servers. There was no way to define resource boundaries for applications in a physical
server, and this caused resource allocation issues. For example, if multiple applications
run on a physical server, there can be instances where one application would take up
most of the resources, and as a result, the other applications would underperform. A
solution for this would be to run each application on a different physical server. But this
did not scale as resources were underutilized, and it was expensive for organizations to
maintain many physical servers.</p>


<p><font color="red">Virtualized deployment era</font>: As a solution, virtualization was introduced. It allows
you to run multiple Virtual Machines (VMs) on a single physical server's CPU.
Virtualization allows applications to be isolated between VMs and provides a level of
security as the information of one application cannot be freely accessed by another
application.
Virtualization allows better utilization of resources in a physical server and allows better
scalability because an application can be added or updated easily, reduces hardware
costs, and much more. With virtualization you can present a set of physical resources as
a cluster of disposable virtual machines.
Each VM is a full machine running all the components, including its own operating
system, on top of the virtualized hardware</p>


<p><font color="red">Container deployment era</font>: Containers are similar to VMs, but they have relaxed
isolation properties to share the Operating System (OS) among the applications.
Therefore, containers are considered lightweight. Similar to a VM, a container has its
own filesystem, share of CPU, memory, process space, and more. As they are decoupled
from the underlying infrastructure, they are portable across clouds and OS distributions.</p>


Containers have become popular because they provide extra benefits, such as:<br><br>
<font color="blue">Agile application creation and deployment</font>: increased ease and efficiency of
container image creation compared to VM image use.<br><br>

<font color="blue">Continuous development, integration, and deployment</font>: provides for reliable and
frequent container image build and deployment with quick and efficient rollbacks
(due to image immutability).<br><br>

<font color="blue">Dev and Ops separation of concerns</font>: create application container images at
build/release time rather than deployment time, thereby decoupling applications
from infrastructure.<br><br>

<font color="blue">Observability</font>: not only surfaces OS-level information and metrics, but also
application health and other signals.
Environmental consistency across development, testing, and production: Runs the
same on a laptop as it does in the cloud.<br><br>

<font color="blue">Cloud and OS distribution portability</font>: Runs on Ubuntu, RHEL, CoreOS, onpremises,
on major public clouds, and anywhere else.<br><br>

<font color="blue">Application-centric management</font>: Raises the level of abstraction from running an
OS on virtual hardware to running an application on an OS using logical resources.<br><br>

<font color="blue">Loosely coupled, distributed, elastic, liberated micro-services</font>: applications are
broken into smaller, independent pieces and can be deployed and managed
dynamically – not a monolithic stack running on one big single-purpose machine.<br><br>

<font color="blue">Resource isolation</font>: predictable application performance.<br><br>

<font color="blue">Resource utilization</font>: high efficiency and density.<br><br>


<a target="_blank" href="https://kubernetes.io/docs/concepts/overview/what-is-kubernetes/" >https://kubernetes.io/docs/concepts/overview/what-is-kubernetes/</a>



<h4>Why you need Kubernetes and what it can do</h4>

<p>Containers are a good way to bundle and run your applications. In a production
environment, you need to manage the containers that run the applications and ensure
that there is no downtime. For example, if a container goes down, another container
needs to start. Wouldn't it be easier if this behavior was handled by a system?</p>

<p>That's how Kubernetes comes to the rescue! Kubernetes provides you with a framework
to run distributed systems resiliently. It takes care of scaling and failover for your
application, provides deployment patterns, and more. For example, Kubernetes can
easily manage a canary deployment for your system.</p>

Kubernetes provides you with:

<p>Service discovery and load balancing Kubernetes can expose a container
using the DNS name or using their own IP address. If traffic to a container is high,
Kubernetes is able to load balance and distribute the network traffic so that the
deployment is stable.</p>

<p>Storage orchestration Kubernetes allows you to automatically mount a storage
system of your choice, such as local storages, public cloud providers, and more.</p>

<p>Automated rollouts and rollbacks You can describe the desired state for your
deployed containers using Kubernetes, and it can change the actual state to the
desired state at a controlled rate. For example, you can automate Kubernetes to
create new containers for your deployment, remove existing containers and adopt
all their resources to the new container.</p>

<p>Automatic bin packing You provide Kubernetes with a cluster of nodes that it
can use to run containerized tasks. You tell Kubernetes how much CPU and
memory (RAM) each container needs. Kubernetes can fit containers onto your
nodes to make the best use of your resources.</p>

<p>Self-healing Kubernetes restarts containers that fail, replaces containers, kills
containers that don't respond to your user-defined health check, and doesn't
advertise them to clients until they are ready to serve.</p>

<p>Secret and configuration management Kubernetes lets you store and manage
sensitive information, such as passwords, OAuth tokens, and SSH keys. You can
deploy and update secrets and application configuration without rebuilding your
container images, and without exposing secrets in your stack configuration.</p>



<h4>What Kubernetes is not</h4>

<p>Kubernetes is not a traditional, all-inclusive PaaS (Platform as a Service) system. Since
Kubernetes operates at the container level rather than at the hardware level, it provides
some generally applicable features common to PaaS offerings, such as deployment,
scaling, load balancing, and lets users integrate their logging, monitoring, and alerting
solutions. However, Kubernetes is not monolithic, and these default solutions are
optional and pluggable. Kubernetes provides the building blocks for building developer
platforms, but preserves user choice and flexibility where it is important.</p>

Kubernetes:
<p>Does not limit the types of applications supported. Kubernetes aims to support an
extremely diverse variety of workloads, including stateless, stateful, and dataprocessing
workloads. If an application can run in a container, it should run great
on Kubernetes.</p>

Does not deploy source code and does not build your application. Continuous
Integration, Delivery, and Deployment (CI/CD) workflows are determined by
organization cultures and preferences as well as technical requirements.
Does not provide application-level services, such as middleware (for example,
message buses), data-processing frameworks (for example, Spark), databases (for
example, MySQL), caches, nor cluster storage systems (for example, Ceph) as builtin
services. Such components can run on Kubernetes, and/or can be accessed by
applications running on Kubernetes through portable mechanisms, such as the <a target="_blank" href="https://www.openservicebrokerapi.org/" >Open Service Broker.</a>

Does not dictate logging, monitoring, or alerting solutions. It provides some
integrations as proof of concept, and mechanisms to collect and export metrics.
Does not provide nor mandate a configuration language/system (for example,
Jsonnet). It provides a declarative API that may be targeted by arbitrary forms of
declarative specifications.
Does not provide nor adopt any comprehensive machine configuration,
maintenance, management, or self-healing systems.

<p>Additionally, Kubernetes is not a mere orchestration system. In fact, it eliminates
the need for orchestration. The technical definition of orchestration is execution of
a defined workflow: first do A, then B, then C. In contrast, Kubernetes comprises a
set of independent, composable control processes that continuously drive the
current state towards the provided desired state. It shouldn't matter how you get
from A to C. Centralized control is also not required. This results in a system that is
easier to use and more powerful, robust, resilient, and extensible.</p>


<h4>Online Ressources</h4>
<a target="_blank" href="https://kubernetes.io/docs/concepts/overview/components/" >https://kubernetes.io/docs/concepts/overview/components/</a>
<a target="_blank" href="https://kubernetes.io/docs/setup/" >https://kubernetes.io/docs/setup/</a>

