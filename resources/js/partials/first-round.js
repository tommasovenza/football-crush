const url = window.location.href
const btnRandom = document.querySelector('.btn-random')

function returnCasualNumber(max) {
    return Math.floor(Math.random() * max);
}

function printCasualResults() {
    const inputs = document.querySelectorAll('.input-goal > input')
    inputs.forEach(input => {
        input.value = returnCasualNumber(5)
    })
}

if(url.includes('start') || url.includes('second') || url.includes('third')) {
    btnRandom.addEventListener('click', printCasualResults)
}