# Football Crush · Roadmap

Obiettivo: giocare ai **Mondiali femminili 2027** (Brasile, 24 giugno – 25 luglio 2027).
Il gioco deve essere online **entro fine maggio 2027**.

| Fase | Periodo | Cosa | È finita quando |
|---|---|---|---|
| 0. Aggiornamento | ✅ dicembre 2026 | Laravel 12, Vite 7, Tailwind 4, Docker | ✅ |
| 1. Regole | ✅ dicembre 2026 | [regolamento](regolamento.md) | ✅ |
| 2. Database | ✅ dicembre 2026 | schema generico: squadre (con bandiere), tornei e formato, gironi, partite, schedine, pronostici | ✅ |
| 3. Pronostici | febbraio – metà marzo | form dei gironi da telefono, classifiche della schedina, tabellone, chiusura alla prima partita | una schedina si compila tutta da telefono |
| 4. Punti e classifiche | ✅ dicembre 2026 | calcolo punti con test automatici, classifica principale e maglia nera | ✅ |
| 5. Admin e rifiniture | seconda metà di aprile | admin protetto, inserimento risultati, menu pulito, pagina regole nuova, via la vecchia pagina `/scoreboard` | un giocatore non vede l'admin |
| 6. Deploy e prova | fine aprile – metà maggio | online, prova generale con pochi amici (Europei 2024 rigiocati) | bug della prova sistemati |
| Margine | seconda metà di maggio | imprevisti, gironi e calendario veri, criteri e ottavi [da verificare](database.md#da-verificare-mondiali-2027) | dati veri caricati |
| Iscrizioni | 1 – 23 giugno | gli amici compilano le schedine | — |
| Torneo | 24 giugno – 25 luglio | inserimento risultati | classifica finale |

## Fatto in anticipo

- ✅ **Pagine pubbliche** (dicembre 2026): torneo e regole, visibili senza login.
- ✅ **Riepilogo dei gironi** del pronostico (dicembre 2026): classifiche, qualificate e migliori terze.
- ✅ **Tabellone compilabile** (dicembre 2026): dagli ottavi alla finale e alla finale 3° posto, con avviso delle partite da ricontrollare.
- ✅ **Punti e classifiche** (dicembre 2026): calcolo dei punti, pagina pubblica `/classifica` con principale e maglia nera, avviso a chi rischia l'esclusione dalla maglia nera.
- ✅ **Admin dei risultati** (dicembre 2026, primo pezzo della fase 5): area protetta, risultati di gironi e tabellone, conferma degli ottavi. Restano menu e pagina regole.
- ✅ **Via la vecchia pagina `/scoreboard`** (dicembre 2026, fase 5): la classifica è su `/classifica`.
- ✅ **PWA** (dicembre 2026, fase 5): manifest, icone e service worker minimo senza cache. Online serve HTTPS.
- ✅ **Pagine da telefono** (dicembre 2026, fase 5): tutte leggibili a 360px, nomi delle squadre interi.
- ✅ **Cancellazione dell'account** (dicembre 2026, fase 5): da `/profilo`, con password e conferma; non per l'unico admin.
- ✅ **Pagina `/privacy`** (dicembre 2026, fase 5). Prima del deploy: impostare `PRIVACY_EMAIL` e aggiungere hosting e servizio email.

## Indispensabile
Regole, database generico, pronostici usabili da telefono, calcolo punti con test, classifiche, admin protetto, deploy.

## Bello da avere
Design completamente nuovo, risultati automatici da API, migliori terze generiche (per gli Europei 2028), archivio di tutte le nazionali, "chi può ancora vincere", gadget.

Se una fase sfora di più di una settimana, si taglia dal "bello da avere", mai dall'indispensabile.
