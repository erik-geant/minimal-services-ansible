# Managed by the hpc_reporting role (minimal-services-ansible).
FROM python:3.12-slim-bookworm

ARG HPC_REPORTING_VERSION
ARG APP_UID
# The package index that has eurohpc-reporting-provider. pip reads it from the
# environment.
ARG PIP_EXTRA_INDEX_URL

ENV PYTHONDONTWRITEBYTECODE=1 \
    PYTHONUNBUFFERED=1 \
    PIP_NO_CACHE_DIR=1 \
    PIP_DISABLE_PIP_VERSION_CHECK=1

RUN pip install "eurohpc-reporting-provider[deployment]==${HPC_REPORTING_VERSION}"

RUN groupadd --gid "${APP_UID}" app \
    && useradd --uid "${APP_UID}" --gid app --no-create-home --shell /usr/sbin/nologin app

COPY run.sh /opt/hpc-reporting/run.sh

USER app
WORKDIR /tmp
CMD ["sh", "/opt/hpc-reporting/run.sh"]
