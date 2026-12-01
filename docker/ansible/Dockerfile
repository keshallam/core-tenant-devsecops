# ==========================================================================
#  Kontainer alat Ansible (control node) untuk otomasi respons insiden.
#  Ansible tidak berjalan native di Windows, jadi dijalankan di kontainer ini
#  dan mengendalikan Docker di laptop lewat Docker socket.
#
#  Build : docker build -t core-tenant/ansible:local docker/ansible
#  Pakai : tools\ansible.ps1 -Playbook <nama>
# ==========================================================================
FROM python:3.12-alpine

# checkov:skip=CKV_DOCKER_3: kontainer alat sekali-jalan (--rm) yang harus mengakses Docker socket sebagai root; tidak melayani jaringan
# checkov:skip=CKV_DOCKER_2: kontainer sekali-jalan, bukan layanan berumur panjang, sehingga health check tidak relevan
RUN apk add --no-cache docker-cli docker-cli-compose docker-cli-buildx \
 && pip install --no-cache-dir "ansible-core==2.18.*"

ENV ANSIBLE_HOST_KEY_CHECKING=True \
    ANSIBLE_LOCALHOST_WARNING=False \
    ANSIBLE_STDOUT_CALLBACK=default \
    ANSIBLE_NOCOLOR=False

WORKDIR /project
HEALTHCHECK NONE
# Sengaja tanpa USER non-root: kontainer alat sekali-jalan (--rm) yang harus memakai
# Docker socket (root:root di Docker Desktop). Risiko dicatat di threat model (#40).
# nosemgrep: missing-user-entrypoint
ENTRYPOINT ["ansible-playbook", "-i", "localhost,", "-c", "local"]
