# Football Crush · Roadmap

Obiettivo: giocare ai **Mondiali femminili 2027** (Brasile, 24 giugno – 25 luglio 2027).
Il gioco deve essere online **entro fine maggio 2027**.

| Fase | Periodo | Cosa | È finita quando |
|---|---|---|---|
| 0. Aggiornamento | ✅ dicembre 2026 | Laravel 12, Vite 7, Tailwind 4, Docker | ✅ |
| 1. Regole | ✅ dicembre 2026 | [regolamento](regolamento.md) | ✅ |
| 2. Database | gennaio – inizio febbraio | schema generico: squadre (con bandiere), tornei e formato, gironi, partite, schedine, pronostici | migrate e seed funzionano |
| 3. Pronostici | febbraio – metà marzo | form dei gironi da telefono, classifiche della schedina, tabellone, chiusura alla prima partita | una schedina si compila tutta da telefono |
| 4. Punti e classifiche | metà marzo – metà aprile | calcolo punti con test automatici, classifica principale e maglia nera | test verdi, classifiche giuste su dati finti |
| 5. Admin e rifiniture | seconda metà di aprile | admin protetto, inserimento risultati, menu pulito, pagina regole nuova | un giocatore non vede l'admin |
| 6. Deploy e prova | fine aprile – metà maggio | online, prova generale con pochi amici (Europei 2024 rigiocati) | bug della prova sistemati |
| Margine | seconda metà di maggio | imprevisti, gironi e calendario veri | dati veri caricati |
| Iscrizioni | 1 – 23 giugno | gli amici compilano le schedine | — |
| Torneo | 24 giugno – 25 luglio | inserimento risultati | classifica finale |

## Indispensabile
Regole, database generico, pronostici usabili da telefono, calcolo punti con test, classifiche, admin protetto, deploy.

## Bello da avere
Design completamente nuovo, risultati automatici da API, migliori terze generiche (per gli Europei 2028), archivio di tutte le nazionali, "chi può ancora vincere", gadget.

Se una fase sfora di più di una settimana, si taglia dal "bello da avere", mai dall'indispensabile.
