# CureClick API

[English version](README.md)

Orvosi időpontfoglaló REST API. Laravel 13 és PHP 8.3 alapokon.

---

> **Fontos megjegyzés**
> A jelenlegi implementáció közvetlenül a service rétegbe adja át a Laravel Form Request objektumokat.
> Összetettebb üzleti logika esetén ezt DTO-kkal (Data Transfer Object) kell felváltani,
> hogy az validáció elkülönüljön az adattovábbítástól, és a service réteg független maradjon a HTTP rétegtől.

## Mit csinál

- Orvosok és páciensek kezelése
- Az orvosok beállítják az elérhető idősávjaikat (elérhetőségek)
- A páciensek ezeken belül foglalnak időpontot
- Szabad időpontok listázása egy orvoshoz
- Páciens időpontjainak szűrése státusz vagy dátumtartomány alapján

---

## Követelmények

- PHP 8.3+
- Composer
- MySQL
- Laravel-kompatibilis webszerver (Laragon, XAMPP, vagy `php artisan serve`)

---

## Telepítés

**1. Klónozd a projektet**

```bash
git clone https://github.com/imrenagy-dev/cureclick.git
AND/OR
git clone https://github.com/imrenagy-dev/cureclick-openapi.git
cd cureclick
```

**2. Telepítsd a függőségeket**

```bash
composer install
```

**3. Hozd létre az env fájlt**

```bash
cp .env.example .env
php artisan key:generate
```

**4. Állítsd be az adatbázist**

Nyisd meg a `.env` fájlt, és módosítsd az alábbi sorokat a saját MySQL beállításaidnak megfelelően:

```
DB_DATABASE=cureclick
DB_USERNAME=root
DB_PASSWORD=
```

Hozd létre az adatbázist MySQL-ben:

```sql
CREATE DATABASE cureclick;
```

**5. Futtasd a migrációkat**

```bash
php artisan migrate
```

**6. (Opcionális) Töltsd be a példaadatokat**

```bash
php artisan db:seed
```

Ez létrehoz 10 orvost, 10 pácienst, 30 elérhetőséget és ~30 időpontot.

---

## Indítás

Laragonnal — tedd a mappát a `www/` könyvtárba, és automatikusan elérhető lesz a `http://cureclick.test` címen.

Laragon nélkül:

```bash
php artisan serve
```

Az API a `http://localhost:8000/api` címen érhető el.

---

## Végpontok

Minden kéréshez szükséges ez a fejléc:

```
Accept: application/json
```

### Orvosok

| Metódus | URL | Mit csinál |
|---------|-----|------------|
| GET | `/api/doctor` | Összes orvos listázása |
| GET | `/api/doctor/{id}` | Egy orvos lekérése |
| POST | `/api/doctor` | Orvos létrehozása |
| PUT | `/api/doctor/{id}` | Orvos módosítása |
| DELETE | `/api/doctor/{id}` | Orvos törlése |

**Orvos létrehozásának törzse:**
```json
{
    "name": "Dr. Gregory House",
    "email": "gregory.house@example.com",
    "speciality": "Diagnostic"
}
```

---

### Páciensek

| Metódus | URL | Mit csinál |
|---------|-----|------------|
| GET | `/api/patient` | Összes páciens listázása |
| GET | `/api/patient/{id}` | Egy páciens lekérése |
| POST | `/api/patient` | Páciens létrehozása |
| PUT | `/api/patient/{id}` | Páciens módosítása |
| DELETE | `/api/patient/{id}` | Páciens törlése |

**Páciens létrehozásának törzse:**
```json
{
    "name": "John Doe",
    "email": "john.doe@example.com",
    "phone_number": "+1234567890"
}
```

---

### Elérhetőségek

Az orvosok megadják, mikor érnek rá.

| Metódus | URL | Mit csinál |
|---------|-----|------------|
| GET | `/api/availability` | Összes elérhetőség listázása |
| GET | `/api/availability/{id}` | Egy elérhetőség lekérése |
| POST | `/api/availability` | Elérhetőség létrehozása |

**Elérhetőség létrehozásának törzse:**
```json
{
    "doctor_id": 1,
    "starts_at": "2026-07-01 08:00:00",
    "ends_at": "2026-07-01 17:00:00",
    "slot": 30
}
```

- A `slot` az időpont hossza percben (minimum 30)
- A `starts_at` jövőbeli dátum kell legyen
- Az `ends_at` a `starts_at` után kell legyen
- Az idősáv minimális hossza 30 perc
- Nem fedhet át ugyanannak az orvosnak egy másik elérhetőségével

---

### Szabad időpontok

Listázza az összes szabad (még nem foglalt) időpontot.

| Metódus | URL | Mit csinál |
|---------|-----|------------|
| GET | `/api/slots` | Szabad időpontok listázása |

**Lekérdezési paraméterek (mind opcionális):**

