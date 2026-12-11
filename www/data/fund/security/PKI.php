<h3>Public Key Infrastructure (PKI)</h3>

<p>Public Key Infrastructure (PKI) is a technology for authenticating users and devices in the digital world. The basic idea is to have one or more trusted parties digitally sign documents certifying that a particular cryptographic key belongs to a particular user or device. ... These documents are called certificates.</p>


<p>RFC 2822 (Internet Security Glossary) defines public-key infrastructure (PKI) as the set of hardware,
software, people, policies, and procedures needed to create, manage, store, distribute, and revoke
digital certificates based on asymmetric cryptography.</p>


<p>The principal objective for developing a PKI is to
enable secure, convenient, and efficient acquisition of public keys. The Internet Engineering Task Force
(IETF) Public Key Infrastructure X.509 (PKIX) working group has been the driving force behind setting
up a formal (and generic) model based on X.509 that is suitable for deploying a certificate-based
architecture on the Internet.</p>


the key elements of the PKIX model

<font color="green">
<ul>
<li>End entity
<li>Certification authority (CA)
<li>Registration authority (RA)
<li>CRL issuer
<li>Repository
</ul></font>


<p>End entity: A generic term used to denote end users, devices (e.g., servers, routers), or any
other entity that can be identified in the subject field of a public key certificate. End entities
typically consume and/or support PKI-related services.</p>

<p>Certification authority (CA): The issuer of certificates and (usually) certificate revocation lists
(CRLs). It may also support a variety of administrative functions, although these are often
delegated to one or more Registration Authorities.</p>

<p>Registration authority (RA): An optional component that can assume a number of
administrative functions from the CA. The RA is often associated with the End Entity registration
process, but can assist in a number of other areas as well.</p>

<p>CRL issuer: An optional component that a CA can delegate to publish CRLs.</p>

<p>Repository: A generic term used to denote any method for storing certificates and CRLs so that
they can be retrieved by End Entities.</p>