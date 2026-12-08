(() => {
    const initDashboardCharts = () => {
        const payload = document.getElementById('dashboard-chart-data');
        if (!payload || !window.Chart) return;

        let data;
        try {
            data = JSON.parse(payload.textContent || '{}');
        } catch (error) {
            console.error('Unable to read dashboard chart data.', error);
            return;
        }

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fontFamily = 'Inter, system-ui, sans-serif';
        window.Chart.defaults.font.family = fontFamily;
        window.Chart.defaults.color = '#607993';

        const domainCanvas = document.getElementById('news-domain-chart');
        if (domainCanvas && Array.isArray(data.domains)) {
            const domainTotal = data.domains.reduce((sum, item) => sum + Number(item.count || 0), 0);
            const domainValues = data.domains.map((item) => Number(item.count || 0));
            const hasDomainData = domainTotal > 0;

            new window.Chart(domainCanvas, {
                type: 'doughnut',
                data: {
                    labels: hasDomainData ? data.domains.map((item) => item.label) : ['No news yet'],
                    datasets: [{
                        data: hasDomainData ? domainValues : [1],
                        backgroundColor: hasDomainData ? data.domains.map((item) => item.color) : ['#dce8f2'],
                        borderColor: '#fff',
                        borderWidth: 3,
                        hoverOffset: hasDomainData ? 5 : 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '72%',
                    animation: reducedMotion ? false : { duration: 650, easing: 'easeOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            enabled: hasDomainData,
                            callbacks: {
                                label: (context) => ` ${context.label}: ${context.raw}`,
                            },
                        },
                    },
                },
            });
        }

        const activityCanvas = document.getElementById('content-activity-chart');
        if (activityCanvas && data.activity) {
            new window.Chart(activityCanvas, {
                type: 'bar',
                data: {
                    labels: data.activity.labels || [],
                    datasets: [
                        {
                            label: 'News published',
                            data: data.activity.news || [],
                            backgroundColor: '#1477c9',
                            borderRadius: 6,
                            maxBarThickness: 24,
                        },
                        {
                            label: 'Gallery albums created',
                            data: data.activity.albums || [],
                            backgroundColor: '#0aa7ad',
                            borderRadius: 6,
                            maxBarThickness: 24,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: reducedMotion ? false : { duration: 650, easing: 'easeOutQuart' },
                    interaction: { mode: 'index', intersect: false },
                    plugins: {
                        legend: { display: false },
                        tooltip: { backgroundColor: '#12395c', padding: 10, cornerRadius: 8 },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            border: { display: false },
                            ticks: { maxRotation: 0, autoSkip: false, font: { size: 10 } },
                        },
                        y: {
                            beginAtZero: true,
                            suggestedMax: 1,
                            ticks: { precision: 0, stepSize: 1, font: { size: 10 } },
                            grid: { color: '#e8eff6', drawTicks: false },
                            border: { display: false, dash: [3, 4] },
                        },
                    },
                },
            });
        }
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initDashboardCharts, { once: true });
    } else {
        initDashboardCharts();
    }
})();
