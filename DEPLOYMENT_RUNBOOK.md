# Production Container Deployment Runbook

This runbook provides a repeatable checklist for deploying an application as a Docker container.

## Before deployment

- Confirm the application version and source revision.
- Review the Dockerfile and verify that the build context excludes local secrets and unnecessary files.
- Store credentials in the deployment environment or a secret manager; never bake them into the image.
- Confirm the required ports, environment variables, volumes, and external dependencies.

## Build and inspect

```bash
docker build -t my-application:<version> .
docker image inspect my-application:<version>
```

Use an explicit version tag rather than relying only on `latest`.

## Run and verify

```bash
docker run -d --name my-application   --restart unless-stopped   -p 8080:8080   my-application:<version>
docker ps
docker logs --tail=100 my-application
```

Replace the example image name, port, and application settings with values from the project.

## Post-deployment checks

1. Confirm the container is running.
2. Check application logs for startup errors.
3. Call the application's health endpoint, if available.
4. Verify expected functionality from outside the container.
5. Record the image tag and source revision used for the deployment.

## Rollback

Keep the previous known-good image available. If verification fails, stop the new container and redeploy the previous version using the same configuration. Investigate logs before retrying.

## Security and operations

- Run as a non-root user where supported.
- Avoid publishing unnecessary ports.
- Use read-only mounts for configuration that does not need writes.
- Configure resource limits and a health check appropriate to the application.
- Rotate credentials if they are accidentally exposed.
