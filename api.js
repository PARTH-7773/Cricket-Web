document.addEventListener('DOMContentLoaded', () => {
    // --- Dark/Light Mode Toggle ---
    const themeToggleBtn = document.getElementById('theme-toggle');
    const currentTheme = localStorage.getItem('theme');

    if (currentTheme === 'dark') {
        document.body.classList.add('dark-mode');
    }

    themeToggleBtn.addEventListener('click', () => {
        document.body.classList.toggle('dark-mode');
        let theme = 'light';
        if (document.body.classList.contains('dark-mode')) {
            theme = 'dark';
        }
        localStorage.setItem('theme', theme);
    });

    // --- AJAX/Fetch for Live Scores (Real Implementation) ---

    // IMPORTANT: Replace this with your actual API key from CricAPI
    const apiKey = 'https:api.cricapi.com/v1/match_info?apikey=736479dd-c13a-4c2e-a4a8-82a6e74542dd&id=58288329-a595-4fda-b6d1-3b0ed39e962d';
    const cricApiUrl = `https://api.cricketdata.org/v1/matches?apikey=${apiKey}&offset=0`;
    // console.log(cricApiUrl);

    const liveScoresContainer = document.getElementById('live-scores-container');

    function fetchLiveScores() {
        // Show a loading message while we fetch data
        liveScoresContainer.innerHTML = '<p style="text-align: center;">Loading live scores...</p>';

        fetch(cricApiUrl)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok. Status: ' + response.status);
                }
                return response.json();
            })
            .then(data => {
                // IMPORTANT: Log the data to the console to see its structure
                console.log(data); 

                // Clear the loading message
                liveScoresContainer.innerHTML = '';

                // Check if the API returned any data and if it has a 'data' property
                if (data && data.data && data.data.length > 0) {
                    data.data.forEach(match => {
                        // Create the HTML for the match card using data from the API
                        const matchCardHTML = `
                            <article class="match-card live">
                                <div class="card-header">
                                    <span class="match-status">🔴 LIVE</span>
                                    <span class="match-venue">${match.venue || 'N/A'}</span>
                                </div>
                                <div class="card-body">
                                    <div class="team">
                                        <img src="${match.teamInfo[0]?.img || 'https://via.placeholder.com/40'}" alt="${match.teamInfo[0]?.name || 'Team A'} Logo" class="team-logo">
                                        <span class="team-name">${match.teamInfo[0]?.name || 'Team A'}</span>
                                        <span class="team-score">${match.score[0]?.r}/${match.score[0]?.w} (${match.score[0]?.o})</span>
                                    </div>
                                    <div class="team">
                                        <img src="${match.teamInfo[1]?.img || 'https://via.placeholder.com/40'}" alt="${match.teamInfo[1]?.name || 'Team B'} Logo" class="team-logo">
                                        <span class="team-name">${match.teamInfo[1]?.name || 'Team B'}</span>
                                        <span class="team-score">${match.score[1]?.r}/${match.score[1]?.w} (${match.score[1]?.o})</span>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <p class="match-summary">${match.status}</p>
                                    <a href="#" class="btn-details">Full Scorecard</a>
                                </div>
                            </article>
                        `;
                        // Add the new card to the container
                        liveScoresContainer.insertAdjacentHTML('beforeend', matchCardHTML);
                    });
                } else {
                    liveScoresContainer.innerHTML = '<p style="text-align: center;">No live matches at the moment.</p>';
                }
            })
            .catch(error => {
                console.error('Error fetching live scores:', error);
                // Show a user-friendly error message
                liveScoresContainer.innerHTML = '<p style="text-align: center; color: red;">Could not load live scores. Please check your API key or try again later.</p>';
            });
    }

    // Run the function to get scores when the page loads
    fetchLiveScores();

    // Optional: Refresh scores every 60 seconds (60000 milliseconds)
    setInterval(fetchLiveScores, 60000);
});