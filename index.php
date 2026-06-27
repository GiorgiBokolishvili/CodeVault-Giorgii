<?php
include 'db.php';

$result = $conn->query("SELECT * FROM snippets ORDER BY id DESC");
$snippets = [];

while ($row = mysqli_fetch_assoc($result)) {
    $snippets[] = $row;
}
$count = count($snippets);
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Snippet Vault</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css">
</head>
<body>
    <div class="header">
        <h2>CodeVault</h2>
        <div class="header-right">
            <button class="mode-btn" id="theme-toggle" onclick="toggleTheme()">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
            </svg>
            </button>
        </div>
    </div>

    <div class="header-bottom">
        <form action="search-results.php" method="GET" class="search" id="search-form">
            <span class="search-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file-search"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M12 21h-5a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v4.5" /><path d="M14 17.5a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0" /><path d="M18.5 19.5l2.5 2.5" /></svg></span>
            <input type="text" name="query" id="search-bar" placeholder="Search snippets...">
        </form>
    </div>

    <div class="hero">
        <div class="main-portal">
            <div class="main-portal-text" style="width: 100%; max-width: 600px; margin: 0 auto;">
                <h2>Add New Snippet</h2>
                <form action="save-snippet.php" method="POST" class="snippet-form">
                    <input class="form-input" type="text" name="title" placeholder="Title" required>
                    <select class="form-select" name="language">
                        <option value="PHP">PHP</option>
                        <option value="JavaScript">JavaScript</option>
                        <option value="HTML">HTML</option>
                        <option value="CSS">CSS</option>
                        <option value="SQL">SQL</option>
                    </select>
                    <textarea name="code_block" placeholder="Paste your code here..." required class="form-textarea"></textarea>
                    <button type="submit" class="btn-1">Save Snippet</button>
                </form>
            </div>              
        </div>

        <div class="portal" style="text-align: center; margin-top: 40px;">
            <a href='snippets-page.php'>
                <h2>View Your Snippets Page</h2>
            </a>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; <?php echo date("Y"); ?> CodeVault. All rights reserved.</p>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/prism.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-markup-javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-php.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/components/prism-sql.min.js"></script>
    <script src="app.js"></script>
</body>
</html>