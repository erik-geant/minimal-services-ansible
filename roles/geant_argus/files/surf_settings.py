# Managed by the geant_argus role (minimal-services-ansible).
# The geant-argus production settings, with the host names of this VM.
# geant_argus.settings.prod only allows names under .geant.org.
import os

from geant_argus.settings.prod import *  # noqa: F401, F403

# localhost and argus are for the health check and the notifier, which talk
# to Argus inside Docker.
ALLOWED_HOSTS = ["localhost", "127.0.0.1", "argus"] + [
    host for host in os.environ.get("GEANT_ARGUS_ALLOWED_HOSTS", "").split(",") if host
]
