#!/bin/sh
# Managed by the hpc_reporting role (minimal-services-ansible).
# Updates the reporting database and writes the report, again and again.

while true; do
    wait_time="$INTERVAL"
    echo "hpc-reporting: run started"

    # The update reads the pSMA measurements from ClickHouse, so copy them first.
    # The update still works without new ones.
    python -m eurohpc_reporting_provider.psma_sync \
        --config /config.json --window "$PSMA_WINDOW" \
        || echo "hpc-reporting: FAILED to copy the pSMA measurements"

    if python -m eurohpc_reporting_provider.update --config /config.json; then
        python -m eurohpc_reporting_provider.report --config /config.json \
            --spreadsheet-filename "/reports/eurohpc_compliance_report_$(date +%Y%m%d).xlsx" \
            || echo "hpc-reporting: FAILED to write the report"
    else
        # After a reboot, for example, the database may not be ready yet.
        echo "hpc-reporting: FAILED to update the database"
        wait_time="$RETRY_INTERVAL"
    fi

    echo "hpc-reporting: run finished, next run in $wait_time"
    sleep "$wait_time"
done
