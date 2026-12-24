# Football Crush · Schema del database

Stato: **implementato** sul branch `database-nuovo` (migration in `database/migrations/2026_12_22_*`).

## Tabelle

| Tabella | A cosa serve | Colonne principali |
|---|---|---|
| **users** | Utenti (auth di Laravel). | chiave `id` (standard Laravel), `is_admin` |
| **teams** | Archivio delle nazionali, riusato da tutti i tornei. | `name` (italiano), `flag_code` unico per flag-icons (`it`, `br`, `gb-eng`), `fifa_code` (ITA), `fifa_ranking` |
| **tournaments** | Un torneo e il suo formato. | `name`, `edition`, `slug`, `qualifiers_per_group`, `best_thirds`, `tiebreakers` (JSON ordinato), `predictions_close_at`, `confirmed_qualifiers` (JSON, vedi [Risultati veri](#risultati-veri-area-admin)) |
| **groups** | Gironi del torneo. | `tournament_id`, `name` (A, B…), unico per torneo |
| **group_team** | Squadre di ogni girone. | `group_id`, `team_id`, `position` (ordine di sorteggio) |
| **matches** | Tutte le partite, gironi e fase finale, create subito. | `stage`, `group_id`, `slot` (unico per torneo), `home_source` / `away_source`, squadre, `kickoff_at`, gol al 120', `decided_in`, `winner_team_id` |
| **entries** | Le schedine. | `user_id`, `tournament_id`, `name`, `type` (win/lose); cache non ancora usata: `points`, `exact_count`, `outcomes_count` |
| **predictions** | Un pronostico per partita per schedina. | `entry_id`, `match_id` (coppia unica), gol; fase finale: squadre scelte, `winner_team_id`, `decided_in`; cache non ancora usata: `points` |

Model: `Team`, `Tournament`, `Group`, `FootballMatch` (tabella `matches`: `Match` è una parola riservata di PHP), `Entry`, `Prediction`.
Enum in `app/Enums`: `Stage`, `EntryType`, `DecidedIn`, `Tiebreaker`; per il tabellone anche `BracketRound` (turni da compilare), `BracketStatus` (stato di una partita) e `QualifiersStatus` (ottavi veri da confermare), che non sono salvati nel database.

## Notazione dei source

| Source | Significato |
|---|---|
| `A1` | squadra in posizione 1 del sorteggio del girone A |
| `1A` | prima classificata del girone A |
| `3ADEF` | migliore terza tra i gironi A, D, E, F (Europei) |
| `W:QF-1` | vincente della partita QF-1 |
| `L:SF-1` | perdente della partita SF-1 (finale 3° posto) |

`app/Support/Bracket.php` li risolve per il tabellone del giocatore (dai suoi pronostici); per quello vero ci sono `RealQualifiers` (dai gironi) e `RealBracket` (`W:` e `L:`). Le posizioni nei gironi e le migliori terze seguono le stesse regole per entrambi: `app/Support/QualifiedTeams.php`.

## Decisioni

- **Spareggi nel girone:** criteri salvati come ordine configurabile nel torneo (`tournaments.tiebreakers`). Mondiali: criteri FIFA (punti, differenza reti, gol fatti, poi scontri diretti). Europei: criteri UEFA (scontri diretti prima). L'ordine dei Mondiali 2027 è [da verificare](#da-verificare-mondiali-2027). Gli scontri diretti (punti, differenza reti, gol) si applicano tutti e tre tra le stesse squadre; solo se alcune restano pari si ripetono tra loro. Il fair play non c'è perché non registriamo i cartellini. **Riserva finale**, sempre: ranking FIFA, poi ordine alfabetico. Niente tabella `entry_group_positions`.
- **Nome della schedina:** nickname libero, obbligatorio, massimo 40 caratteri, unico nel torneo (indice unico `tournament_id` + `name`).
- **Massimo 2 schedine** per utente e torneo: controllato nel model `Entry` (`TooManyEntriesException`).
- **Chiave di `users`** riportata a `id`. Era `user_id` dal 2024, scelta fuori standard.
- **Cancellazioni:** cancellare un torneo cancella gironi, partite, schedine e pronostici. Una squadra usata in un girone o in una partita non si può cancellare.
- **Punti calcolati al volo:** classifiche e "I miei pronostici" ricalcolano tutto a ogni lettura, le colonne cache restano a 0. Così un risultato corretto vale subito e non restano punti vecchi. Con 50 schedine complete: circa 0,7 secondi e 352 query (misurato su SQLite in memoria). Se diventasse lento, le colonne si possono riempire quando l'admin salva un risultato; l'ammissione in classifica non ha una colonna e va comunque calcolata.
- **"Pronostico", non "schedina":** nei testi per i giocatori si dice sempre "pronostico". "Schedina" resta solo nel codice e nella documentazione, dove distingue `entries` da `predictions`.

## Dati di partenza (seeder)

- **TeamSeeder:** le 24 squadre degli Europei 2024 + Brasile. `fifa_ranking` ancora vuoto.
- **Euro2024Seeder:** torneo di prova con gironi e tabellone ufficiali (51 partite), con `kickoff_at` reali (salvati in UTC) e `predictions_close_at` al fischio della gara inaugurale. Risultati non ancora caricati.
- **WomensWorldCup2027Seeder:** 8 gironi segnaposto senza squadre, 64 partite. Tabellone sullo schema del 2023: [da verificare](#da-verificare-mondiali-2027). `predictions_close_at` da impostare con l'orario della partita inaugurale.

Test: `tests/Feature/DatabaseSchemaTest.php` (girano su SQLite in memoria, non toccano il database di sviluppo).

## Da verificare: Mondiali 2027

**Da verificare col regolamento ufficiale 2027**, che a dicembre 2026 non abbiamo trovato. Le fonti qui sotto non sono documenti FIFA. Finché non c'è, il seeder resta com'è.

| Cosa | Nel seeder ora | Probabilmente |
|---|---|---|
| Ordine dei criteri (`Tiebreaker::fifa()`) | differenza reti e gol totali, poi scontri diretti | **scontri diretti per primi**, poi differenza reti e gol totali |
| Ottavi, partite tra i gironi A-D | 1A-2C, 1C-2A, 1B-2D, 1D-2B | 1A-2B, 1C-2D, 1B-2A, 1D-2C |
| Ottavi, partite tra i gironi E-H | 1E-2G, 1G-2E, 1F-2H, 1H-2F | 1E-2F, 1G-2H, 1F-2E, 1H-2G |

Fonti:
- [Wikipedia, 2027 FIFA Women's World Cup](https://en.wikipedia.org/wiki/2027_FIFA_Women's_World_Cup): scontri diretti come primo criterio in tutti i tornei FIFA dal Mondiale per club 2025; accoppiamenti degli ottavi (partite 49-56).
- [NBC Sports](https://www.nbcsports.com/soccer/news/what-are-the-new-group-stage-tiebreaker-rules-at-the-2026-world-cup): articolo sui Mondiali maschili 2026, scontri diretti prima della differenza reti. Fonte debole: nella pagina un titolo parla ancora del 2022, e l'elenco cita solo i punti negli scontri diretti.

Da controllare anche gli incroci dei quarti, che dipendono dagli ottavi. Se si corregge, vanno aggiornati il seeder **e** il torneo già salvato nel database, prima che si aprano i pronostici: ordine e ottavi cambiano il tabellone di chi ha già compilato.

## Tabellone della schedina

Ogni partita della fase finale ha una riga in `predictions`, salvata un turno alla volta:

| Colonna | Contenuto |
|---|---|
| `home_goals`, `away_goals` | risultato al 120', rigori esclusi |
| `home_team_id`, `away_team_id` | le squadre della sfida **al momento del salvataggio** |
| `winner_team_id` | chi passa: ricavato dai gol, oppure scelto se è pareggio |
| `decided_in` | `regular` o `extra_time` se c'è una vittoria, `penalties` se è pareggio |

Le squadre attuali non sono salvate: `Bracket` le ricalcola a ogni lettura dalle classifiche dei gironi e dai turni precedenti, poi le confronta con quelle del pronostico. Ne esce lo stato della partita (`BracketStatus`, anche questo non salvato):

| Stato | Quando |
|---|---|
| `waiting` | manca almeno una squadra (anche con i gironi incompleti) |
| `empty` | squadre note, nessun pronostico |
| `stale` | da ricontrollare: il pronostico era per altre squadre |
| `done` | pronostico valido |

- Solo una partita `done` manda avanti la vincente (`W:`) e la perdente (`L:`).
- Cambiare un girone o una vincente non cancella nessun pronostico: se le squadre tornano quelle di prima, torna valido.
- **Per il calcolo dei punti:** partita, podio e squadre mandate avanti contano solo se la partita è `done`. La riga in `predictions` da sola non basta, perché può essere rimasta da ricontrollare: vale come non compilata (vedi [regolamento](regolamento.md)). Le squadre che risultano in una partita `stale`, `empty` o `waiting` prendono invece i punti di arrivo a **quel** turno: ci sono arrivate dai gironi o da una partita valida.

Test: `tests/Feature/BracketTest.php` (logica) e `tests/Feature/BracketPredictionsTest.php` (salvataggio, pagina e avvisi).

## Calcolo dei punti

Le regole sono nel [regolamento](regolamento.md). Il calcolo legge soltanto e non scrive le colonne cache (vedi [Decisioni](#decisioni)).

| Classe | Cosa fa |
|---|---|
| `app/Support/MatchScore.php` | punti di un pronostico su una partita, già moltiplicati per il turno, con esito e risultato esatto |
| `app/Support/EntryScore.php` | punti di una schedina: `groupPoints`, `arrivalPoints`, `matchPoints`, `podiumPoints`, totale `points`; per gli spareggi `exactCount` e `outcomesCount` |
| `EntryType::rankingKey()` | ordine della classifica principale e della maglia nera, spareggi compresi |

Moltiplicatori e punti di arrivo sono in `app/Enums/Stage.php`.

- **Finali:** finale e finale 3° posto sono due turni separati, per i punti di arrivo e per la sfida indovinata.
- **Stessa sfida:** si cerca in tutto il turno, anche in un altro slot e a squadre invertite.
- **Spareggi:** risultati esatti ed esiti si contano nei gironi e nelle partite indovinate del tabellone, senza moltiplicatore.
- **Dati reali in `matches`** (li scrive l'[area admin](#risultati-veri-area-admin)): nella fase finale `home_team_id` e `away_team_id` (danno i punti di arrivo, anche prima che si giochi), gol al 120' e `decided_in`. `winner_team_id` serve nelle due finali: senza, il podio vale zero.

Test: `tests/Unit/MatchScoreTest.php`, `tests/Unit/EntryTypeTest.php` e `tests/Feature/EntryScoreTest.php`.

## Risultati veri (area admin)

Pagine sotto `/admin`, protette dai middleware `auth` e `can:admin`: chi non è admin riceve un errore 403. Il permesso è definito in `AppServiceProvider`. Un utente già registrato diventa admin solo da terminale:

```
docker compose exec app php artisan user:admin email@esempio.it            # --revoke per togliere
```

| Classe | Cosa fa |
|---|---|
| `app/Support/RealStandings.php` | classifiche vere dei gironi, partite mancanti e parità totali che possono cambiare chi passa |
| `app/Support/RealQualifiers.php` | squadre degli ottavi calcolate dai gironi, conferma e stato (`QualifiersStatus`) |
| `app/Support/RealBracket.php` | salva o toglie un risultato del tabellone e manda avanti vincente e perdente |

- **Gironi:** si salvano solo i gol. `decided_in` e `winner_team_id` restano vuoti.
- **Ottavi confermati a mano:** a gironi finiti le squadre sono proposte, ma entrano in `matches` (e danno i punti di arrivo) solo con la conferma dell'admin, che può cambiarle. Serve perché una parità totale si risolve con criteri che non registriamo, come il fair play.
- **`tournaments.confirmed_qualifiers`:** le squadre **calcolate** al momento della conferma (source => id squadra), non quelle scelte a mano. Se il calcolo di oggi è diverso, un girone è cambiato: compare un avviso e le squadre confermate non si toccano.
- **Tabellone:** `winner_team_id` si salva sempre, finali comprese. Le squadre del turno dopo si aggiornano da sole.
- **Blocco:** una partita già giocata non cambia mai squadre. Per cambiare chi passa, o le squadre di un ottavo, si toglie prima il risultato che dipende da quella scelta. Correggere solo i gol è sempre possibile.
- **Da inserire:** l'elenco segnala le partite già iniziate (`kickoff_at`) con le due squadre note. Senza orario una partita non viene mai segnalata.

Test: `tests/Feature/Admin*Test.php`; `AdminTournamentFlowTest` gioca un torneo intero fino a `/classifica`. Il trait `tests/Concerns/PlaysEuro2024.php` contiene i risultati veri degli Europei 2024.

## Classifiche

Pagina pubblica `/classifica`: principale e maglia nera del torneo attivo. Mostra il nome della schedina, mai quello del giocatore.

| Classe | Cosa fa |
|---|---|
| `app/Support/EntryEligibility.php` | dice se una schedina entra in classifica: `missingCount`, `needsRecheck`, `isRanked` |
| `app/Support/Leaderboard.php` | le due classifiche di un torneo, `win` e `lose`, già ordinate |
| `app/Support/LeaderboardRow.php` | una riga: posizione, schedina, punti |

| Schedina | Per vincere | Per perdere |
|---|---|---|
| completa e valida | dentro | dentro |
| manca almeno un pronostico | fuori | fuori |
| completa, con partite da ricontrollare | dentro | fuori |

- **Turni dopo una partita da ricontrollare:** restano `waiting`, ma i pronostici già salvati lì contano come presenti. La schedina per vincere quindi resta dentro.
- **Pari merito:** punti e spareggio uguali danno la stessa posizione, e le successive si saltano (1, 2, 2, 4). Tra pari merito l'ordine è alfabetico, solo per la visualizzazione.
- **Scadenza:** prima di `predictions_close_at`, o se manca, la pagina non mostra le classifiche. Lo controlla `PublicController::leaderboard()`, non `Leaderboard`, e vale la scadenza vera anche con `FOOTBALL_IGNORE_DEADLINE`.
- **Avviso di esclusione:** chi ha una schedina per perdere con partite da ricontrollare lo legge in "I miei pronostici", gironi, riepilogo e tabellone (`entries/partials/stale-alert.blade.php`).

Test: `EntryEligibilityTest`, `LeaderboardTest`, `LeaderboardPageTest` e `LoseEntryAlertTest` in `tests/Feature`. Il trait `tests/Concerns/FillsEntries.php` compila una schedina intera.

## Migliori terze

La logica originale (2024) era in `app/Http/Controllers/CreateRealScoreboard.php`, rimosso dal branch. Resta su `main` e nella storia di git (commit `c0cc100`, "created function for having ranked best thirds teams"). La tabella UEFA che assegna le terze agli slot `3ADEF`, `3DEF`, `3ABCD`, `3ABC` è in `app/Support/ThirdPlaceAllocation.php`; graduatoria delle terze in `app/Support/QualifiedTeams.php`, tabellone in `app/Support/Bracket.php`.
