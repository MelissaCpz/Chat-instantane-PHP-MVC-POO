const box = document.querySelector(".messages_box");

async function loadMessages() {
    try {
        const response = await fetch("messages.php");
        const html = await response.text();
        box.innerHTML = html;

    } catch (error) {
        console.error("Erreur lors du chargement des messages :", error);
    }
}

// Charger immédiatement
loadMessages();

// Actualiser toutes les 500 ms
setInterval(loadMessages, 500);

// Recharge instantanément après l’envoi du message
document.querySelector('.send_message').addEventListener('submit', () => {
    setTimeout(loadMessages, 50);
});

