# Ringerike Friidrettsklubb

Dette er en fullstendig webløsning for administrasjon av medlemmer, trenere, arrangementer, resultater og betalinger for Ringerike Friidrettsklubb.

---

## Funksjoner

Nettsiden tilbyr ulike funksjoner basert på brukerrolle. Alle brukere logger inn via samme innloggingsside.

### Medlemmer
- Registrere seg via nettsiden
- Logge inn med e-post og passord
- Se egne:
  - Resultater
  - Treningsgrupper
  - Arrangementer man er lagt til i
  - Betalinger

### Trenere
- Logge inn via samme innloggingsside
- Legge til, redigere og slette:
  - Resultater
  - Arrangementer
- Endre og slette egne treningsgrupper
- Se deltakere i egne grupper

### Administratorer
- Har full kontroll over alle funksjoner
- Kan opprette, redigere og slette:
  - Medlemmer, trenere, treningsgrupper
  - Arrangementer og påmeldinger
  - Resultater, nyheter og betalinger
- Kan godkjenne medlemsforespørsler
- Har tilgang til eget administrasjonspanel

---

## Brukerveiledning

### Innlogging for alle brukere
1. Gå til nettsiden og klikk på "Logg inn"
2. Skriv inn e-post og passord
3. Etter innlogging blir du sendt til riktig oversikt basert på brukerrolle

### For nye medlemmer
1. Klikk på "Bli medlem"
2. Fyll ut skjema og godkjenn personvernerklæring
3. Etter godkjenning fra administrator, kan du logge inn og se egne data

### For trenere
- Etter innlogging kan du:
  - Administrere resultater og arrangementer
  - Redigere egne treningsgrupper
  - Se oversikt over grupper og deltakere

### For administratorer
- Tilgang til adminpanelet
- Kan administrere alle datatyper og behandle søknader

---

## Sikkerhet og personvern

- HTTPS benyttes for sikker datakommunikasjon
- Passord lagres som hasher ved bruk av `password_hash`
- Alle databaseforespørsler bruker forberedte SQL-setninger (PDO) for å forhindre SQL-injeksjon
- Tiltak i tråd med GDPR:
  - Samtykke kreves ved registrering
  - Informasjon om behandling av personopplysninger er tilgjengelig
  - Rollebasert tilgang sikrer at brukere kun har tilgang til egne relevante data

---

## Teknisk oppsett

- Frontend: HTML, CSS, JavaScript
- Backend: PHP med PDO
- Database: Relasjonsdatabase i PostgreSQL via Supabase
- Autentisering: Supabase Auth med e-post og passord
- Hosting: Render

---

## Databasearkitektur

Databasen er en relasjonsdatabase med normaliserte tabeller og koblinger via primær- og fremmednøkler.

Tabeller:
- medlemmer, trenere, administratorer
- treningsgrupper, trener_gruppe
- friidrettresultater, bootcampresultater
- arrangement, medlem_arrangement
- betalinger, nyheter

---

## Rollebasert tilgang

- Administratorer: full tilgang til alle rader og tabeller
- Trenere: tilgang til egne resultater, arrangementer og treningsgrupper
- Medlemmer: tilgang til egne data




