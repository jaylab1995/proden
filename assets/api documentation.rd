API: https://api.extest.link → https://dev-empowerex-api.dswd5.com
App: https://app.extest.link  → https://dev-empowerex.dswd5.com
API Docs: https://api.extest.link/docs/api#/ → https://dev-empowerex-api.dswd5.com/docs/api#/

Production /v1/login Response (Reference):

```
{
  "user": {
    "id": 52,
    "email": "jay.labrador1995@gmail.com",
    "email_verified_at": null,
    "terms_accepted_at": null,
    "employee": {
      "id": 2779,
      "full_name": "LABRADOR JAY MADRONIO",
      "active": null,
      "salary": null,
      "employment_status": "CONTRACT OF SERVICE",
      "official_station": {
        "id": 69,
        "location": "Embarcadero de Legazpi Third Floor"
      },
      "position": { "id": 7, "name": "COMPUTER MAINTENANCE TECHNOLOGIST III" },
      "parenthetical_title": { "id": null, "title": "" },
      "personal_info": { "id": 51, "id_number": "05-12038" },
      "designations": [],
      "signature_url": null,
      "organizational_unit": { "type": null, "data": null }
    },
    "roles": ["standard_user"],
    "permissions": [
      "create_personal_info",
      "view_personal_info",
      "update_personal_info",
      "delete_personal_info",
      "create_address",
      "view_address"
      // ... more permissions ...
    ]
  },
  "access_token": "<JWT access token>",
  "refresh_token": "<refresh token>",
  "token_type": "Bearer",
  "expires_in": 31536000
}
```

---

Dev Environment /v1/login Response (for reference):

```
{
  "data": {
    "id": 52,
    "email": "jay.labrador1995@gmail.com",
    "email_verified_at": null,
    "terms_accepted_at": null,
    "employee": {
      "id": 2779,
      "full_name": "LABRADOR JAY MADRONIO",
      "active": null,
      "salary": null,
      "employment_status": "CONTRACT OF SERVICE",
      "official_station": {
        "id": 69,
        "location": "Embarcadero de Legazpi Third Floor"
      },
      "position": { "id": null, "name": "" },
      "parenthetical_title": { "id": null, "title": "" },
      "personal_info": { "id": 51, "id_number": "05-12038" },
      "designations": [],
      "signature_url": null,
      "organizational_unit": { "type": null, "data": null }
    },
    "roles": ["standard_user"],
    "permissions": [
      "create_personal_info",
      "view_personal_info",
      "update_personal_info",
      "delete_personal_info",
      "create_address",
      "view_address"
      // ... more permissions ...
    ]
  },
  "access_token": "<JWT access token>",
  "refresh_token": "<refresh token>",
  "token_type": "Bearer",
  "expires_in": 31536000
}
```

Production /v1/login Response (Full Reference):

