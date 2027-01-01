#!/usr/bin/env python3
"""Remove named alerts from downloaded Prometheus rule files.

The raven role downloads the rule files from the raven repository and then
drops the alerts that cannot work in this environment (see
raven_removed_alerts in defaults/main.yml and the README).

Usage: filter_rules.py RULES_DIR [ALERT_NAME ...]
"""

import sys
from pathlib import Path

import yaml


def main() -> int:
    rules_dir = Path(sys.argv[1])
    remove = set(sys.argv[2:])
    for path in sorted(rules_dir.glob("*.yml")):
        data = yaml.safe_load(path.read_text())
        changed = False
        for group in data.get("groups", []):
            rules = group.get("rules", [])
            kept = [rule for rule in rules if rule.get("alert") not in remove]
            if len(kept) != len(rules):
                group["rules"] = kept
                changed = True
        if changed:
            path.write_text(yaml.safe_dump(data, sort_keys=False))
            print(f"updated {path.name}")
    return 0


if __name__ == "__main__":
    sys.exit(main())
