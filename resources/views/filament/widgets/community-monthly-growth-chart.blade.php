<div>
    <canvas id="community-growth" width="800" height="260"></canvas>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const data = @json($this->getData());
            const labels = data.labels.map(l => {
                const parts = l.split('-');
                const d = new Date(parts[0], parts[1]-1, 1);
                return d.toLocaleString(undefined, { month: 'short', year: 'numeric' });
            });

            const ctx = document.getElementById('community-growth');
            const colors = ['#3B82F6','#10B981','#F59E0B','#EF4444','#8B5CF6','#06B6D4'];
            const datasets = Object.keys(data.series).map((key, idx) => ({
                label: key.replace(/([A-Z])/g, ' $1').replace(/^./, s => s.toUpperCase()),
                data: data.series[key],
                borderColor: colors[idx % colors.length],
                backgroundColor: colors[idx % colors.length],
                tension: 0.2,
                fill: false,
            }));

            new Chart(ctx.getContext('2d'), {
                type: 'line',
                data: { labels, datasets },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    }
                }
            });
        })();
    </script>
</div>