```
{
  "user": {
    "id": 52,
    "email": "jay.labrador1995@gmail.com",
    "email_verified_at": null,
    "terms_accepted_at": null,
    "employee": {
      "id": 2779,
      "full_name": "LABRADOR JAY MADRONIO",
      "active": null,
      "salary": null,
      "employment_status": "CONTRACT OF SERVICE",
      "official_station": {
        "id": 69,
        "location": "Embarcadero de Legazpi Third Floor"
      },
      "position": { "id": 7, "name": "COMPUTER MAINTENANCE TECHNOLOGIST III" },
      "parenthetical_title": { "id": null, "title": "" },
      "personal_info": { "id": 51, "id_number": "05-12038" },
      "designations": [],
      "signature_url": null,
      "organizational_unit": { "type": null, "data": null }
    },
    "roles": ["standard_user"],
    "permissions": [
      "create_personal_info",
      "view_personal_info",
      "update_personal_info",
      "delete_personal_info",
      "create_address",
      "view_address",
      "update_address",
      "delete_address",
      "create_civil_service",
      "view_civil_service",
      "update_civil_service",
      "delete_civil_service",
      "create_education",
      "view_education",
      "update_education",
      "delete_education",
      "create_family",
      "view_family",
      "update_family",
      "delete_family",
      "create_reference",
      "view_reference",
      "update_reference",
      "delete_reference",
      "create_timelog",
      "view_timelog",
      "update_timelog",
      "delete_timelog",
      "create_training",
      "view_training",
      "update_training",
      "delete_training",
      "create_voluntary_work",
      "view_voluntary_work",
      "update_voluntary_work",
      "delete_voluntary_work",
      "create_work_experience",
      "view_work_experience",
      "update_work_experience",
      "delete_work_experience",
      "create_other_info",
      "view_other_info",
      "update_other_info",
      "delete_other_info",
      "view_own_personal_info",
      "update_own_personal_info",
      "delete_own_personal_info",
      "view_own_address",
      "update_own_address",
      "delete_own_address",
      "view_own_timelog",
      "update_own_timelog",
      "delete_own_timelog",
      "view_own_work_experience",
      "update_own_work_experience",
      "delete_own_work_experience",
      "view_own_training",
      "update_own_training",
      "delete_own_training",
      "view_own_civil_service",
      "update_own_civil_service",
      "delete_own_civil_service",
      "view_own_education",
      "update_own_education",
      "delete_own_education",
      "view_own_reference",
      "update_own_reference",
      "delete_own_reference",
      "create_request_fulfillment",
      "view_own_request_fulfillment",
      "draft_request_fulfillment",
      "clone_request_fulfillment",
      "download_own_request_fulfillment",
      "view_own_family",
      "update_own_family",
      "delete_own_family",
      "view_own_voluntary_work",
      "update_own_voluntary_work",
      "delete_own_voluntary_work",
      "view_own_other_info",
      "update_own_other_info",
      "delete_own_other_info",
      "create_emergency_contact",
      "view_own_emergency_contact",
      "update_own_emergency_contact",
      "delete_own_emergency_contact",
      "view_own_position",
      "view_any_position",
      "update_own_position",
      "delete_own_position",
      "view_own_user",
      "update_own_user",
      "delete_own_user",
      "view_own_official_station",
      "view_any_official_station",
      "update_own_official_station",
      "delete_own_official_station",
      "view_own_organization",
      "update_own_organization",
      "delete_own_organization",
      "view_own_question",
      "update_own_question",
      "delete_own_question",
      "view_own_designation",
      "view_any_designation",
      "update_own_designation",
      "delete_own_designation",
      "update_signature"
    ]
  },
  "access_token": "<JWT access token>",
  "refresh_token": "<refresh token>",
  "token_type": "Bearer",
  "expires_in": 31536000
}
```

---

Dev Environment /v1/login Response (Full Reference):

```
{
  "data": {
    "id": 52,
    "email": "jay.labrador1995@gmail.com",
    "email_verified_at": null,
    "terms_accepted_at": null,
    "employee": {
      "id": 2779,
      "full_name": "LABRADOR JAY MADRONIO",
      "active": null,
      "salary": null,
      "employment_status": "CONTRACT OF SERVICE",
      "official_station": {
        "id": 69,
        "location": "Embarcadero de Legazpi Third Floor"
      },
      "position": { "id": null, "name": "" },
      "parenthetical_title": { "id": null, "title": "" },
      "personal_info": { "id": 51, "id_number": "05-12038" },
      "designations": [],
      "signature_url": null,
      "organizational_unit": { "type": null, "data": null }
    },
    "roles": ["standard_user"],
    "permissions": [
      "create_personal_info",
      "view_personal_info",
      "update_personal_info",
      "delete_personal_info",
      "create_address",
      "view_address"
      // ... more permissions ...
    ]
  },
  "access_token": "<JWT access token>",
  "refresh_token": "<refresh token>",
  "token_type": "Bearer",
  "expires_in": 31536000
}
```