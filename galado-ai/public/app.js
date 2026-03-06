// Frontend minimal: Web Speech + fetch API
const mic = document.getElementById('mic');
const chat = document.getElementById('chat');
const input = document.getElementById('textInput');
const send = document.getElementById('send');

let recognizing = false;
let recognition;
if ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window) {
  const SR = window.SpeechRecognition || window.webkitSpeechRecognition;
  recognition = new SR();
  recognition.lang = 'pt-BR';
  recognition.interimResults = false;
  recognition.onresult = (e) => {
    const text = e.results[0][0].transcript;
    input.value = text;
    sendMessage(text);
  }
}

mic.addEventListener('click', () => {
  if (!recognition) return alert('SpeechRecognition não disponível');
  if (recognizing) { recognition.stop(); recognizing=false; mic.textContent='🎤 Falar'; }
  else { recognition.start(); recognizing=true; mic.textContent='⏹️ Parar'; }
});

send.addEventListener('click', () => {
  sendMessage(input.value);
});

async function sendMessage(text) {
  if (!text) return;
  append('Você', text);
  input.value = '';
  // Envie para a API — substitua token por login real
  const token = localStorage.getItem('galado_token') || '';
  const res = await fetch('/galado-ai/api/assistant/assistant.php', {
    method:'POST',
    headers:{'Content-Type':'application/json','Authorization':'Bearer '+token},
    body: JSON.stringify({text})
  });
  const data = await res.json();
  append('Galado', data.message || JSON.stringify(data));
}

function append(who, text) {
  const el = document.createElement('div');
  el.className = 'p-2 rounded';
  el.innerHTML = `<strong>${who}:</strong> <div>${escapeHtml(text)}</div>`;
  chat.appendChild(el);
  chat.scrollTop = chat.scrollHeight;
}

function escapeHtml(str){ return str.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c])); }
