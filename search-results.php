<?php
include 'db.php';

$search = "";
$snippets = [];

if (isset($_GET['query'])) {
    $search = mysqli_real_escape_string($conn, $_GET['query']);
    $sql = "SELECT * FROM snippets WHERE title LIKE '%$search%' OR language LIKE '%$search%' OR code_block LIKE '%$search%' ORDER BY id DESC";
    $result = mysqli_query($conn, $sql);
    while ($row = mysqli_fetch_assoc($result)) {
        $snippets[] = $row;
    }
}
$count = count($snippets);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - CodeVault</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/prism/1.29.0/themes/prism-tomorrow.min.css">
</head>
<body class="search-results-page">

    <div class="header">
        <h2><a href="index.php">CodeVault</a></h2>
        <div class="header-right">
            <button class="mode-btn" id="theme-toggle">
                <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/>
            </svg>
            </button>
        </div>
    </div>

    <div class="header-bottom search-results-nav">
        <a href="index.php" class="btn-1 back-btn">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
            Back
        </a>
        <form action="search-results.php" method="GET" class="search search-results-form">
            <span class="search-icon"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-file-search"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M14 3v4a1 1 0 0 0 1 1h4" /><path d="M12 21h-5a2 2 0 0 1 -2 -2v-14a2 2 0 0 1 2 -2h7l5 5v4.5" /><path d="M14 17.5a2.5 2.5 0 1 0 5 0a2.5 2.5 0 1 0 -5 0" /><path d="M18.5 19.5l2.5 2.5" /></svg></span>
            <input type="text" name="query" id="search-bar" placeholder="Search snippets..." value="<?php echo htmlspecialchars($search); ?>">
        </form>
    </div>

    <div class="hero search-results-hero">
        <div class="portal">
            <h2>Search Results for "<?php echo htmlspecialchars($search); ?>" (<?php echo $count; ?> found)</h2>
        </div>

        <div class="main-portal search-results-portal">
            <div class="main-portal-text full-width">
                <h2 id="view-title">Select a snippet below to view</h2>
            </div>

            <div class="cards search-results-cards">
                <?php if ($count > 0): ?>
                    <?php foreach ($snippets as $snippet): ?>
                        <div class="card-snippet-item snippet-item" data-title="<?php echo htmlspecialchars(strtolower($snippet['title'])); ?>" data-lang="<?php echo htmlspecialchars(strtolower($snippet['language'])); ?>" onclick="displayCode(<?php echo htmlspecialchars(json_encode($snippet['code_block'])); ?>, '<?php echo htmlspecialchars($snippet['title']); ?>', '<?php echo htmlspecialchars(strtolower($snippet['language'])); ?>')">
                            <div class="left">
                                <div class="card-p"><?php echo htmlspecialchars($snippet['title']); ?></div>
                                <div class="card-lang"><?php echo htmlspecialchars($snippet['language']); ?></div>
                            </div>
                            <div class="right" onclick="removeSnippet(event, <?php echo $snippet['id']; ?>)">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-x"><path stroke="none" d="M0 0h24v24H0z" fill="none" /><path d="M18 6l-12 12" /><path d="M6 6l12 12" /></svg>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No snippets match your search criteria.</p>
                <?php endif; ?>
            </div>

            <div class="main-portal-text full-width">
                <div class="code-preview-container">
                    <pre class="code-block-view"><code id="view-code"></code></pre>
                </div>
                <div class="action-bar">
                    <button class="btn-1" id="copy-btn" onclick="copyToClipboard()">Copy Code</button>
                </div>
            </div>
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