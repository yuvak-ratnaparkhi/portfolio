// Theme Toggle Logic
const themeToggleBtn = document.getElementById('theme-toggle');
const themeIcon = themeToggleBtn.querySelector('i');

// Force apply to document.body for maximum reliability
function setTheme(theme) {
    if (theme === 'dark') {
        document.body.setAttribute('data-theme', 'dark');
        localStorage.setItem('portfolio-theme', 'dark');
        themeIcon.className = 'fas fa-sun';
    } else {
        document.body.removeAttribute('data-theme');
        localStorage.setItem('portfolio-theme', 'light');
        themeIcon.className = 'fas fa-moon';
    }
}

// On page load, check local storage 
const savedTheme = localStorage.getItem('portfolio-theme') || 'light';
setTheme(savedTheme);

// Toggle listener
themeToggleBtn.addEventListener('click', () => {
    const isCurrentlyDark = document.body.getAttribute('data-theme') === 'dark';
    setTheme(isCurrentlyDark ? 'light' : 'dark');
});
