# Managed by the geant_argus role (minimal-services-ansible).
# One image for Argus, the argus-notifier and the dashboard alarms API, the
# same set of packages that the old Puppet setup put in one virtualenv.
# dashboard needs Python older than 3.12.
FROM python:3.11.18-slim-bookworm

ARG GEANT_ARGUS_VERSION
ARG ARGUS_SERVER_VERSION
ARG DASHBOARD_VERSION
ARG APP_UID
# The package index that has geant_argus and dashboard. pip reads it from the
# environment.
ARG PIP_EXTRA_INDEX_URL

ENV DEBIAN_FRONTEND=noninteractive \
    PYTHONDONTWRITEBYTECODE=1 \
    PYTHONUNBUFFERED=1 \
    PIP_NO_CACHE_DIR=1 \
    PIP_DISABLE_PIP_VERSION_CHECK=1

# Build tools and headers for psycopg2 and mysqlclient.
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
       build-essential pkg-config libpq-dev default-libmysqlclient-dev \
    && rm -rf /var/lib/apt/lists/*

RUN pip install \
    "geant_argus[prod]==${GEANT_ARGUS_VERSION}" \
    "argus-server[htmx]==${ARGUS_SERVER_VERSION}" \
    "dashboard[web]==${DASHBOARD_VERSION}"

COPY surf_settings.py ensure_users.py /opt/geant-argus/

ENV PYTHONPATH=/opt/geant-argus \
    DJANGO_SETTINGS_MODULE=surf_settings \
    STATIC_ROOT=/opt/geant-argus/static

# Whitenoise serves the static files from the image. The settings need these
# variables, but collectstatic does not use their values.
RUN SECRET_KEY=build-only \
    DATABASE_URL=postgresql://build@localhost/build \
    ARGUS_FRONTEND_URL=http://localhost \
    EMAIL_HOST=localhost \
    DEFAULT_FROM_EMAIL=noreply@localhost \
    GEANT_ARGUS_ALLOWED_HOSTS=localhost \
    django-admin collectstatic --noinput --verbosity 0

RUN groupadd --gid "${APP_UID}" argus \
    && useradd --uid "${APP_UID}" --gid argus --no-create-home --shell /usr/sbin/nologin argus

USER argus
WORKDIR /tmp
