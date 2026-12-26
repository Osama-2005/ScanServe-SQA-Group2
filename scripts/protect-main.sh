#!/usr/bin/env bash
# protect-main.sh - branch protection of main as code (SQA plan v2, section 6.2).
# Integrated from Tayseer's Phase 2 script; check names updated to the group pipeline.
# Needs the GitHub CLI logged in as the repository owner.
# Usage: bash scripts/protect-main.sh Osama-2005/ScanServe-SQA-Group2
# Run it after the quality workflow has run once, so GitHub knows the check names.
set -euo pipefail
REPO="${1:?Usage: scripts/protect-main.sh owner/repo}"

gh api -X PUT "repos/${REPO}/branches/main/protection" --input - <<'JSON'
{
  "required_status_checks": {
    "strict": true,
    "contexts": ["quality", "docker-security", "dependency-review", "commit-convention", "SonarCloud Code Analysis"]
  },
  "enforce_admins": true,
  "required_pull_request_reviews": {
    "required_approving_review_count": 1,
    "require_code_owner_reviews": false,
    "dismiss_stale_reviews": true
  },
  "restrictions": null,
  "required_linear_history": false,
  "allow_force_pushes": false,
  "allow_deletions": false,
  "required_conversation_resolution": true
}
JSON
echo "main is protected in ${REPO}"
