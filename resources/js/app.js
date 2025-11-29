import './bootstrap';
console.log('ali');
Echo.channel('social-mood')
    .listen('EmojiBroadcast',test);

function test(event){

   const countEl = document.getElementById(`count-${event.emoji}`)
    let counterEl = parseInt(countEl.innerText)
    counterEl++

    countEl.innerText = `${counterEl}`

   console.log(countEl)


}

