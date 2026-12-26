# Changelog

All notable changes to this repository are listed here.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/) and the project uses
[Semantic Versioning](https://semver.org/): MAJOR.MINOR.PATCH.
- MAJOR: a change that breaks the database or page contract with the group (Phase 3 integration)
- MINOR: a new feature or a new quality control (backward compatible)
- PATCH: a defect fix

## [Unreleased]

## [2.0.0] - 2026-12-26

Group repository of Group 2 (ScanServe). The four Phase 2 toolchains are integrated (SQA plan v2).
MAJOR because the repository, SonarQube project and required checks changed for the whole group.

### Added
- `commit-convention` job: pull-request titles must follow Conventional Commits (from Tayseer).
- Trivy report uploaded to the GitHub Security tab (SARIF) (from Tayseer).
- SBOM of the image in SPDX format on every run (trend: software supply-chain security).
- `scripts/protect-main.sh`: branch protection as code, 1 approval required (from Tayseer).
- `docs/sqa/integration-decisions.md`: which configuration was kept for each tool and why.

### Changed
- Trivy pinned to the commit SHA of v0.36.0 instead of a tag (from Tayseer and Abdullah).
- `sonar.projectVersion` added so the new-code period restarts at every release (from Tayseer and Abdullah).
- Dockerfile: `apt-get update -o APT::Update::Error-Mode=any` (from Tayseer).
- CODEOWNERS: all four members form the change control board.

### Fixed
- DEF-1 #5, DEF-2 #6: setup-php and sonarqube-scan-action pinned to commit SHAs (PR #10).
- DEF-3 #7: trivy-action pinned to the commit SHA of v0.36.0 (PR #4).
- DEF-5 #9: cart table headers have a scope (WCAG 2.2 SC 1.3.1) (PR #11).
- DEF-6 #14: splitByItems blocked by the quality gate (0% coverage), fixed with 6 tests (PR #13).
- DEF-7 #15: Subresource Integrity on Bootstrap and qrcodejs (PR #16).

### Added (features)
- CR-2 #12: `BillCalculator::splitByItems()` – Smart Group Bill by items, ported from Ubay's Phase 2 code (PR #13).

### Documentation
- `docs/sqa/audit-2026-12-26.md`: configuration and security audit (IEEE 1028) with findings and actions.
- `docs/sqa/process-metrics.md`: SonarQube, defect and delivery metrics of Phase 3.
- CONTRIBUTING.md: rules for CI actions (result of the PDCA cycle).

## [1.2.0] - 2026-12-17

### Added
- `BillCalculator` service: subtotal, 10% service charge, total and equal split of the bill (#11, risk R-03).
- 8 unit tests for `BillCalculator`; coverage on new code 100%.

### Fixed
- #13: the first version had no tests and was blocked by the quality gate (coverage on new code 0%).
## [1.1.0] - 2026-12-17

SQA course 603490, Phase 2: the quality toolchain designed in the SQA plan v1 is implemented.

### Added
- GitHub Actions quality pipeline `.github/workflows/quality.yml`: build, PHP syntax check,
  PHPUnit with coverage, coverage gate (70%), SonarQube Cloud analysis with quality gate,
  custom gate as code, composer audit, Docker build, Trivy image scan, dependency review.
- `ci/sonar-gate.php`: checks every condition of the Phase 1 quality gate design with the SonarQube Web API.
- `sonar-project.properties` for SonarQube Cloud (Set-up B), coverage and test reports imported.
- Change control: `CODEOWNERS` (change control board), pull-request template, defect and change-request
  issue templates, `CONTRIBUTING.md` (branch names, Conventional Commits, versioning).
- `dependabot.yml` for Composer, Docker and GitHub Actions; `ci/setup-labels.sh` for severity/priority labels.
- `HEALTHCHECK` in the Docker image.

### Changed
- `Dockerfile`: real multi-stage build; a "check" stage verifies PHP syntax and only runtime folders
  are copied to the final image; Apache and PHP versions hidden.
- `docker-compose.yml`: source folders mounted read-only, phpMyAdmin bound to 127.0.0.1 only,
  restart policy for the web service.

### Removed
- `azure-pipelines.yml`: the CI of this course is GitHub Actions (SQA plan section 10).
  The Azure pipeline stays in the original repository of course 603406.

## [1.0.0] - 2026-12-17

Baseline copied from the group project: US-01 View Menu, US-02 Place Order,
US-04 Track Order Status, US-06 Estimate Waiting Time, with 43 unit tests.
