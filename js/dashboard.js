class Dashboard {
    constructor() {
        this.refreshInterval = 5000;
        this.refreshTimer = null;
        this.trafficChart = null;
        this.init();
    }

    async init() {
        await this.loadDashboardData();
        this.startAutoRefresh();
    }

    async loadDashboardData() {
        try {
            if (typeof app === 'undefined') {
                console.error('app is not defined');
                return;
            }
            
            const data = await app.fetchData('get_data.php?type=dashboard');
            
            if (data.error) {
                console.error('Dashboard error:', data.error);
                return;
            }

            this.updateCards(data.data);
            this.updateTrafficChart(data.data);
            app.updateRouterStatus(data.data.router_status || 'online');
        } catch (error) {
            console.error('Failed to load dashboard data:', error);
            if (typeof app !== 'undefined') {
                app.updateRouterStatus('offline');
            }
        }
    }

    updateCards(data) {
        const updateCard = (id, value, label, trend = null) => {
            const valueEl = document.querySelector(`#${id} .card-value`);
            const labelEl = document.querySelector(`#${id} .card-label`);
            const trendEl = document.querySelector(`#${id} .card-trend`);

            if (valueEl) valueEl.textContent = value;
            if (labelEl) labelEl.textContent = label;
            
            if (trendEl && trend) {
                trendEl.textContent = trend.direction === 'up' 
                    ? `↑ ${trend.value}%` 
                    : `↓ ${trend.value}%`;
                trendEl.className = `card-trend ${trend.direction}`;
            }
        };

        if (data.resources) {
            const { cpu_load, free_memory, total_memory, free_hdd, total_hdd, uptime } = data.resources;
            
            const cpuValue = parseFloat(cpu_load);
            updateCard('cpuCard', `${cpuValue}%`, 'CPU Load');
            
            const memUsed = parseInt(total_memory) - parseInt(free_memory);
            const memPercent = ((memUsed / parseInt(total_memory)) * 100).toFixed(1);
            updateCard('memoryCard', `${memPercent}%`, 'Memory Usage');
            
            const hddUsed = parseInt(total_hdd) - parseInt(free_hdd);
            const hddPercent = ((hddUsed / parseInt(total_hdd)) * 100).toFixed(1);
            updateCard('diskCard', `${hddPercent}%`, 'Disk Usage');
            
            const uptimeStr = typeof app !== 'undefined' ? app.formatUptime(parseInt(uptime)) : uptime;
            updateCard('uptimeCard', uptimeStr, 'Uptime');
        }

        if (data.users) {
            const { hotspot, ppp } = data.users;
            const totalUsers = hotspot.length + ppp.length;
            updateCard('usersCard', totalUsers, 'Active Users');
        }
    }

    updateTrafficChart(data) {
        const containerId = 'trafficChart';
        const container = document.getElementById(containerId);
        
        if (!container) return;

        if (this.trafficChart) {
            this.trafficChart.destroy();
        }

        const categories = [];
        const inboundData = [];
        const outboundData = [];

        if (data.traffic && Array.isArray(data.traffic)) {
            data.traffic.forEach((item, index) => {
                categories.push(item.name || `Interface ${index + 1}`);
                inboundData.push(parseFloat(item.rx) || 0);
                outboundData.push(parseFloat(item.tx) || 0);
            });
        }

        this.trafficChart = app.createChart(containerId, {
            chart: {
                type: 'column',
                backgroundColor: 'transparent'
            },
            title: {
                text: 'Interface Traffic (bps)',
                style: {
                    color: '#212529'
                }
            },
            xAxis: {
                categories: categories,
                labels: {
                    style: {
                        color: '#6c757d'
                    }
                }
            },
            yAxis: {
                title: {
                    text: 'Bits per Second',
                    style: {
                        color: '#6c757d'
                    }
                },
                labels: {
                    formatter: function() {
                        return typeof app !== 'undefined' ? app.formatBytes(this.value, 1) : this.value;
                    },
                    style: {
                        color: '#6c757d'
                    }
                }
            },
            tooltip: {
                formatter: function() {
                    return `<strong>${this.x}</strong><br/>
                            Inbound: ${typeof app !== 'undefined' ? app.formatBytes(this.y, 2) : this.y}/s<br/>
                            Outbound: ${typeof app !== 'undefined' ? app.formatBytes(this.point.stackTotal - this.y, 2) : this.point.stackTotal - this.y}/s`;
                }
            },
            plotOptions: {
                column: {
                    stacking: 'normal',
                    dataLabels: {
                        enabled: false
                    }
                }
            },
            series: [
                {
                    name: 'Inbound',
                    data: inboundData,
                    color: '#28a745'
                },
                {
                    name: 'Outbound',
                    data: outboundData,
                    color: '#007bff'
                }
            ],
            legend: {
                itemStyle: {
                    color: '#212529'
                }
            }
        });

        if (this.trafficChart) {
            this.trafficChart.update({
                title: {
                    style: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#e0e0e0' : '#212529'
                    }
                },
                xAxis: {
                    labels: {
                        style: {
                            color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#a0a0a0' : '#6c757d'
                        }
                    }
                },
                yAxis: {
                    title: {
                        style: {
                            color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#a0a0a0' : '#6c757d'
                        }
                    },
                    labels: {
                        style: {
                            color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#a0a0a0' : '#6c757d'
                        }
                    }
                },
                legend: {
                    itemStyle: {
                        color: document.documentElement.getAttribute('data-theme') === 'dark' ? '#e0e0e0' : '#212529'
                    }
                }
            });
        }
    }

    startAutoRefresh() {
        if (this.refreshTimer) {
            clearInterval(this.refreshTimer);
        }

        this.refreshTimer = setInterval(() => {
            this.loadDashboardData();
        }, this.refreshInterval);
    }

    stopAutoRefresh() {
        if (this.refreshTimer) {
            clearInterval(this.refreshTimer);
            this.refreshTimer = null;
        }
    }
}

let dashboard;

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.dashboard-page')) {
        dashboard = new Dashboard();
    }
});