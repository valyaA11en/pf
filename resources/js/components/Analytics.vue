<template>
  <div class="space-y-6">
    <!-- Статистика -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      <div class="card-premium soft-panel card-floating">
        <div class="flex items-center justify-between">
          <div>
            <div class="analytics-value">{{ stats.total }}</div>
            <div class="analytics-title">Всего заданий</div>
          </div>
          <div class="opacity-30 text-2xl">📚</div>
        </div>
      </div>
      <div class="card-premium soft-panel card-floating">
        <div class="flex items-center justify-between">
          <div>
            <div class="analytics-value">{{ stats.submitted }}</div>
            <div class="analytics-title">Сдано</div>
          </div>
          <div class="opacity-30 text-2xl">✅</div>
        </div>
      </div>
      <div class="card-premium soft-panel card-floating">
        <div class="flex items-center justify-between">
          <div>
            <div class="analytics-value">{{ stats.reviewed }}</div>
            <div class="analytics-title">Проверено</div>
          </div>
          <div class="opacity-30 text-2xl">🔍</div>
        </div>
      </div>
      <div class="card-premium soft-panel card-floating">
        <div class="flex items-center justify-between">
          <div>
            <div class="analytics-value">{{ stats.avgGrade }}</div>
            <div class="analytics-title">Средняя оценка</div>
          </div>
          <div class="opacity-30 text-2xl">⭐</div>
        </div>
      </div>
    </div>

    <!-- Графики -->
    <div class="grid md:grid-cols-2 gap-6">
      <!-- График сдач по дням -->
      <div class="card-premium soft-panel card-floating">
        <h3 class="analytics-title mb-4" style="font-size: 1rem; margin-bottom: 1rem">Сдачи по дням</h3>
        <v-chart :options="lineOptions" style="height:300px;width:100%" />
      </div>

      <!-- Диаграмма оценок -->
      <div class="card-premium soft-panel card-floating">
        <h3 class="analytics-title mb-4" style="font-size: 1rem; margin-bottom: 1rem">Распределение оценок</h3>
        <v-chart :options="barOptions" style="height:300px;width:100%" />
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import VChart from 'vue-echarts'
import { use } from 'echarts/core'
import { LineChart, BarChart } from 'echarts/charts'
import { GridComponent, TooltipComponent, LegendComponent, TitleComponent } from 'echarts/components'
import { CanvasRenderer } from 'echarts/renderers'

// register required components
use([LineChart, BarChart, GridComponent, TooltipComponent, LegendComponent, TitleComponent, CanvasRenderer])

const props = defineProps({
  stats: {
    type: Object,
    default: () => ({ total: 0, submitted: 0, reviewed: 0, avgGrade: 0 })
  },
  chartData: {
    type: Object,
    default: () => ({ submissions: [], grades: [] })
  }
})

const lineOptions = computed(() => ({
  tooltip: { trigger: 'axis' },
  xAxis: { type: 'category', data: props.chartData.submissions.map(d => d.day || '') , boundaryGap: false, axisLine: { color: 'var(--border)' } },
  yAxis: { type: 'value', axisLine: { color: 'var(--border)' } },
  grid: { left: '3%', right: '4%', bottom: '3%', containLabel: true },
  series: [{ data: props.chartData.submissions.map(d => d.count || 0), type: 'line', smooth: true, areaStyle: { color: 'rgba(34, 197, 94, 0.12)' }, lineStyle: { color: 'var(--accent)' }, symbol: 'circle', symbolSize: 6 }]
}))

const barOptions = computed(() => ({
  tooltip: { trigger: 'axis' },
  xAxis: { type: 'category', data: props.chartData.grades.map(g => g.grade || '') , axisLine: { color: 'var(--border)' } },
  yAxis: { type: 'value', axisLine: { color: 'var(--border)' } },
  grid: { left: '3%', right: '4%', bottom: '3%', containLabel: true },
  series: [{ data: props.chartData.grades.map(g => g.count || 0), type: 'bar', itemStyle: { color: 'var(--accent)' }, barMaxWidth: 24, showBackground: true, backgroundStyle: { color: 'rgba(0,0,0,0.03)' } }]
}))

// register component locally
const components = { 'v-chart': VChart }
</script>

<style scoped>
.v-chart { width: 100%; height: 300px }
</style>
