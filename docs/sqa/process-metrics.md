# Process and product metrics – Phase 3 (data for the quality report and PDCA)

Source: GitHub issues/PRs and `git log` of this repository, SonarQube Cloud project `Osama-2005_ScanServe-SQA-Group2`.

## SonarQube (overall code, main)

| Measure | Baseline (automatic analysis, 26-12 14:07) | After integration (CI analysis, 26-12 15:22) | Objective |
|---|---|---|---|
| Security rating / issues | C / 8 | B / 3 (Low, SRI) → fixed by PR #16 | A (QO-04) |
| Reliability rating / issues | C / 2 | A / 0 | A (QO-02) |
| Maintainability rating | A | A | A (QO-06) |
| Coverage | not available | 97.8 % | ≥ 70 % (QO-05) |
| Duplications | 0.0 % | 0.0 % | ≤ 3 % (QO-06) |
| Quality gate | not computed | Passed | Passed |

## Defects (Phase 3)

| Defect | Severity | Opened | Closed | Time to fix |
|---|---|---|---|---|
| DEF-1 #5 | S2 | 14:37 | 15:00 (PR #10) | 23 min |
| DEF-2 #6 | S2 | 14:40 | 15:00 (PR #10) | 20 min |
| DEF-3 #7 | S2 | 14:42 | 15:01 (fixed by PR #4) | 19 min |
| DEF-4 #8 | S4 | 14:44 | 15:34 not planned (risk accepted) | – |
| DEF-5 #9 | S3 | 14:45 | 15:07 (PR #11) | 22 min |
| DEF-6 #14 | S2 | 15:17 | 15:22 (PR #13) | 5 min |
| DEF-7 #15 | S3 | 15:31 | 15:35 (PR #16) | 4 min |

- Mean time to fix (6 fixed defects): 93 / 6 = **15.5 min**; S2 mean 16.8 min.
- Defect density: 7 defects / 0.813 KLOC = **8.6 per KLOC**; product code only (DEF-5, 6, 7) = **3.7 per KLOC**.
- Found by: SonarQube 6, code review 1.

## Delivery metrics (DORA-style)

| Metric | Value |
|---|---|
| Lead time for changes (first commit → merge), Phase 3 PRs #4, #10, #11, #13, #16 | 5, 3, 4, 11, 3 min – median 4 min |
| Change failure rate (PRs whose first pipeline run failed) | 1 / 5 = 20 % (PR #13, blocked on purpose by the gate) |
| Time to restore (gate red → green on PR #13) | 6 min |
| Release frequency | v1.0.0 and v1.2.0 (17-12), v2.0.0 (27-12) |
| Conventional Commits | before Phase 2: 0 / 19 (0 %); Phase 2: 6 / 6; Phase 3: 5 / 5 (100 %, now enforced by `commit-convention`) |
