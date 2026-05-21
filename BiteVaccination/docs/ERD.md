# Database ERD — Bite Vaccination System

## Entity Relationship Diagram

```mermaid
erDiagram
    users ||--o| patients : "has"
    patients ||--o{ animal_bites : "has"
    patients ||--o{ appointments : "books"
    patients ||--o{ vaccinations : "receives"
    patients ||--o| treatment_progress : "tracks"
    users ||--o{ appointments : "staff"
    users ||--o{ vaccinations : "administers"
    users ||--o{ activity_logs : "performs"
    users ||--o{ notifications : "receives"
    vaccine_inventory ||--o{ vaccinations : "supplies"

    users {
        int id PK
        string username UK
        string email UK
        string password
        string full_name
        enum role
        string phone
    }

    patients {
        int id PK
        int user_id FK
        string patient_id UK
        string first_name
        string last_name
        date birth_date
        string phone
    }

    appointments {
        int id PK
        int patient_id FK
        int staff_id FK
        date appointment_date
        time appointment_time
        enum status
    }

    vaccinations {
        int id PK
        int patient_id FK
        int administered_by FK
        enum vaccine_type
        int dose_number
        date administration_date
        enum status
    }
```

## Tables

| Table | Purpose |
|-------|---------|
| `users` | Login accounts (admin, staff, receptionist, patient) |
| `patients` | Patient demographics linked to user accounts |
| `animal_bites` | Bite incident details |
| `appointments` | Scheduled visits |
| `vaccinations` | Vaccine doses and status |
| `treatment_progress` | Multi-dose treatment tracking |
| `vaccine_inventory` | Stock and batches |
| `notifications` | User notifications |
| `activity_logs` | Audit trail |

Full SQL: `database/create_tables.sql`
