@extends('layout.app')

@section('page_title')
    Le regole
@endsection

@section('content')
    <div class="container rules-page">
        <div>
            <h1>Le regole di gioco</h1>
            <p>In questa pagina è riportato un estratto del regolamento ufficiale ed 
                in particolare le regole per il calcolo dei punteggi.</p>
        </div>
        <div>
            <h2>1° Fase</h2>
            <p>Ogni giocatore compila il proprio pronostico completando ogni partita con i gol delle due squadre.
                Il risultato della partita è quello che risulta dai gol assegnati ad ogni squadra.</p>
                <p>Per ogni incontro vengono quindi assegnati:</p>
                <ul class="ul-rules">
                    <li><strong>18 punti</strong> se si indovina il segno della partita (1 X 2);</li>
                    <li><strong>3 punti</strong> se si indovina il n° di gol segnati da una squadra;</li>
                    <li><strong>6 punti</strong> se si indovina lo scarto dei gol tra le due squadre.</li>
                </ul>

                <p>In pratica per ogni partita si possono guadagnare un <strong>massimo di 30 punti</strong> se si indovina 
                il risultato esatto. Le squadre che accedono alla <strong>2a fase</strong> si deducono dalle classifiche 
                finali dei gironi.</p>

                <p>Per la classifica delle squadre nei gironi vale il seguente regolamento:</p>
                <ul>
                    <li>numbero di punti;</li>
                    <li>differenza reti;</li>
                    <li>maggior numero di goal segnati;</li>
                </ul>

            <h2>2° Fase</h2>
            <p>Gli accoppiamenti degli ottavi di finale sono quelli che scaturiscono dalle classifiche calcolate secondo i pronostici della 1a fase. Per esempio il primo ottavo di finale sarà dato dalla squadra classificata prima nel girone A (A1) e da quella classificata seconda nel girone B (B2) e così via.
                Nelle partite a eliminazione diretta fa fede il risultato conseguito alla fine della partita, rigori esclusi (in caso di rigori fa fede il risultato al 120°), quindi è ammesso il pareggio.
                In queste partite della 2a fase (quarti, semifinali, finali) i punti assegnati si riferiscono ad ogni singola squadra e non all'intera partita, e possono conquistare punti solo le squadre realmente qualificatasi al turno in esame.
                In particolare negli ottavi di finale, se viene indovinato il pronostico di una squadra, vengono assegnati 9 punti; se vengono indovinati i gol segnati da una squadra 3 punti; se viene indovinato lo scarto dei gol di una squadra rispetto ai gol segnati dalla squadra avversaria vengono assegnati 3 punti. Inoltre vengono assegnati 9 punti se la squadra ha effettivamente passato il primo turno.
                Nei quarti di finale i punti in palio vengono raddoppiati (18 ; 6 ; 6 ; 18), in semifinale triplicati (27 ; 9 ; 9 ; 27), e nelle finali per il 1° posto e 3° posto quadruplicati (36 ; 12 ; 12 ; 36).
                Se si indovina la squadra vincitrice del torneo vengono assegnati ulteriori 36 punti extra.
                Ogni squadra che è posizionata nel tabellone al posto giusto, cioè è stata pronosticata al giusto posto nella classifica finale del suo girone, può conquistare interamente i punti messi in palio, mentre se una squadra qualificata è in una posizione diversa (quando cioè è stata pronosticata prima, ed invece si qualifica come seconda o viceversa) può conquistare solo i due terzi dei punti messi in palio (6 ; 2 ; 2 ; 6 negli ottavi - 12 ; 4 ; 4 ; 12 nei quarti - 18 ; 6 ; 6 ; 18 in semifinale).
            </p>
        </div>
    </div>
@endsection