document.addEventListener("DOMContentLoaded", function() {
    
    // Example of dynamically changing the content of the Health Status tile
    const healthStatusTile = document.querySelector('.tile h4');
    const healthStatusText = document.querySelector('.tile p');

    // Simulating an update (This could come from an API or a backend)
    setTimeout(() => {
        healthStatusTile.textContent = "Updated Health Status";
        healthStatusText.textContent = "Your health status is stable. Continue maintaining a healthy lifestyle!";
    }, 3000);

    // Example of updating the "Messages" tile
    const messagesTile = document.querySelectorAll('.tile')[2];
    const messagesText = messagesTile.querySelector('p');

    // Simulating new messages
    setTimeout(() => {
        messagesText.textContent = "You have 10 new messages";
        messagesTile.style.backgroundColor = '#d0e4ff'; // Changed highlight color to match new blue theme
    }, 5000);

    // Sidebar toggle button and event listener removed to eliminate the three lines icon in the header

    // Example of opening a modal with more info about a report
    const reportTiles = document.querySelectorAll('.tile ul li');
    reportTiles.forEach((report) => {
        report.addEventListener('click', () => {
            alert(`Opening details for: ${report.textContent}`);
        });
    });
});
