# Integration of the Phase 2 toolchains (SQA plan v2, section 4.3)

Week 7: the four Phase 2 configurations were compared and integrated in this repository
through change request CR-1 (issue → branch `ci/integrate-group-toolchain` → pull request → checks → merge).

| Tool / setting | Osama (Set-up B) | Tayseer (Set-up A) | Abdullah (Set-up B) | Ubay (EasyOrder-Pay, JS) | Kept | Reason |
|---|---|---|---|---|---|---|
| Base pipeline | 4 jobs, gate as code, composer audit, Trivy, dependency review | 5 jobs, self-hosted Sonar runner | 4 jobs, tests in Docker | 3 jobs, Node | **Osama** | Most complete pipeline already proven green and blocking (PR #12) |
| SonarQube set-up | Cloud + `ci/sonar-gate.php` | Community Build on own PC + `sonar-setup.sh` (custom gate/profile via API) | Cloud, keys in repo variables | none | **B (Cloud) + gate as code** | Analyses every PR without a member's PC being on; free plan limits handled by the script |
| `sonar.projectVersion` | missing | 1.1.0 | 0.1.0 | – | **added (2.0.0)** | Without it the "previous version" new-code period never restarts |
| Custom quality profile rules | not possible on Free | S138, S104, S1142, S1067 on; WordPress rules off | – | – | **documented as design** | Applied by `sonar-setup.sh` if the group moves to Set-up A or a plan with custom profiles |
| Trivy | tag 0.35.0, CRITICAL fails | SHA of v0.36.0, SARIF, CRITICAL+HIGH fail | SHA of v0.36.0, CRITICAL fails | tag **0.28.0** (compromised range), never fails | **SHA of v0.36.0 + SARIF, CRITICAL fails** | A SHA cannot be moved; HIGH stays reported (Security tab) because unfixed base-image HIGHs would block every PR |
| Commit convention | documented only | `commit-convention` job | – | – | **Tayseer's job** | Enforces Conventional Commits automatically (PDCA cycle, TE3) |
| Branch protection | UI, approvals 0 | `protect-main.sh`, approvals 1, code owners | UI | UI | **script + approvals 1** | Protection as code; closes deviation D2 of Phase 2 |
| Dockerfile | multi-stage, check stage, HEALTHCHECK | same + `Error-Mode=any` | test stage runs PHPUnit + coverage | nginx-unprivileged | **Osama + Error-Mode=any** | Security upgrade cannot be skipped silently; Abdullah's test stage planned for the next cycle |
| SBOM | – | – | – | – | **new (anchore/sbom-action, SHA-pinned)** | Trend adopted: software supply-chain security |
| Board | 7 columns | – | – | doc only | **Osama** | Matches the designed defect lifecycle |
| Templates, CODEOWNERS | yes | yes | – | yes | **Osama + all members as owners** | Change control board = the four members |
