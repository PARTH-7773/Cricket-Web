<?php
include 'header.php'; 
?>

<section class="controls-section" style="margin-bottom: 2rem;">
    <div class="search-bar">
        <input type="text" placeholder="Search for matches, teams, or players...">
        <button><i class="fas fa-search"></i></button>
    </div>
</section>

<section class="matches-section">
    <h2 class="section-title">Live & Upcoming Matches</h2>
    <div class="card-grid" id="matches-container">
        </div>
</section>

<?php include 'footer.php'; ?>


<script>
document.addEventListener('DOMContentLoaded', () => {

    const matchesContainer = document.getElementById('matches-container');
    
    // You need to get your new, secret API key from cricketdata.org
    const apiKey = 'YOUR_NEW_SECRET_API_KEY_HERE';
    
    // You need to find the correct new URL from the cricketdata.org documentation
    const apiUrl = `https://api.cricketdata.org/v1/matches?apikey=${apiKey}&offset=0`;

    function fetchMatches() {
        matchesContainer.innerHTML = '<p style="text-align: center;">Loading latest scores...</p>';

        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                matchesContainer.innerHTML = ''; 

                if (data && data.data && data.data.length > 0) {
                    // Code to loop through matches and display them
                } else {
                    matchesContainer.innerHTML = '<p class="no-matches-message">No live or upcoming matches found.</p>';
                }
            })
            .catch(error => {
                console.error('Error fetching match data:', error);
                matchesContainer.innerHTML = '<p style-align: center; color: red;">Could not load match data. Please check your API key and URL.</p>';
            });
    }

    fetchMatches();
});
</script>