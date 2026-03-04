<div>
    <div class="grid grid-cols-2 gap-4">
        @foreach($this->getData()['perResource'] as $resource)
            <div class="bg-white p-4 rounded shadow">
                <h3 class="text-sm font-medium">{{ $resource['label'] }}</h3>
                <canvas id="chart-{{ \Illuminate\Support\Str::slug($resource['label']) }}" width="200" height="140"></canvas>
                <div class="mt-2 text-xs text-gray-600">Verified: {{ $resource['verified'] }} — Pending: {{ $resource['pending'] }}</div>
            </div>
        @endforeach
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        (function () {
            const resources = @json($this->getData()['perResource']);

            resources.forEach(resource => {
                const id = 'chart-' + resource.label.toLowerCase().replace(/\s+/g, '-');
                const ctx = document.getElementById(id);
                if (!ctx) return;

                new Chart(ctx.getContext('2d'), {
                    type: 'doughnut',
                    data: {
                        labels: ['Verified', 'Pending'],
                        datasets: [{
                            data: [resource.verified, resource.pending],
                            backgroundColor: ['#10B981', '#F97316'],
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutout: '60%'
                    }
                });
            });
        })();
    </script>
</div>
