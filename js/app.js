const BASE_URL = window.location.origin;
console.log('BASE_URL:', BASE_URL);
console.log('Full URL:', BASE_URL + '/get_data.php?type=dashboard');

class App {
    constructor() {
        this.initTheme();
        this.initSidebar();
        this.initNavbar();
    }

    initTheme() {
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', () => this.toggleTheme());
        }
    }

    async toggleTheme() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-theme', newTheme);
        
        try {
            const response = await fetch(`${BASE_URL}/set_theme.php`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ theme: newTheme })
            });
            
            if (response.ok) {
                this.updateThemeIcon(newTheme);
            }
        } catch (error) {
            console.error('Failed to save theme:', error);
        }
    }

    updateThemeIcon(theme) {
        const themeToggle = document.getElementById('themeToggle');
        if (themeToggle) {
            const icon = themeToggle.querySelector('i');
            if (icon) {
                icon.className = `icon-${theme === 'dark' ? 'sun' : 'moon'}`;
            }
        }
    }

    initSidebar() {
        const toggleButton = document.getElementById('toggleSidebar');
        const sidebar = document.querySelector('.sidebar');
        
        if (toggleButton && sidebar) {
            toggleButton.addEventListener('click', () => {
                sidebar.classList.toggle('open');
            });

            document.addEventListener('click', (e) => {
                if (window.innerWidth <= 768 && 
                    !sidebar.contains(e.target) && 
                    !toggleButton.contains(e.target)) {
                    sidebar.classList.remove('open');
                }
            });
        }
    }

    initNavbar() {
    }

    async fetchData(endpoint, options = {}) {
        try {
            const response = await fetch(`${BASE_URL}/${endpoint}`, {
                headers: {
                    'Content-Type': 'application/json',
                    ...options.headers
                },
                ...options
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            return await response.json();
        } catch (error) {
            console.error('Fetch error:', error);
            throw error;
        }
    }

    showLoading(container) {
        container.innerHTML = `
            <div class="loading">
                <div class="loading-spinner"></div>
                <p>Loading...</p>
            </div>
        `;
    }

    showError(container, message) {
        container.innerHTML = `
            <div class="error-message">
                <p>${message}</p>
            </div>
        `;
    }

    updateRouterStatus(status) {
        const indicator = document.getElementById('routerStatusIndicator');
        const text = document.getElementById('routerStatusText');
        
        if (indicator && text) {
            indicator.className = 'status-indicator';
            
            switch (status) {
                case 'online':
                    indicator.classList.add('online');
                    text.textContent = 'Online';
                    break;
                case 'offline':
                    indicator.classList.add('offline');
                    text.textContent = 'Offline';
                    break;
                default:
                    indicator.classList.add('checking');
                    text.textContent = 'Checking...';
            }
        }
    }

    formatBytes(bytes, precision = 2) {
        const units = ['B', 'KB', 'MB', 'GB', 'TB'];
        bytes = Math.max(bytes, 0);
        const pow = Math.min(Math.floor((bytes ? Math.log(bytes) : 0) / Math.log(1024)), units.length - 1);
        bytes /= Math.pow(1024, pow);
        return bytes.toFixed(precision) + ' ' + units[pow];
    }

    formatUptime(seconds) {
        const days = Math.floor(seconds / 86400);
        const hours = Math.floor((seconds % 86400) / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        
        const uptime = [];
        if (days > 0) uptime.push(days + 'd');
        if (hours > 0) uptime.push(hours + 'h');
        if (minutes > 0) uptime.push(minutes + 'm');
        if (secs > 0 || uptime.length === 0) uptime.push(secs + 's');
        
        return uptime.join(' ');
    }

    formatDuration(seconds) {
        const hours = Math.floor(seconds / 3600);
        const minutes = Math.floor((seconds % 3600) / 60);
        const secs = seconds % 60;
        
        return `${hours.toString().padStart(2, '0')}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }

    createChart(containerId, options) {
        if (typeof Highcharts === 'undefined') {
            console.error('Highcharts not loaded');
            return null;
        }

        const container = document.getElementById(containerId);
        if (!container) {
            console.error(`Container ${containerId} not found`);
            return null;
        }

        return Highcharts.chart(containerId, {
            credits: {
                enabled: false
            },
            ...options
        });
    }
}

const app = new App();