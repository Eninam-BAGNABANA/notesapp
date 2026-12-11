<h4>Amazon EKS (Elastic Kubernetes Service)</h4>

EKS gère le scaling, les ingress, etc.


<h4>AWS App Runner</h4>

* Service **serverless** pour déployer directement une app **à partir d’une image ECR** ou d’un repo Git.<br>
* Tu donnes juste l’URL de ton image dans ECR, et App Runner crée automatiquement l’infra (scaling, load balancing, HTTPS).<br>


<h4>AWS Lambda (via container images)</h4>

* Lambda permet d’exécuter du code packagé en **image Docker (max 10 GB)** depuis ECR.<br>
* Tu build ton app comme une image Lambda-compatible et la push dans ECR.<br>
* Ensuite, tu crées une fonction Lambda basée sur cette image.<br>
   Utile pour des workloads **sans serveur** et **événements courts**, mais pas pour une app web PHP classique (car Lambda n’a pas de serveur permanent).