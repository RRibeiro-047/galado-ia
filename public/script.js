const recognition = new webkitSpeechRecognition();
recognition.lang = "pt-BR";
function startListening() {
    recognition.start();
}

recognition.onresult = function (event) {
    const text = event.results[0][0].transcript;
    document.getElementById("text").value = text;
    sendToServer(text);
}

function sendToServer(text) { }

feach("/api/process.php", {
    method: "POST",
    Headers: {
        "Content-Type": "application/json"
    },
    body: JSON.stringify({
        message: Text
    })
})

    .then(res => res.json())
    .then(data => {
        speak(data.response);
    })


function speak(text) {
    const spech = new SpeeachSynthesisUtterance(text);
    spech.lang = "pt-BR";
    speechSynthesis.speak(spech);
}


if(text.includes("jarvis")){

sendToServer(text)

}