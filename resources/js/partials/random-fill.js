// Solo per provare in locale: i pulsanti esistono solo con APP_ENV=local.
// Riempie i campi dei gol con numeri casuali da 0 a 4 e, se richiesto,
// salva tutti i gironi uno dopo l'altro con i loro form.

const MAX_GOALS = 4

function randomGoals() {
    return Math.floor(Math.random() * (MAX_GOALS + 1))
}

function fillAll() {
    document.querySelectorAll('[data-goal-input]').forEach(input => {
        input.value = randomGoals()
    })
}

async function fillAndSaveAll(button) {
    fillAll()
    button.disabled = true

    const forms = document.querySelectorAll('[data-group-form]')
    let failed = 0

    for (const [i, form] of forms.entries()) {
        button.textContent = `Salvataggio ${i + 1}/${forms.length}…`
        const response = await fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: { Accept: 'text/html' },
        })
        if (!response.ok) failed++
    }

    if (failed) {
        alert(`${failed} gironi non salvati.`)
    }
    window.location.reload()
}

document.querySelector('[data-random-fill]')?.addEventListener('click', fillAll)

const saveAllButton = document.querySelector('[data-random-fill-save]')
saveAllButton?.addEventListener('click', () => fillAndSaveAll(saveAllButton))
