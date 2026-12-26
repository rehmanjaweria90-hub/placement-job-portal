# Job Portal: Technical Design

## 1. Requirements and User Stories
### Modules (proposed)
1. Authentication and Accounts
2. Candidate Profile and Resume
3. Skills Management
4. Company Profile and Verification
5. Job and Internship Management
6. Search and Filtering
7. Job Applications
8. Application Status Tracking
9. Notifications
10. Saved Jobs and Alerts
11. Dashboards and Reports
12. Admin Moderation and Activity Logs
### User Stories
| ID | Module | Persona | User story | Tag |
|----|--------|---------|------------|-----|
| US-01 | 1. Authentication | Candidate | As a candidate, I want to register and log in, so that I can apply for jobs. | Mandatory |
| US-02 | 4. Company Profile | Employer | As an employer, I want to create my company profile, so that candidates know who is hiring. | Mandatory |
| US-03 | 4. Company Profile | Admin | As an admin, I want to verify companies, so that fake companies cannot post jobs. | Mandatory |
| US-04 | 2. Candidate Profile | Candidate | As a candidate, I want to upload my resume, so that employers can see my experience. | Mandatory |
| US-05 | 3. Skills | Candidate | As a candidate, I want to add my skills, so that I can find matching jobs. | Mandatory |
| US-06 | 5. Job Management | Employer | As an employer, I want to post a job with details , so that a candidate can apply easily . | Mandatory |
| US-07 | 6. Search | Candidate | As a candidate, I want to search jobs near me, so that I can join easily. | Mandatory |
| US-08 | 7. Applications | Candidate | As a candidate, I want to submit my application on time, so that I can be considered for the job. | Mandatory |
 | US-09 | 8. Status Tracking | Candidate | As a candidate, I want to check my application status, so that I know what happens next. | Mandatory |
| US-10 | 9. Notifications | Employer | As an employer, I want to be notified of new applications, so that I can respond quickly. | Mandatory |
| US-11 | 10. Saved Jobs | Candidate | As a candidate, I want to save a job, so that I can apply for it later. | Stretch |
| US-12 | 11. Dashboards | Employer | As an employer, I want to see all my applicants in one place, so that I can manage them easily. | Mandatory |
| US-13 | 12. Admin Moderation | Admin | As an admin, I want to remove fake job posts, so that candidates are not cheated. | Mandatory |
## 2. Database ERD and Indexing
```mermaid
erDiagram
    users ||--o| candidate_profiles : has
    users ||--o| companies : owns
    users ||--o{ notifications : receives
    users ||--o{ activity_logs : performs
    users ||--o{ application_status_histories : changes
    companies ||--o{ opportunities : posts
    opportunities ||--o{ opportunity_skill : requires
    skills ||--o{ opportunity_skill : tagged_in
    candidate_profiles ||--o{ candidate_skill : has
    skills ||--o{ candidate_skill : held_in
    candidate_profiles ||--o{ applications : submits
    opportunities ||--o{ applications : receives
    applications ||--o{ application_status_histories : tracks

    users {
        bigint id PK
        string email UK
        string role
    }
    candidate_profiles {
        bigint id PK
        bigint user_id FK, UK
        string city
        int experience_years
    }
    companies {
        bigint id PK
        bigint owner_id FK, UK
        string slug UK
        string verification_status
    }
    opportunities {
        bigint id PK
        bigint company_id FK
        string title
        string type
        string city
        string status
        datetime published_at
    }
    skills {
        bigint id PK
        string name UK
    }
    opportunity_skill {
        bigint opportunity_id PK, FK
        bigint skill_id PK, FK
    }
    candidate_skill {
        bigint candidate_profile_id PK, FK
        bigint skill_id PK, FK
    }
    applications {
        bigint id PK
        bigint candidate_profile_id FK
        bigint opportunity_id FK
        string status
    }
    application_status_histories {
        bigint id PK
        bigint application_id FK
        bigint changed_by FK
        string to_status
    }
    notifications {
        uuid id PK
        string notifiable_type
        bigint notifiable_id
        datetime read_at
    }
    activity_logs {
        bigint id PK
        bigint actor_id FK
        string action
    }
```

### Unique constraints
- `applications (candidate_profile_id, opportunity_id)`: a candidate cannot apply twice to the same job.

### Composite indexes
| Table | Columns | Used for |
|---|---|---|
| opportunities | status, type, city, published_at | Filtering jobs |
| candidate_profiles | city, experience_years | Searching candidates |
| candidate_skill | skill_id, candidate_profile_id | Finding candidates by skill |
| opportunity_skill | skill_id, opportunity_id | Finding jobs by skill |
| applications | opportunity_id, status | Employer's applicant list |
 
 ### Normalization (3NF)
- Skills are stored once and linked through pivot tables, with no comma-separated values.
- `applications` does not store `company_id`, because we get it from `opportunities`.

### Other unique constraints
- `users.email`, `companies.slug` and `skills.name` cannot repeat.
- `candidate_profiles.user_id` and `companies.owner_id` allow one profile or company per user.
## 3. RBAC Matrix
| Action | Candidate | Employer | Admin |
|---|---|---|---|
| Browse jobs | Yes | Yes | Yes |
| Edit candidate profile | Own only | No | No |
| Create or edit company | No | Own only | No |
| Verify company | No | No | Yes |
| Post or close job | No | Own company, if verified | No |
| Remove fake job | No | No | Yes |
| Apply for job | Yes | No | No |
| View applications | Own only | For own jobs | Yes |
| Change application status | No | For own jobs | No |
| Manage skill list | No | No | Yes |
| View activity logs | No | No | Yes |

These rules are enforced by Laravel Policies. A guest gets 401, and a logged-in user without permission gets 403.

## 4. System Architecture
```mermaid
flowchart TD
    A[Vue 3 pages] --> B[Inertia web routes]
    C[API clients] --> D[REST API routes /api/v1]
    B --> E[Laravel Policies]
    D --> E
    E --> F[Service classes]
    F --> G[(MySQL)]
    F --> H[Queued Jobs]
    H --> I[Emails and notifications]
```

A user clicks on a Vue 3 page and the request goes to a route. Outside apps use `/api/v1`. The input is validated, a Policy checks permission, and a Service saves to MySQL. Slow tasks such as emails go to a Queued Job.

## 5. Six-Week Plan, Risks and Dataset
| Week | Deliverables | Main risk | Solution |
|---|---|---|---|
| 1 | Setup and design document | Design mistakes | Early mentor review |
| 2 | Login, roles, profiles, companies | Wrong permissions | Test each role |
| 3 | Jobs, skills, search | Slow search | Indexes and EXPLAIN |
| 4 | Applications and tracking | Duplicate applications | Unique constraint |
| 5 | Notifications, dashboards, admin | Failed jobs | Retry failed jobs |
| 6 | Testing and deployment | Running out of time | Mandatory features first |

### Synthetic Dataset Plan
Laravel factories and seeders will create 500 candidates, 50 companies, 300 jobs, 50 skills, 2,000 applications and 1 admin. All data is fake, and emails use `@example.test`.