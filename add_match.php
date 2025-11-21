<?php
session_start(); // This line fixes the login redirect issue

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'header.php';
include 'db.php'; // Include db for fetching tournaments
?>

<style>
    /* --- Modern Form UI --- */
    .form-wrapper {
        max-width: 700px;
        margin: 3rem auto;
        padding: 2.5rem;
        background-color: var(--card-bg-color);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        box-shadow: 0 8px 24px var(--shadow-color);
    }
    .form-header h2 {
        margin-top: 0;
        margin-bottom: 0.5rem;
        font-size: 1.8rem;
    }
    .form-header p {
        margin-bottom: 2rem;
        color: var(--text-color);
        opacity: 0.7;
    }
    .form-header a {
        color: var(--primary-color);
        font-weight: 500;
    }
    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1.5rem;
    }
    .form-group {
        margin-bottom: 1rem;
    }
    .full-width {
        grid-column: 1 / -1;
    }
    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        font-size: 0.9em;
    }
    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 0.8rem 1rem;
        border-radius: 8px;
        border: 1px solid var(--border-color);
        background-color: var(--background-color);
        color: var(--text-color);
        font-size: 1rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }
    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.2);
    }
    .btn-submit {
        width: 100%;
        padding: 0.9rem;
        border: none;
        border-radius: 8px;
        background-color: var(--primary-color);
        color: white;
        font-size: 1.1rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.3s;
    }
    .btn-submit:hover {
        background-color: var(--primary-hover);
    }
</style>

<div class="form-wrapper">
    <div class="form-header">
        <h2>Add Your Match Score</h2>
        <p>Don't see your tournament? <a href="create_tournament.php">Create one first!</a></p>
    </div>

    <form action="handle_add_match.php" method="post">
        <div class="form-group full-width">
            <label for="tournament_id">Select Tournament</label>
            <select id="tournament_id" name="tournament_id" required>
                <option value="" disabled selected>-- Choose a Tournament --</option>
                <?php
                // Fetch all tournaments from the database
                $result = $conn->query("SELECT * FROM tournaments ORDER BY name ASC");
                while ($tournament = $result->fetch_assoc()) {
                    echo '<option value="' . $tournament['id'] . '">' . htmlspecialchars($tournament['name']) . '</option>';
                }
                ?>
            </select>
        </div>
        
        <div class="form-grid">
            <div class="form-group">
                <label for="team_a_name">Team A Name</label>
                <input type="text" name="team_a_name" required>
            </div>
            <div class="form-group">
                <label for="team_a_score">Team A Score (e.g., 150/8)</label>
                <input type="text" name="team_a_score" required>
            </div>

            <div class="form-group">
                <label for="team_b_name">Team B Name</label>
                <input type="text" name="team_b_name" required>
            </div>
            <div class="form-group">
                <label for="team_b_score">Team B Score (e.g., 151/5)</label>
                <input type="text" name="team_b_score" required>
            </div>
        </div>
        
        <div class="form-group full-width">
            <label for="result_summary">Result Summary (e.g., Team B won by 5 wickets)</label>
            <textarea name="result_summary" rows="3"></textarea>
        </div>

        <div class="form-group full-width">
            <button type="submit" name="add_match" class="btn-submit">Submit Score</button>
        </div>
    </form>
</div>

<?php include 'footer.php'; ?>