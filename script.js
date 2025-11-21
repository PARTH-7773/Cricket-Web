document.addEventListener('DOMContentLoaded', () => {
    // --- Dark/Light Mode Toggle ---
    let themeToggleBtn = document.getElementById('theme-toggle');
    const currentTheme = localStorage.getItem('theme');
    let btn = document.querySelector(".btn"); 

    // Apply the saved theme on page load
    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
    }

    themeToggleBtn.addEventListener('click', () => {
        // Toggle the .dark-mode class on the body
        document.body.classList.toggle('dark-mode');

        // Save the user's preference to localStorage
        let theme = 'light';
        themeToggleBtn.style.color = "black";

        if (document.body.classList.contains('dark-mode')) {
            theme = 'dark';
            themeToggleBtn.style.color ="white";
        }
        localStorage.setItem('theme', theme);
    });


    // --- AJAX/Fetch for Live Scores (Placeholder) ---
    // This function will fetch live scores and update the DOM without a page refresh.
    function fetchLiveScores() {
        // We will use the Fetch API
        fetch('https://cricbuzz-cricket2.p.rapidapi.com/mcenter/v1/100238/leanback') // Replace with your actual Cricket API endpoint
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.json();
            })
            .then(data => {
                const container = document.getElementById('live-scores-container');
                container.innerHTML = ''; // Clear existing static content

                // Loop through the match data and create cards
                data.matches.forEach(match => {
                    const matchCardHTML = `
                        <article class="match-card live">
                            <div class="card-header">
                                <span class="match-status">🔴 LIVE</span>
                                <span class="match-venue">${match.venue}</span>
                            </div>
                            <div class="card-body">
                                <div class="team">
                                    <img src="${match.teamInfo.img}" alt="${match.teamInfo.name} Logo" class="team-logo">
                                    <span class="team-name">${match.team1.shortname}</span>
                                    <span class="team-score">${match.team1.score}</span>
                                </div>
                                <div class="team">
                                    <img src="${match.team2.logo}" alt="${match.team2.name} Logo" class="team-logo">
                                    <span class="team-name">${match.team2.name}</span>
                                    <span class="team-score">${match.team2.score}</span>
                                </div>
                            </div>
                            <div class="card-footer">
                                <p class="match-summary">${match.summary}</p>
                                <a href="match-details.php?id=${match.id}" class="btn-details">Full Scorecard</a>
                            </div>
                        </article>
                    `;
                    container.insertAdjacentHTML('beforeend', matchCardHTML);
                });
            })
            .catch(error => {
                console.error('Error fetching live scores:', error);
                const container = document.getElementById('live-scores-container');
                // You might want to show an error message to the user in a more elegant way
                container.innerHTML = '<p>Could not load live scores at the moment. Please try again later.</p>';
            });
    }

    // Call the function to fetch scores when the page loads
    fetchLiveScores(); // Uncomment this when you have a real API

    // Optionally, refresh scores every 30 seconds
    setInterval(fetchLiveScores, 30000);
});