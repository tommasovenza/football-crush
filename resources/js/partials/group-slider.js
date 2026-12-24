// Slider dei gironi (/torneo e gironi del pronostico), dei turni del tabellone
// e delle partite nell'area admin:
// un girone o un turno alla volta.
// Lo scorrimento col dito lo fa il browser (scroll-snap orizzontale);
// qui si sincronizzano pulsanti, frecce e #girone-X nell'indirizzo.

function initSlider(slider) {
    const track = slider.querySelector('[data-slider-track]')
    const slides = [...track.children]
    const buttons = slider.querySelectorAll('nav [data-slide-to]')
    let current = -1

    // Il binario prende l'altezza del girone visibile, non del più lungo.
    function fitHeight() {
        track.style.height = slides[current].offsetHeight + 'px'
    }

    function mark(index, writeHash = true) {
        if (index === current) return
        current = index
        fitHeight()
        buttons.forEach((button, i) => button.setAttribute('aria-current', i === index ? 'true' : 'false'))
        slides.forEach((slide, i) => slide.toggleAttribute('inert', i !== index))
        if (writeHash) history.replaceState(null, '', '#' + slides[index].id)
    }

    function goTo(index, smooth = true, writeHash = true) {
        index = Math.max(0, Math.min(slides.length - 1, index))
        track.scrollTo({ left: index * track.clientWidth, behavior: smooth ? 'smooth' : 'instant' })
        mark(index, writeHash)
    }

    slider.addEventListener('click', event => {
        const link = event.target.closest('[data-slide-to]')
        if (!link) return
        event.preventDefault()
        goTo(Number(link.dataset.slideTo))
        // Su telefono i pulsanti possono essere fuori schermo: riporta in vista l'inizio dello slider.
        if (slider.getBoundingClientRect().top < 0) slider.scrollIntoView({ behavior: 'smooth' })
    })

    let timer
    track.addEventListener('scroll', () => {
        clearTimeout(timer)
        timer = setTimeout(() => mark(Math.round(track.scrollLeft / track.clientWidth)), 80)
    })

    // Frecce della tastiera quando il focus non è in un campo.
    slider.addEventListener('keydown', event => {
        if (event.target.matches('input, textarea, select')) return
        if (event.key === 'ArrowLeft') goTo(current - 1)
        if (event.key === 'ArrowRight') goTo(current + 1)
    })

    window.addEventListener('resize', () => { goTo(current, false); fitHeight() })

    // All'apertura: il girone dell'indirizzo (anche dopo "Salva girone"), altrimenti il primo.
    const fromHash = slides.findIndex(slide => '#' + slide.id === location.hash)
    // L'indirizzo non si tocca: scriverlo ora farebbe saltare la pagina oltre gli avvisi in cima.
    goTo(Math.max(0, fromHash), false, false)

    // Se il contenuto cambia altezza (le scelte del tabellone) il binario si adegua.
    const observer = new ResizeObserver(fitHeight)
    slides.forEach(slide => observer.observe(slide))
}

document.querySelectorAll('[data-group-slider]').forEach(initSlider)