| Paraméter | Példa | Leírás |
|-----------|-------|--------|
| `doctor_id` | `1` | Szűrés orvos szerint |
| `speciality` | `Cardiology` | Szűrés szakterület szerint |
| `date_from` | `2026-07-01 00:00:00` | Ettől a dátumtól |
| `date_to` | `2026-07-31 23:59:59` | Eddig a dátumig |
| `per_page` | `15` | Találatok oldalanként |
| `page` | `1` | Oldalszám |

---

### Időpontok

| Metódus | URL | Mit csinál |
|---------|-----|------------|
| GET | `/api/appointment` | Összes időpont listázása |
| GET | `/api/appointment/{id}` | Egy időpont lekérése |
| POST | `/api/appointment` | Időpont foglalása |
| PUT | `/api/appointment/{id}` | Időpont státuszának módosítása |
| DELETE | `/api/appointment/{id}` | Időpont törlése |

**Időpont foglalásának törzse:**
```json
{
    "doctor_id": 1,
    "patient_id": 1,
    "availability_id": 1,
    "start_time": "2026-07-01 09:00:00",
    "end_time": "2026-07-01 09:30:00"
}
```

- A státusz mindig automatikusan `pending` lesz
- A `start_time` jövőbeli dátum kell legyen
- Az időpontnak bele kell férnie az elérhetőség idősávjába
- Az időpontnak meg kell egyeznie az elérhetőség slot hosszával
- Az időpontnak szabadnak kell lennie (nincs más foglalás ugyanakkor)
- A páciens nem foglalhat két átfedő időpontot

**Időpont módosításának törzse:**
```json
{
    "status": "confirmed"
}
```

**Státuszátmenetek:**

```
pending → confirmed
pending → cancelled
confirmed → completed
confirmed → cancelled  (csak ha az időpont több mint 24 óra múlva van)
```

**Lemondás törzse (lemondáshoz a cancel_reason kötelező):**
```json
{
    "status": "cancelled",
    "cancel_reason": "Patient requested cancellation."
}
```

---

### Páciens időpontjai

Egy páciens összes időpontjának listázása.

| Metódus | URL | Mit csinál |
|---------|-----|------------|
| GET | `/api/patient/{id}/appointments` | Páciens időpontjainak listázása |

**Lekérdezési paraméterek (mind opcionális):**

| Paraméter | Példa | Leírás |
|-----------|-------|--------|
| `status` | `pending` | Szűrés státusz szerint |
| `date_from` | `2026-07-01 00:00:00` | Ettől a dátumtól |
| `date_to` | `2026-07-31 23:59:59` | Eddig a dátumig |

---

## Postman

A kollekció fájlja: `postman/cureclick.postman_collection.json`.

**Importálás lépései:**
1. Nyisd meg a Postmant
2. Kattints az **Import** gombra
3. Válaszd ki a `postman/cureclick.postman_collection.json` fájlt
4. Menj a kollekció **Variables** fülére
5. A `base_url` értékét állítsd be a szervereddel (alapértelmezett: `http://cureclick.test/api`)
6. A `doctor_id`, `patient_id`, `availability_id`, `appointment_id` értékeket állítsd be valós ID-kra, miután létrehoztad a rekordokat

---

## Swagger

Az API dokumentáció PHP 8 natív attribútumokat (`#[OA\...]`) használ két helyen:

- **Controllerek** — végpont definíciók (`#[OA\Get(...)]`, `#[OA\Post(...)]`, kérés törzsek, válasz státuszkódok)
- **Resource osztályok** — válasz törzsek sémái (`#[OA\Schema(...)]` minden resource-on az `app/Http/Resources/` mappában)

Az [L5-Swagger](https://github.com/DarkaOnLine/L5-Swagger) beolvassa ezeket az attribútumokat és legenerálja az OpenAPI 3.0 specifikációt.

**Dokumentáció generálása:**

```bash
php artisan l5-swagger:generate
```

A generált specifikáció a `storage/api-docs/api-docs.json` fájlba kerül (OpenAPI 3.0 JSON).

**Dokumentáció megtekintése:**

Nyisd meg böngészőben: `http://cureclick.test/api/documentation`

**Automatikus generálás minden kérésnél** (fejlesztés közben hasznos):

Add hozzá a `.env` fájlhoz:

```
L5_SWAGGER_GENERATE_ALWAYS=true
```

---

## Tesztek

```bash
php artisan test
```

Az üzleti logika tesztjei a `tests/Feature/BusinessLogicTest.php` fájlban találhatók, és lefedik mind a 14 szabályt (slot hossza, státuszátmenetek, 24 órás lemondási ablak, átfedés-detektálás stb.). Csak ezeket futtasd:

```bash
php artisan test --group=business
```

---

## Adatbázis visszaállítása

```bash
php artisan migrate:fresh --seed
```
