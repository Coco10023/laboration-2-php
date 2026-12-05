# Laboration 2 – Introduktion till PHP

## Projektbeskrivning

Detta projekt är skapat som en del av laboration 2 i kursen Introduktion till PHP vid Mittuniversitetet.

Syftet med laborationen är att utveckla en responsiv webbplats med HTML, CSS, objektorienterad PHP och MySQL/MariaDB.

Webbplatsen fungerar som en personlig Bucketlist där användaren kan lägga till, visa och radera mål och drömmar.

## Publicerad webbplats

**Länk:** [Länk till webbplatsen kommer att läggas till efter publicering]

## Funktionalitet

Webbplatsen innehåller följande funktioner:

- Visa alla sparade mål från databasen.
- Lägga till nya mål med namn, beskrivning och prioritet.
- Radera befintliga mål.
- Visa datum för när ett mål skapades.
- Validera formulär och visa felmeddelanden.
- Skydda formulären med CSRF-token.
- Anpassa webbplatsens layout till olika skärmstorlekar.

## Tekniker

Följande tekniker har använts:

- **HTML5:** Webbplatsens struktur.
- **CSS3:** Design och responsiv layout.
- **PHP:** Serverlogik och objektorienterad programmering.
- **PDO:** Kommunikation med databasen.
- **MySQL/MariaDB:** Lagring av mål.
- **XAMPP:** Lokal utvecklingsmiljö.
- **Git och GitHub:** Versionshantering.

## Filstruktur

```text
laboration-2-php/
│
├── index.php
├── bucketlist.php
├── ai.php
│
├── classes/
│   ├── Database.php
│   └── Bucketlist.php
│
├── includes/
│   ├── header.php
│   └── footer.php
│
├── config/
│   ├── config.php
│   └── config.example.php
│
├── css/
│   └── style.css
│
├── database/
│   └── install.sql
│
├── diagrams/
│   ├── er-diagram.png
│   └── uml-diagram.png
│
├── .gitignore
└── README.md
```

**Observera:** `config.php` innehåller lokala databasinställningar och versionshanteras därför inte.

## Databas

Projektet använder databasen `bucketlist_db` vid lokal utveckling.

Tabellen `bucketlist` innehåller följande kolumner:

| Kolumn | Datatyp | Beskrivning |
|---|---|---|
| id | INT | Primärnyckel |
| name | VARCHAR(100) | Målets namn |
| description | TEXT | Målets beskrivning |
| priority | INT | Prioritet 1–3 |
| created_at | TIMESTAMP | Datum och tid då målet skapades |

Databasens uppbyggnad beskrivs i ER-diagrammet som finns i mappen `diagrams`.

## Installation lokalt

1. Installera XAMPP.
2. Klona projektet från GitHub.
3. Placera projektmappen i `xampp/htdocs`.
4. Starta Apache och MySQL i XAMPP.
5. Öppna phpMyAdmin och skapa databasen `bucketlist_db`.
6. Importera `database/install.sql`.
7. Kopiera `config/config.example.php` till `config/config.php`.
8. Ange dina lokala databasuppgifter i `config.php`.
9. Öppna webbplatsen via `http://localhost/laboration-2-php/`.

## Objektorienterad programmering

Projektet använder två PHP-klasser:

**Database**

Ansvarar för att skapa en anslutning till MySQL med hjälp av PDO.

**Bucketlist**

Ansvarar för databashantering genom metoderna:

- `getAll()` – hämtar samtliga mål.
- `add()` – lägger till ett nytt mål.
- `delete()` – raderar ett mål.

Klassernas uppbyggnad beskrivs i UML-diagrammet som finns i mappen `diagrams`.

## AI-användning

ChatGPT har använts som stöd under utvecklingen för kodförslag, felsökning, planering och förklaringar av PHP och objektorienterad programmering.

En utförligare beskrivning och reflektion kring AI-användningen finns på webbplatsens AI-sida.

## Testning

Webbplatsen har testats lokalt med XAMPP.

Funktionerna för att lägga till, visa och radera mål har testats.

De tre webbsidornas genererade HTML har även kontrollerats och godkänts med W3C:s HTML-validator.

## Versionshantering

Projektet versionshanteras med Git och GitHub. Regelbundna commits har gjorts under utvecklingen.

Filen `.gitignore` används för att undvika versionshantering av lokala konfigurationsfiler och andra filer som inte ska publiceras.