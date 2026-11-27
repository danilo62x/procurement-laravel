@props([
    'data' => '[]',
    'height' => 320,
])
{{-- Gasto por categoria dos pedidos emitidos — porte de components/pr/SpendChart.tsx.
     $data é uma expressão Alpine (CategorySpend[]). --}}
<div x-data="{
        chart: null,
        get points() { return {{ $data }} },
        options() {
            const points = this.points;
            return {
                series: [{ name: $t('dashboard.spend'), data: points.map((d) => d.value) }],
                colors: points.map((d) => d.color),
                chart: { type: 'bar', height: {{ $height }}, fontFamily: 'Outfit, sans-serif', toolbar: { show: false }, background: 'transparent' },
                theme: { mode: $store.ui.darkMode ? 'dark' : 'light' },
                plotOptions: { bar: { horizontal: true, borderRadius: 6, distributed: true, barHeight: '62%' } },
                dataLabels: { enabled: false },
                xaxis: { categories: points.map((d) => d.label), labels: { formatter: (v) => $currency(Number(v)) } },
                legend: { show: false },
                tooltip: { y: { formatter: (v) => $currency(v) } },
                grid: { xaxis: { lines: { show: true } }, yaxis: { lines: { show: false } }, borderColor: $store.ui.darkMode ? '#1d2939' : '#e4e7ec' },
            };
        },
        render() {
            const el = this.$refs.chart;
            if (!el) return;
            if (this.chart) { this.chart.destroy(); this.chart = null; }
            if (!this.points.length) return;
            this.chart = new ApexCharts(el, this.options());
            this.chart.render();
        },
        init() {
            this.$nextTick(() => this.render());
            Alpine.effect(() => {
                JSON.stringify(this.points);
                $store.ui.darkMode;
                $store.ui.lang;
                this.$nextTick(() => this.render());
            });
        },
    }">
    <template x-if="points.length === 0">
        <x-ui.empty-state icon="chart" title="$t('dashboard.noSpend')" description="$t('dashboard.noSpendDesc')" />
    </template>
    <div x-show="points.length > 0" x-ref="chart" class="min-h-[{{ $height }}px] w-full"></div>
</div>
