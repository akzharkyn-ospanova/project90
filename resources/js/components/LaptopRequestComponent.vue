<template>
  <div class="container">
    <h3 class="text-center my-4"><b>Заявки по ноутбукам</b></h3>


      <div class="d-grid gap-2 d-md-flex justify-content-md-end">
  <button class="btn btn-success me-md-2 mb-3" @click="showCreateModal">
  Создать заявку
</button>

    </div>
<!-- === МОДАЛЬНОЕ ОКНО СОЗДАНИЯ ЗАЯВКИ === -->
<div
  class="modal fade"
  tabindex="-1"
  ref="createModal"
>
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Создать заявку</h5>
        <button type="button" class="btn-close" @click="hideCreateModal"></button>
      </div>

      <div class="modal-body">

        <label class="form-label">Ноутбук</label>
        <select class="form-select" v-model="form.laptop_id">
          <option value="">Выберите ноутбук</option>
          <option v-for="l in laptops" :key="l.id" :value="l.id">
            {{ l.id }} — {{ l.system_id }}
          </option>
        </select>

        <label class="form-label mt-3">Поломка</label>
        <select class="form-select" v-model="form.problem_id">
          <option value="">Выберите поломку</option>
          <option v-for="p in problems" :key="p.id" :value="p.id">
            {{ p.title }}
          </option>
        </select>

        <div v-if="errors" class="text-danger small mt-2">
          <div v-for="(msg, field) in errors" :key="field">
            {{ msg[0] }}
          </div>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-secondary" @click="hideCreateModal">Закрыть</button>
        <button class="btn btn-primary" @click="create">Создать</button>
      </div>

    </div>
  </div>
</div>



    <!-- Таблица заявок -->
    <table class="table table-bordered table-hover">
      <thead class="text-center">
        <tr>
          <th>#</th>
          <th>Ноутбук</th>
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
          <td>{{ r.laptop ? r.laptop.system_id : '—' }}</td>
          <td>{{ r.problem ? r.problem.title : '—' }}</td>
          <td>{{ r.solution ? r.solution.title : '—' }}</td>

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
                Взять
              </button>

              <button class="btn btn-success" v-if="r.status === 1" @click="openCloseModal(r)">
                Закрыть
              </button>

              <button class="btn btn-danger" v-if="[0,1].includes(r.status)" @click="openCancelModal(r)">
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

    <!-- Модалка Закрытия -->
    <div v-if="closeOpen" class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <b class="modal-title">Закрытие заявки #{{ closeForm.id }}</b>
            <button type="button" class="btn-close" @click="closeOpen = false"></button>
          </div>

          <div class="modal-body">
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
          </div>

          <div class="modal-footer">
            <button class="btn btn-secondary" @click="closeOpen = false">Отмена</button>
            <button class="btn btn-primary" @click="doClose">Подтвердить</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Модалка Отмены -->
    <div v-if="cancelOpen" class="modal fade show d-block" tabindex="-1" style="background:rgba(0,0,0,.5);">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <b class="modal-title">Отмена заявки #{{ cancelTarget?.id }}</b>
            <button type="button" class="btn-close" @click="cancelOpen = false"></button>
          </div>

          <div class="modal-body">
            Вы уверены что хотите отменить заявку?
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
import { Modal } from 'bootstrap'

export default {
  data() {
    return {
      rows: [],
      laptops: [],
      problems: [],
      solutions: [],

      // форма заявки
      form: { laptop_id: '', problem_id: '' },
      errors: null,

      // bootstrap modal object
      createInstance: null,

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
    // модалка Bootstrap
    this.createInstance = new Modal(this.$refs.createModal)

    this.loadAll()
  },

 computed: {
  filteredSolutions() {
    if (!this.closeForm.problem_id) return [];
    return this.solutions.filter(
      s => String(s.laptop_problem_id) === String(this.closeForm.problem_id)
    );
  }
},

  methods: {
    showCreateModal() {
      this.createInstance.show()
    },

    hideCreateModal() {
      this.createInstance.hide()
    },

    loadAll() {
      axios.get('/api/laptops').then(r => this.laptops = r.data.laptops || [])
      axios.get('/api/laptop-problems').then(r => this.problems = r.data.problems || [])
      axios.get('/api/laptop-solutions').then(r => this.solutions = r.data.solutions || [])
      axios.get('/api/laptop-requests').then(r => this.rows = r.data.requests || [])
    },

    refresh() {
      axios.get('/api/laptop-requests').then(r => this.rows = r.data.requests || [])
    },

    create() {
      this.errors = null
      axios.post('/api/laptop-requests', this.form)
        .then(() => {
          this.form = { laptop_id: '', problem_id: '' }
          this.hideCreateModal()
          this.refresh()
        })
        .catch(err => {
          this.errors = err.response?.data?.errors || null
        })
    },

    take(r) {
      axios.patch(`/api/laptop-requests/${r.id}/take`)
        .then(this.refresh)
        .catch(e => console.log(e))
    },

openCloseModal(r) {
  this.closeErrors = null;
  this.closeForm = {
    id: r.id,
    problem_id: r.problem?.id || '',  
    solution_id: ''
  };
  console.log('Close form:', this.closeForm);
  console.log('All solutions:', this.solutions);
  this.closeOpen = true;
},

    doClose() {
      axios.patch(`/api/laptop-requests/${this.closeForm.id}/close`, {
        solution_id: this.closeForm.solution_id
      })
        .then(() => {
          this.closeOpen = false
          this.refresh()
        })
        .catch(err => this.closeErrors = err.response?.data?.errors || null)
    },

    openCancelModal(r) {
      this.cancelTarget = r
      this.cancelOpen = true
    },

    doCancel() {
      axios.patch(`/api/laptop-requests/${this.cancelTarget.id}/cancel`)
        .then(() => {
          this.cancelOpen = false
          this.cancelTarget = null
          this.refresh()
        })
        .catch(e => console.log(e))
    },

    statusText(s) {
      if (s === 0) return 'Открыто'
      if (s === 1) return 'В работе'
      if (s === 2) return 'Закрыто'
      if (s === 3) return 'Отменено'
      return 'Просрочено'
    },

    statusClass(s) {
      if (s === 0) return 'text-bg-warning'
      if (s === 1) return 'text-bg-primary'
      if (s === 2) return 'text-bg-success'
      if (s === 3) return 'text-bg-danger'
      return 'text-bg-dark'
    },
  }
}
</script>
