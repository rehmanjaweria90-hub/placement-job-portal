# Job Portal REST API (v1)

Environment variables: `{{base_url}}` (example `http://127.0.0.1:8000/api/v1`) and `{{token}}`.
Send `Accept: application/json`. Protected routes need `Authorization: Bearer {{token}}`.

## Endpoints

| Method and path | Access | Success | Errors |
|---|---|---|---|
| POST /auth/login | Public | 200 | 401, 403 suspended, 422, 429 |
| POST /auth/logout | Logged in | 200 | 401 |
| GET /opportunities | Public | 200 | |
| GET /opportunities/{id} | Public | 200 | 404 |
| POST /opportunities | Verified employer | 201 | 401, 403, 422 |
| PUT /opportunities/{id} | Owner | 200 | 401, 403, 404, 422 |
| DELETE /opportunities/{id} | Owner | 200 | 401, 403, 404 |
| GET /candidate/profile | Candidate | 200 | 401, 403, 404 |
| PUT /candidate/profile | Candidate | 200, or 201 when first created | 401, 403, 422 |
| POST /opportunities/{id}/apply | Candidate | 201 | 401, 403, 404, 409, 422 no profile |
| GET /applications | Candidate or employer | 200 | 401, 403 |

## Request bodies

Login: `{"email": "candidate1@example.test", "password": "password"}`

Opportunity (POST and PUT): `title`, `description`, `type` (job, internship) and `status` (draft, active, closed) are required. `city` is optional.

Profile: `headline`, `city`, `experience_years`, `skills` (IDs), `educations` and `experiences`.

## Response envelopes

Responses are shaped by Laravel API Resources, so password hashes are never returned.

Login:
```json
{"data": {"id": 3, "name": "Test User", "email": "candidate1@example.test", "role": "candidate"}, "token": "..."}
```

Lists are paginated: `{"data": [], "links": {}, "meta": {}}`

Application:
```json
{"data": {"id": 21, "status": "submitted", "applied_at": "...", "opportunity": {"id": 1, "title": "Teacher"}, "candidate_name": "Test User"}}
```

## Error contract

| Code | Body |
|---|---|
| 401 | `{"message": "Unauthenticated."}` |
| 403 | `{"message": "This action is unauthorized."}` |
| 409 | `{"message": "You have already applied."}` |
| 422 | `{"message": "...", "errors": {"email": ["The email field is required."]}}` |

## Postman assertion scripts

```javascript
pm.test("Status is correct", () => pm.response.to.have.status(201));

// In the login request: save the token
pm.environment.set("token", pm.response.json().token);
```

## Verification evidence

![Login 200](screenshots/1-login-200.png)
![Job list 200](screenshots/2-jobs-200.png)
![Apply 201](screenshots/03-apply-201.png)
![Duplicate 409](screenshots/4-duplicate-409.png)
![Guest 401](screenshots/5-guest-401.png)
![Validation 422](screenshots/6-validation-422.png)
![Forbidden 403](screenshots/07-forbidden-403.png)

Prepared with guidance and code from an AI assistant.