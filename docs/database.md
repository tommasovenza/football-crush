# Football Crush · Schema del database

Stato: **implementato** sul branch `database-nuovo` (migration in `database/migrations/2026_12_22_*`).

## Tabelle

| Tabella | A cosa serve | Colonne principali |
|---|---|---|
| **users** | Utenti (auth di Laravel). | chiave `id` (standard Laravel), `is_admin` |
| **teams** | Archivio delle nazionali, riusato da tutti i tornei. | `name` (italiano), `flag_code` unico per flag-icons (`it`, `br`, `gb-eng`), `fifa_code` (ITA), `fifa_ranking` |
| **tournaments** | Un torneo e il suo formato. | `name`, `edition`, `slug`, `qualifiers_per_group`, `best_thirds`, `tiebreakers` (JSON ordinato), `predictions_close_at` |
| **groups** | Gironi del torneo. | `tournament_id`, `name` (A, B…), unico per torneo |
| **group_team** | Squadre di ogni girone. | `group_id`, `team_id`, `position` (ordine di sorteggio) |
| **matches** | Tutte le partite, gironi e fase finale, create subito. | `stage`, `group_id`, `slot` (unico per torneo), `home_source` / `away_source`, squadre, `kickoff_at`, gol al 120', `decided_in`, `winner_team_id` |
| **entries** | Le schedine. | `user_id`, `tournament_id`, `name`, `type` (win/lose), cache `points`, `exact_count`, `outcomes_count` |
| **predictions** | Un pronostico per partita per schedina. | `entry_id`, `match_id` (coppia unica), gol; fase finale: squadre scelte, `winner_team_id`, `decided_in`; cache `points` |

Model: `Team`, `Tournament`, `Group`, `FootballMatch` (tabella `matches`: `Match` è una parola riservata di PHP), `Entry`, `Prediction`.
Enum in `app/Enums`: `Stage`, `EntryType`, `DecidedIn`, `Tiebreaker`.

## Notazione dei source

| Source | Significato |
|---|---|
| `A1` | squadra in posizione 1 del sorteggio del girone A |
| `1A` | prima classificata del girone A |
| `3ADEF` | migliore terza tra i gironi A, D, E, F (Europei) |
| `W:QF-1` | vincente della partita QF-1 |
| `L:SF-1` | perdente della partita SF-1 (finale 3° posto) |

Lo stesso codice costruirà il tabellone del giocatore (dai suoi pronostici) e quello reale (dai risultati).

## Decisioni

- **Spareggi nel girone:** criteri salvati come ordine configurabile nel torneo (`tournaments.tiebreakers`). Mondiali: criteri FIFA (punti, differenza reti, gol fatti, poi scontri diretti). Europei: criteri UEFA (scontri diretti prima). Il fair play non c'è perché non registriamo i cartellini. **Riserva finale**, sempre: ranking FIFA, poi ordine alfabetico. Niente tabella `entry_group_positions`.
- **Nome della schedina:** nickname libero, obbligatorio, massimo 40 caratteri, unico nel torneo (indice unico `tournament_id` + `name`).
- **Massimo 2 schedine** per utente e torneo: controllato nel model `Entry` (`TooManyEntriesException`).
- **Chiave di `users`** riportata a `id`. Era `user_id` dal 2024, scelta fuori standard.
- **Cancellazioni:** cancellare un torneo cancella gironi, partite, schedine e pronostici. Una squadra usata in un girone o in una partita non si può cancellare.
- **Punti come cache:** quando l'admin inserisce un risultato si ricalcolano i punti dei pronostici di quella partita e i totali delle schedine.

## Dati di partenza (seeder)

- **TeamSeeder:** le 24 squadre degli Europei 2024 + Brasile. `fifa_ranking` ancora vuoto.
- **Euro2024Seeder:** torneo di prova con gironi e tabellone ufficiali (51 partite), con `kickoff_at` reali (salvati in UTC) e `predictions_close_at` al fischio della gara inaugurale. Risultati non ancora caricati.
- **WomensWorldCup2027Seeder:** 8 gironi segnaposto senza squadre, 64 partite. Tabellone sullo schema del 2023: **da verificare** sul calendario ufficiale 2027. `predictions_close_at` da impostare con l'orario della partita inaugurale.

Test: `tests/Feature/DatabaseSchemaTest.php` (girano su SQLite in memoria, non toccano il database di sviluppo).

## Migliori terze

La logica originale (2024) era in `app/Http/Controllers/CreateRealScoreboard.php`, rimosso dal branch. Resta su `main` e nella storia di git (commit `c0cc100`, "created function for having ranked best thirds teams"). La tabella UEFA che assegna le terze agli slot `3ADEF`, `3DEF`, `3ABCD`, `3ABC` è in `app/Support/ThirdPlaceAllocation.php`; graduatoria delle terze del pronostico in `app/Support/EntryStandings.php`, ottavi in `app/Support/Bracket.php`.
