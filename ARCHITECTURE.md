# ToolsWallet application architecture

ToolsWallet uses a three-layer Laravel architecture. Requests move inward from the web interface, through application logic, to persistence and external services. Responses return through the same layers.

```mermaid
flowchart LR
    Visitor[Visitor or signed-in user]
    subgraph Presentation[1. Presentation]
        Routes[Web routes and middleware]
        Controllers[HTTP controllers]
        Views[Blade pages and Alpine UI]
    end
    subgraph Application[2. Application]
        Services[Application services]
        Jobs[Queued jobs]
        Validation[Validation, authorization, and rate limits]
    end
    subgraph Infrastructure[3. Infrastructure]
        Models[Eloquent models]
        Database[(SQL database)]
        Storage[Temporary and public file storage]
        Providers[Configured external APIs and media tools]
    end
    Visitor --> Routes --> Controllers --> Validation --> Services
    Controllers --> Views --> Visitor
    Services --> Models --> Database
    Services --> Jobs
    Jobs --> Storage
    Jobs --> Providers
```

## Layer responsibilities

1. **Presentation** — `routes/web.php`, `app/Http/Controllers`, `app/Http/Middleware`, and `resources/views`. Routes select an endpoint, middleware applies request-wide checks, controllers validate and shape HTTP requests, and Blade renders pages. UI code should not connect directly to the database or external APIs.
2. **Application** — `app/Services`, `app/Jobs`, and tool-specific validation and authorization. This layer owns workflows such as SEO analysis, telemetry, media processing, cleanup, and platform integrations. It should receive validated inputs and return results or explicit failures.
3. **Infrastructure** — `app/Models`, `database/migrations`, database configuration, `storage`, and configured external clients. This layer owns persistence and I/O. Credentials belong in environment configuration, never in views or committed source.

## Security boundaries in the current app

- Authentication regenerates the session after login; login attempts are throttled; protected admin routes require an active admin account.
- Tool requests use validation, rate-limit checks, and tool availability checks. Video URL retrieval has public-address validation intended to prevent requests to private network hosts.
- Video uploads and outputs are stored in temporary application storage and are cleaned up after the configured expiry. Database job records have a separate lifetime.
- Visit telemetry keeps a keyed IP hash and referrer host, while video jobs store the request IP and source URL. Avoid placing secrets or private content in tool metadata.
- Security headers are applied by middleware. Production deployments must also configure HTTPS, secure cookies, restricted filesystem permissions, secret management, database backups, and a monitored contact channel.

## Change rules

- Keep authorization and input validation on the server; hiding a button is not access control.
- Keep credentials and signing keys in deployment secrets and rotate exposed values.
- Bound uploads, remote fetches, and expensive jobs; enforce timeouts and cleanup in the application layer.
- Minimize personal data in logs and metadata. Define retention and deletion behavior for each stored record type before operating with real users.
- Treat the privacy page as operational documentation: update it when data flows, vendors, or retention settings change.
