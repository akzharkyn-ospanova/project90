<template>
  <div class="container">
    <h3 class="text-center my-4"><b>Заявки по компьютерам</b></h3>

    <!-- Создать заявку -->
    <div class="row g-2 align-items-end mb-3">
      <div class="col-sm-4">
        <label class="form-label">Компьютер</label>
        <select class="form-select" v-model="form.computer_id">
          <option value="">Выберите компьютер</option>
          <option v-for="c in computers" :key="c.id" :value="c.id">
            {{ c.id }} — {{ c.system_id }}
          </option>
        </select>
      </div>

      <div class="col-sm-4">
        <label class="form-label">Поломка</label>
        <select class="form-select" v-model="form.problem_id">
          <option value="">Выберите поломку</option>
          <option v-for="p in problems" :key="p.id" :value="p.id">
            {{ p.title }}
          </option>
        </select>
      </div>

      <div class="col-sm-4">
        <button class="btn btn-success w-100" :disabled="!form.computer_id || !form.problem_id" @click="create">
          Создать заявку
        </button>
      </div>

      <!-- серверные ошибки -->
      <div v-if="errors" class="text-danger small mt-1">
        <div v-for="(msgs, k) in errors" :key="k">{{ msgs[0] }}</div>
      </div>

      <!-- подсказка -->
      <div v-else-if="!form.computer_id || !form.problem_id" class="text-muted small mt-1">
        Заполните оба поля, затем нажмите «Создать заявку».
      </div>
    </div>

    <!-- Таблица заявок -->
    <table class="table table-hover">
      <thead class="text-center">
        <tr>
          <th>#</th>
          <th>Компьютер</th>
          <th>Поломка</th>
          <th>Решение</th>
          <th>Статус</th>
          <th>Дедлайн</th>
          <th>Создано</th>
          <th>Действия</th>
        </tr>
      </thead>

      <tbody class="text-center">
        <tr v-for="r in rows" :key="r.id">
          <td>{{ r.id }}</td>
          <td>{{ r.computer ? r.computer.system_id : '—' }}</td>
          <td>{{ r.problem ? r.problem.title : '—' }}</td>
          <td>{{ r.solution ? r.solution.title : '—' }}</td>

          <!-- ЕДИНСТВЕННЫЙ столбец "Статус" -->
          <td>
            <span class="badge" :class="statusClass(r.status)">
              {{ statusText(r.status) }}
            </span>
          </td>

          <td>{{ r.expires_at || '—' }}</td>
          <td>{{ r.created_at }}</td>

          <td>
            <div class="btn-group btn-group-sm">
              <button class="btn btn-info" v-if="r.status === 0" @click="take(r)">
                Взять в работу
              </button>

              <button class="btn btn-success" v-if="r.status === 1" @click="openCloseModal(r)">
                Закрыть
              </button>

              <button class="btn btn-danger" v-if="[0, 1].includes(r.status)" @click="openCancelModal(r)">
                Отменить
              </button>
            </div>
          </td>
        </tr>

        <tr v-if="!rows.length">
          <td colspan="8" class="text-muted">Пока нет заявок</td>
        </tr>
      </tbody>
    </table>

    <!-- Модалка Закрытия (обязательный выбор решения) -->
    <div v-if="closeOpen" class="modal fade show d-block" tabindex="-1" role="dialog"
      style="background:rgba(0,0,0,.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <b class="modal-title">Закрытие заявки #{{ closeForm.id }}</b>
            <button type="button" class="btn-close" @click="closeOpen = false"></button>
          </div>

          <div class="modal-body">
            <div class="mb-2 text-start">
              <label class="form-label">Решение (обязательно)</label>
              <select class="form-select" v-model="closeForm.solution_id">
                <option value="">Выберите решение</option>
                <option v-for="s in filteredSolutions" :key="s.id" :value="s.id">
                  {{ s.title }}
                </option>
              </select>

              <div v-if="closeErrors?.solution_id" class="text-danger small mt-1">
                {{ closeErrors.solution_id[0] }}
              </div>
              <div v-else-if="closeForm.solution_id === ''" class="text-muted small mt-1">
                Выберите решение, затем нажмите «Подтвердить».
              </div>
            </div>
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="closeOpen = false">Отмена</button>
            <button class="btn btn-primary" @click="doClose">Подтвердить</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Модалка Подтверждения Отмены -->
    <div v-if="cancelOpen" class="modal fade show d-block" tabindex="-1" role="dialog"
      style="background:rgba(0,0,0,.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <b class="modal-title">Отмена заявки #{{ cancelTarget?.id }}</b>
            <button type="button" class="btn-close" @click="cancelOpen = false"></button>
          </div>

          <div class="modal-body">
            Вы уверены, что хотите отменить заявку?
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="cancelOpen = false">Нет</button>
            <button class="btn btn-danger" @click="doCancel">Да</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  data() {
    return {
      rows: [],
      computers: [],
      problems: [],
      solutions: [],

      errors: null,
      form: { computer_id: '', problem_id: '' },

      // close modal
      closeOpen: false,
      closeForm: { id: null, problem_id: '', solution_id: '' },
      closeErrors: null,

      // cancel modal
      cancelOpen: false,
      cancelTarget: null,
    }
  },

  mounted() {
    this.loadAll()
  },

  computed: {
    // решения, относящиеся к текущей поломке заявки
    filteredSolutions() {
      if (!this.closeForm.problem_id) return this.solutions
      return this.solutions.filter(
        s => String(s.problem_id) === String(this.closeForm.problem_id)
      )
    }
  },

  methods: {
    loadAll() {
      axios.get('/api/computers').then(r => { this.computers = r.data.computers || [] })
      axios.get('/api/computer-problems').then(r => { this.problems = r.data.problems || [] })
      axios.get('/api/computer-solutions').then(r => { this.solutions = r.data.solutions || [] })
      axios.get('/api/computer-requests').then(r => { this.rows = r.data.requests || [] })
    },

    refresh() {
      axios.get('/api/computer-requests').then(r => { this.rows = r.data.requests || [] })
    },

    create() {
      this.errors = null
      axios.post('/api/computer-requests', this.form)
        .then(() => {
          this.form = { computer_id: '', problem_id: '' }
          this.refresh()
        })
        .catch(err => { this.errors = err.response?.data?.errors || null })
    },

    take(r) {
      axios.patch(`/api/computer-requests/${r.id}/take`)
        .then(this.refresh)
        .catch(e => console.log(e))
    },

    openCloseModal(r) {
      this.closeErrors = null
      this.closeForm = { id: r.id, problem_id: r.problem_id || '', solution_id: '' }
      this.closeOpen = true
    },

    doClose() {
      this.closeErrors = null
      axios.patch(`/api/computer-requests/${this.closeForm.id}/close`, {
        solution_id: this.closeForm.solution_id
      })
        .then(() => {
          this.closeOpen = false
          this.refresh()
        })
        .catch(err => { this.closeErrors = err.response?.data?.errors || null })
    },

    openCancelModal(r) {
      this.cancelTarget = r
      this.cancelOpen = true
    },

    doCancel() {
      if (!this.cancelTarget) return
      axios.patch(`/api/computer-requests/${this.cancelTarget.id}/cancel`)
        .then(() => {
          this.cancelOpen = false
          this.cancelTarget = null
          this.refresh()
        })
        .catch(e => console.log(e))
    },

    // подпись статуса
    statusText(s) {
      if (s === 0) return 'Открыто'
      if (s === 1) return 'В работе'
      if (s === 2) return 'Закрыто'
      if (s === 3) return 'Отменено'
      return 'Просрочена' // 4
    },

    // цвет бейджа
    statusClass(s) {
      if (s === 0) return 'text-bg-warning' // ярко-жёлтый
      if (s === 1) return 'text-bg-primary'
      if (s === 2) return 'text-bg-success'
      if (s === 3) return 'text-bg-danger'
      return 'text-bg-dark' // 4 - Просрочена
    },
  }
}
</script>