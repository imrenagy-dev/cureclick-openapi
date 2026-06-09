# CureClick API

[Magyar verzió](README.hu.md)

Medical appointment booking REST API. Built with Laravel 13 and PHP 8.3.

---

> **Important notice**
> The current implementation passes Laravel Form Request objects directly into the service layer.
> For more complex business logic, this should be replaced with DTOs (Data Transfer Objects)
> to properly separate validation from data transport and keep the service layer independent of the HTTP layer.

## What it does

- Manage doctors and patients
- Doctors set their available time windows (availabilities)
- Patients book appointments inside those windows
- See free slots for a doctor
- Filter a patient's appointments by status or date range

---

## Requirements

- PHP 8.3+
- Composer
- MySQL
- Laravel compatible web server (Laragon, XAMPP, or `php artisan serve`)

---

## Install

**1. Clone the project**

```bash
git clone https://github.com/imrenagy-dev/cureclick.git
AND/OR
git clone https://github.com/imrenagy-dev/cureclick-openapi.git
cd cureclick
```

**2. Install dependencies**

```bash
composer install
```

**3. Create the env file**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Set up the database**

Open `.env` and change these lines to match your MySQL:

```
DB_DATABASE=cureclick
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in MySQL:

```sql
CREATE DATABASE cureclick;
```

**5. Run migrations**

```bash
php artisan migrate
```

**6. (Optional) Load example data**

```bash
php artisan db:seed
```

This creates 10 doctors, 10 patients, 30 availabilities, and ~30 appointments.

---

## Run

With Laragon — just put the folder in `www/` and it works automatically at `http://cureclick.test`.

Without Laragon:

```bash
php artisan serve
```

API is available at `http://localhost:8000/api`.

---

## Endpoints

All requests need this header:

```
Accept: application/json
```

### Doctors

| Method | URL | What it does |
|--------|-----|--------------|
| GET | `/api/doctor` | List all doctors |
| GET | `/api/doctor/{id}` | Get one doctor |
| POST | `/api/doctor` | Create a doctor |
| PUT | `/api/doctor/{id}` | Update a doctor |
| DELETE | `/api/doctor/{id}` | Delete a doctor |

**Create doctor body:**
```json
{
    "name": "Dr. Gregory House",
    "email": "gregory.house@example.com",
    "speciality": "Diagnostic"
}
```

---

### Patients

| Method | URL | What it does |
|--------|-----|--------------|
| GET | `/api/patient` | List all patients |
| GET | `/api/patient/{id}` | Get one patient |
| POST | `/api/patient` | Create a patient |
| PUT | `/api/patient/{id}` | Update a patient |
| DELETE | `/api/patient/{id}` | Delete a patient |

**Create patient body:**
```json
{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "phone_number": "+1234567890"
}
```

---

### Availabilities

Doctors set the time windows when they are available.

| Method | URL | What it does |
|--------|-----|--------------|
| GET | `/api/availability` | List all availabilities |
| GET | `/api/availability/{id}` | Get one availability |
| POST | `/api/availability` | Create availability |

**Create availability body:**
```json
{
    "doctor_id": 1,
    "starts_at": "2026-07-01 08:00:00",
    "ends_at": "2026-07-01 17:00:00",
    "slot": 30
}
```

- `slot` is the appointment length in minutes (minimum 30)
- `starts_at` must be in the future
- `ends_at` must be after `starts_at`
- Minimum window length is 30 minutes
- Cannot overlap another availability for the same doctor

---

### Free Slots

Lists all open (not yet booked) appointment slots.

| Method | URL | What it does |
|--------|-----|--------------|
| GET | `/api/slots` | List free slots |

**Query parameters (all optional):**

| Parameter | Example | Description |
|-----------|---------|-------------|
| `doctor_id` | `1` | Filter by doctor |
| `speciality` | `Cardiology` | Filter by speciality |
| `date_from` | `2026-07-01 00:00:00` | From this date |
| `date_to` | `2026-07-31 23:59:59` | Until this date |
| `per_page` | `15` | Results per page |
| `page` | `1` | Page number |

---

### Appointments

| Method | URL | What it does |
|--------|-----|--------------|
| GET | `/api/appointment` | List all appointments |
| GET | `/api/appointment/{id}` | Get one appointment |
| POST | `/api/appointment` | Book an appointment |
| PUT | `/api/appointment/{id}` | Change appointment status |
| DELETE | `/api/appointment/{id}` | Delete appointment |

**Book appointment body:**
```json
{
    "doctor_id": 1,
    "patient_id": 1,
    "availability_id": 1,
    "start_time": "2026-07-01 09:00:00",
    "end_time": "2026-07-01 09:30:00"
}
```

- Status is always set to `pending` automatically
- `start_time` must be in the future
- The slot must fit inside the availability window
- The slot must match the availability's slot duration
- The slot must be free (no other booking at the same time)
- Patient cannot have two overlapping appointments

**Update appointment body:**
```json
{
    "status": "confirmed"
}
```

**Status transitions:**

```
pending → confirmed
pending → cancelled
confirmed → completed
confirmed → cancelled  (only if appointment is more than 24 hours away)
```

**Cancel body (cancel_reason is required when cancelling):**
```json
{
    "status": "cancelled",
    "cancel_reason": "Patient requested cancellation."
}
```

---

### Patient Appointments

List all appointments for one patient.

| Method | URL | What it does |
|--------|-----|--------------|
| GET | `/api/patient/{id}/appointments` | List patient's appointments |

**Query parameters (all optional):**

| Parameter | Example | Description |
|-----------|---------|-------------|
| `status` | `pending` | Filter by status |
| `date_from` | `2026-07-01 00:00:00` | From this date |
| `date_to` | `2026-07-31 23:59:59` | Until this date |

---

## Postman

The collection file is at `postman/cureclick.postman_collection.json`.

**Import steps:**
1. Open Postman
2. Click **Import**
3. Select the file `postman/cureclick.postman_collection.json`
4. Go to the collection **Variables** tab
5. Set `base_url` to your server (default: `http://cureclick.test/api`)
6. Set `doctor_id`, `patient_id`, `availability_id`, `appointment_id` to real IDs after you create records

---

## Swagger

API documentation uses PHP 8 native attributes (`#[OA\...]`) in two places:

- **Controllers** — endpoint definitions (`#[OA\Get(...)]`, `#[OA\Post(...)]`, request bodies, response status codes)
- **Resource classes** — response body schemas (`#[OA\Schema(...)]` on each resource in `app/Http/Resources/`)

[L5-Swagger](https://github.com/DarkaOnLine/L5-Swagger) reads these attributes and generates the OpenAPI 3.0 spec.

**Generate the docs:**

```bash
php artisan l5-swagger:generate
```

The generated spec is saved to `storage/api-docs/api-docs.json` (OpenAPI 3.0 JSON).

**View the docs:**

Open in browser: `http://cureclick.test/api/documentation`

**Auto-generate on every request** (useful during development):

Add this to your `.env`:

```
L5_SWAGGER_GENERATE_ALWAYS=true
```

---

## Tests

```bash
php artisan test
```

Business logic tests are in `tests/Feature/BusinessLogicTest.php` and cover all 14 rules (slot duration, status transitions, 24h cancellation window, overlap detection, etc.). Run them alone with:

```bash
php artisan test --group=business
```

---

## Reset database

```bash
php artisan migrate:fresh --seed
```
