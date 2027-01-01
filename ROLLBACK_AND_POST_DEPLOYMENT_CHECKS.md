# Rollback and Post-Deployment Verification

This guide provides a repeatable checklist for validating a deployment and recovering when the release is unhealthy.

## Before deployment

- Identify the release commit and record the currently deployed version.
- Confirm the target environment and maintenance window.
- Verify that required environment variables and secrets are configured in the deployment platform.
- Check database migration compatibility. Prefer backward-compatible, expand-and-contract migrations.
- Confirm that the previous known-good artifact or image is still available.
- Define the health checks and key user journeys that must pass after release.

## Deployment verification

1. Confirm that the deployment job completed successfully.
2. Check application startup logs for configuration, dependency, and migration errors.
3. Request the application's health endpoint and confirm an expected success response.
4. Exercise one read path and one write path using a safe test record where possible.
5. Check error rate, latency, CPU, memory, and dependency availability.
6. Confirm that the deployed version or commit matches the intended release.

Do not treat a successful build as proof that the production deployment is healthy.

## Rollback decision

Consider rollback when a release causes sustained elevated errors, failed critical user journeys, data corruption, or a significant availability or latency regression.

Before rolling back, determine whether the issue is caused by the application, infrastructure, configuration, or a database change. Avoid an automatic database downgrade unless the migration has a tested reverse path.

## Rollback procedure

1. Pause further deployments and communicate the incident to the responsible team.
2. Select the last known-good immutable artifact or image by version or digest.
3. Redeploy that artifact using the normal deployment mechanism.
4. Restore the previous configuration only if the new configuration caused the issue.
5. Run the health checks and critical user journeys again.
6. Monitor metrics and logs until service behavior is stable.
7. Record the rollback commit, artifact identifier, timestamps, and observed impact.

## After recovery

- Preserve relevant logs and deployment output.
- Open a tracked follow-up for the root cause and corrective action.
- Add a regression test or deployment guard where practical.
- Document any manual action so the next deployment is reproducible.

## Completion criteria

A deployment is considered verified only when the expected version is running, health checks pass, critical user journeys work, and monitoring shows no release-related regression.
