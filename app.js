const themeToggle = document.getElementById('theme-toggle');
const searchBar = document.getElementById('search-bar');
const snippetItems = document.querySelectorAll('.snippet-item');
const viewTitle = document.getElementById('view-title');
const viewCode = document.getElementById('view-code');

const sunIcon = `<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="5"/><path d="M12 1v2M12 21v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M1 12h2M21 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/></svg>`;
const moonIcon = `<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M12 1.992a10 10 0 1 0 9.236 13.838c.341 -.82 -.476 -1.644 -1.298 -1.31a6.5 6.5 0 0 1 -6.864 -10.787l.077 -.08c.551 -.63 .113 -1.653 -.758 -1.653h-.266l-.068 -.006l-.06 -.002z"/></svg>`;

if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark');
    themeToggle.innerHTML = moonIcon;
} else {
    themeToggle.innerHTML = sunIcon;
}

themeToggle.addEventListener('click', () => {
    document.body.classList.toggle('dark');
    if (document.body.classList.contains('dark')) {
        localStorage.setItem('theme', 'dark');
        themeToggle.innerHTML = moonIcon;
    } else {
        localStorage.setItem('theme', 'light');
        themeToggle.innerHTML = sunIcon;
    }
});

searchBar.addEventListener('input', (e) => {
    const term = e.target.value.toLowerCase();
    snippetItems.forEach(item => {
        const title = item.getAttribute('data-title');
        const lang = item.getAttribute('data-lang');
        if (title.includes(term) || lang.includes(term)) {
            item.style.display = 'flex';
        } else {
            item.style.display = 'none';
        }
    });
});

function displayCode(code, title, lang) {
    viewTitle.textContent = title;
    viewCode.textContent = code;
    viewCode.className = '';
    viewCode.classList.add('language-' + lang);
    Prism.highlightElement(viewCode);
}

function copyToClipboard() {
    const codeText = viewCode.textContent;
    navigator.clipboard.writeText(codeText);
}

function removeSnippet(event, id) {
    event.stopPropagation();
    if (confirm("Are you sure you want to delete this snippet?")) {
        window.location.href = `delete-snippet.php?id=${id}`;
    }
}