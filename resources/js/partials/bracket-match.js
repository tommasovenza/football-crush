// Partite del tabellone, nel pronostico e nell'area admin: sotto il risultato mostra la scelta giusta
// (pareggio: chi passa ai rigori; vittoria: 90' o supplementari)
// e segna la squadra che passa. Il controllo vero lo fa il server.

function initMatch(match) {
    const [home, away] = match.querySelectorAll('[data-goals]')
    const penalties = match.querySelector('[data-choice="winner"]')
    const decidedIn = match.querySelector('[data-choice="decided_in"]')

    function through() {
        if (home.value === '' || away.value === '') return null
        const difference = Number(home.value) - Number(away.value)
        if (difference !== 0) return difference > 0 ? 'home' : 'away'
        return penalties.querySelector('input:checked')?.dataset.side ?? null
    }

    function update() {
        const filled = home.value !== '' && away.value !== ''
        const draw = filled && Number(home.value) === Number(away.value)
        penalties.hidden = !draw
        decidedIn.hidden = !filled || draw

        const side = through()
        match.querySelectorAll('[data-side-row]').forEach(row => {
            row.toggleAttribute('data-through', row.dataset.sideRow === side)
        })
    }

    match.addEventListener('input', update)
    // Anche all'apertura: il browser può aver ripristinato i campi tornando indietro.
    update()
}

document.querySelectorAll('[data-bracket-match]').forEach(initMatch)

// Dopo un salvataggio con errori porta alla prima partita da correggere.
window.addEventListener('load', () => {
    document.querySelector('[data-match-error]')?.scrollIntoView({ block: 'center' })
})
