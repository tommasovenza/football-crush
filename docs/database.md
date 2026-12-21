# Football Crush · Schema del database (proposta)

Bozza da discutere prima di scrivere codice.

| Tabella | A cosa serve |
|---|---|
| **teams** | Archivio delle nazionali: nome italiano, codice bandiera per flag-icons (`br`, `it`, `gb-eng`). Si riusa per ogni torneo. |
| **tournaments** | Nome, edizione ("Brasil 2027"), formato (`qualifiers_per_group`, `best_thirds`), scadenza dei pronostici. |
| **groups** | Gironi del torneo (`tournament_id`, `name`: "A"). |
| **group_team** | Quali squadre stanno in quale girone. |
| **matches** | Tutte le partite, gironi e fase finale, create subito. Campi: `stage` (group, r16, qf, sf, third, final), `group_id` (solo gironi), `slot` ("R16-1"), `home_source` / `away_source` ("1A", "2B", "W:R16-1", "L:SF-1"), squadre, `kickoff_at`, gol al 120', `decided_in` (90, et, pens), `winner_team_id`. |
| **entries** | Le schedine: `user_id`, `tournament_id`, `type` (win, lose), nome; cache di `points`, `exact_count`, `outcomes_count` per classifiche e spareggi. Massimo 2 per utente e torneo (controllato dal codice). |
| **predictions** | Un pronostico per partita per schedina: gol; nella fase finale anche le squadre messe dal giocatore in quella sfida, `winner_team_id`, `decided_in`; cache di `points`. |
| **users** | Aggiungere `is_admin`. |

## Idee chiave

1. **Un'unica tabella `matches`** sostituisce `group_a`…`group_f`, `first/second/third_round_matches`, `played_matches`. Le classifiche dei gironi si calcolano dalle partite (punti, differenza reti, gol fatti).
2. **I `source` descrivono il tabellone come dati.** Lo stesso codice costruisce il tabellone del giocatore (dai suoi pronostici) e quello reale (dai risultati). Per gli Europei si aggiungono i source delle migliori terze e la tabella UEFA.
3. **Punti come cache.** Quando l'admin inserisce un risultato si ricalcolano i punti dei pronostici di quella partita e i totali delle schedine. Il calcolo sta in un posto solo, coperto dai test.

## Da decidere

- **Pareggio totale nel girone:** ordine scelto dal giocatore (serve una tabella `entry_group_positions`) oppure criterio automatico (scontro diretto, poi alfabetico)?
- **Nome delle schedine:** nome libero ("Prudente", "Rischio") o automatico ("Tommaso 1", "Tommaso 2")?
