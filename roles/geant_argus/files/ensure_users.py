# Managed by the geant_argus role (minimal-services-ansible).
"""Create or update the local Argus users.

Usage: python ensure_users.py <users.json>

The file holds a list of users:
    {"username": ..., "password": ..., "groups": [...],
     "superuser": false, "source_system": false}

Users that are not in the file are left alone. Every change is printed on a
line that starts with CHANGED, so Ansible can tell whether anything changed.
"""

import json
import sys

import django

django.setup()

from argus.auth.models import User  # noqa: E402
from argus.incident.models import (  # noqa: E402
    Acknowledgement,
    SourceSystem,
    SourceSystemType,
    get_or_create_default_instances,
)
from django.contrib.auth.models import Group, Permission  # noqa: E402
from django.contrib.contenttypes.models import ContentType  # noqa: E402

# The groups that may write in geant-argus (geant_argus.auth). They get the
# same rights on acknowledgements as in the initial_setup command of geant-argus.
WRITE_GROUPS = {"admin", "noc", "servicedesk"}


def changed(message):
    print(f"CHANGED {message}")


def ensure_group(name):
    group, created = Group.objects.get_or_create(name=name)
    if created:
        changed(f"group {name}: created")
    if name in WRITE_GROUPS:
        content_type = ContentType.objects.get_for_model(Acknowledgement)
        wanted = set(
            Permission.objects.filter(
                content_type=content_type,
                codename__in=[
                    f"{action}_acknowledgement" for action in ("add", "change", "view", "delete")
                ],
            )
        )
        missing = wanted - set(group.permissions.all())
        if missing:
            group.permissions.add(*missing)
            changed(f"group {name}: acknowledgement permissions")
    return group


def ensure_user(spec):
    username = spec["username"]
    superuser = bool(spec.get("superuser", False))
    changes = []

    user, created = User.objects.get_or_create(
        username=username, defaults={"first_name": username.capitalize()}
    )
    if created:
        changes.append("created")
    if not user.check_password(spec["password"]):
        user.set_password(spec["password"])
        if not created:
            changes.append("password")
    if user.is_superuser != superuser or user.is_staff != superuser:
        user.is_superuser = user.is_staff = superuser
        changes.append("superuser" if superuser else "not superuser")
    if not user.is_active:
        user.is_active = True
        changes.append("active")
    user.save()

    groups = {ensure_group(name) for name in spec.get("groups", [])}
    if set(user.groups.all()) != groups:
        user.groups.set(groups)
        changes.append("groups " + ",".join(sorted(g.name for g in groups)))

    if spec.get("source_system"):
        source_type, _ = SourceSystemType.objects.get_or_create(name=username)
        _, source_created = SourceSystem.objects.get_or_create(
            name=username, type=source_type, user=user
        )
        if source_created:
            changes.append("source system")

    if changes:
        changed(f"user {username}: {', '.join(changes)}")


def main(filename):
    with open(filename) as f:
        users = json.load(f)

    # Argus' own source system and user, as in its initial_setup command.
    if not User.objects.filter(username="argus").exists():
        changed("user argus: created")
    get_or_create_default_instances()

    for spec in users:
        ensure_user(spec)


if __name__ == "__main__":
    main(sys.argv[1])
