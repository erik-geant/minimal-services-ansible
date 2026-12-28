# minimal-services-ansible

## Overview

Ansible config/roles for provisioning minimal instances of critical services

## Getting Started

### create a key

```
ssh-keygen
```

save it in `~/.ssh/surf-tmp-infra`

### provision the public key

get someone who's key is already provisioned to run the playb ook

### test

```
ansible all -i surf.yml -m ping
```
