<template>
  <div class="container">
    <h3 class="text-center my-4"><b>Система заявок по починке принтеров</b></h3>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
      <button class="btn btn-secondary" @click="showModal('create')">
        Создать заявку <i class="fa-solid fa-plus"></i>
      </button>
    </div>

    <table class="table table-hover mt-3">
      <thead class="text-center">
        <tr>
          <th>#</th>
          <th>Статус</th>
          <th>Принтер</th>
          <th>Поломка</th>
          <th>Решение</th>
          <th>Создано</th>
          <th>Обновлено</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody class="text-center">
        <tr v-for="req in requests" :key="req.id">
          <th scope="row">{{ req.id }}</th>
          <td>
            <span class="badge" :class="statusClass(req.status)">
              {{ statusText(req.status) }}
            </span>
          </td>
          <td>{{ req.printer?.system_id || '—' }}</td>
          <td>{{ req.problem?.title || '—' }}</td>
          <td>{{ req.solution?.title || '—' }}</td>
          <td>{{ req.created_at }}</td>
          <td>{{ req.updated_at }}</td>
          <td>
            <div class="btn-group btn-group-sm">
              <button v-if="req.status === 0" class="btn btn-success btn-sm me-1"
                      @click="takeInWork(req)">Взять в работу</button>
              <button v-if="req.status === 0 || req.status === 1" class="btn btn-danger btn-sm me-1"
                      @click="showCancelModal(req)">Отменить</button>
              <button v-if="req.status === 1" class="btn btn-warning btn-sm"
                      @click="showModal('close', req)">Закрыть</button>
            </div>
          </td>
        </tr>
        <tr v-if="!requests.length">
          <td colspan="8" class="text-muted py-4">Пусто</td>
        </tr>
      </tbody>
    </table>

    <MDBModal v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle>Создать новую заявку</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="mb-3 text-start">
          <label class="form-label">Принтер</label>
          <select class="form-select" v-model="newRequest.printer_id">
            <option value="">Выберите принтер</option>
            <option v-for="p in printers" :key="p.id" :value="p.id">{{ p.system_id }}</option>
          </select>
        </div>

        <div class="mb-3 text-start">
          <label class="form-label">Поломка</label>
          <select class="form-select" v-model="newRequest.problem_id">
            <option value="">Выберите поломку</option>
            <option v-for="p in problems" :key="p.id" :value="p.id">{{ p.title }}</option>
          </select>
        </div>

        <div v-if="errors" class="alert alert-danger">
          <div v-for="(msgs, field) in errors" :key="field">
            <div v-for="(msg, i) in msgs" :key="i">{{ msg }}</div>
          </div>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="createModal = false">Закрыть</MDBBtn>
        <MDBBtn color="success" @click="save('create')">Создать</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <MDBModal v-model="closeModal">
      <MDBModalHeader>
        <MDBModalTitle>Закрыть заявку</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="mb-3 text-start">
          <label class="form-label">Выберите решение</label>
          <select class="form-select" v-model="currentRequest.solution_id">
            <option value="">Выберите решение</option>
            <option v-for="s in filteredSolutions" :key="s.id" :value="s.id">{{ s.title }}</option>
          </select>
        </div>
        <div v-if="errors" class="alert alert-danger">
          <div v-for="(msgs, field) in errors" :key="field">
            <div v-for="(msg, i) in msgs" :key="i">{{ msg }}</div>
          </div>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="closeModal = false">Закрыть</MDBBtn>
        <MDBBtn color="warning" @click="save('close')">Закрыть заявку</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <MDBModal v-model="cancelModal">
      <MDBModalHeader>
        <MDBModalTitle>Отменить заявку</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <p>Вы уверены, что хотите отменить заявку?</p>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="cancelModal = false">Нет</MDBBtn>
        <MDBBtn color="danger" @click="cancelRequest">Да</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

  </div>
</template>

<script>
import axios from 'axios'
import { MDBModal, MDBModalHeader, MDBModalTitle, MDBModalBody, MDBModalFooter, MDBBtn } from 'mdb-vue-ui-kit'

export default {
  components: { MDBModal, MDBModalHeader, MDBModalTitle, MDBModalBody, MDBModalFooter, MDBBtn },
  data() {
    return {
      requests: [],
      printers: [],
      problems: [],
      solutions: [],
      createModal: false,
      closeModal: false,
      cancelModal: false,
      errors: null,
      newRequest: { printer_id: '', problem_id: '' },
      currentRequest: { id: null, solution_id: '' },
      currentCancelRequest: { id: null },
    }
  },
  mounted() {
    this.fetchAll()
    this.fetchPrinters()
    this.fetchProblems()
    this.fetchSolutions()
  },
  computed: {
    filteredSolutions() {
      if (!this.currentRequest.id) return []
      const req = this.requests.find(r => r.id === this.currentRequest.id)
      if (!req) return []
      return this.solutions.filter(s => s.problem_id === req.problem_id)
    }
  },
  methods: {
    statusText(status) {
      return {0:'Открыта',1:'В работе',2:'Закрыта',3:'Отменена',4:'Просрочена'}[status] || '—'
    },
    statusClass(status) {
      return {0:'bg-primary',1:'bg-warning',2:'bg-success',3:'bg-danger',4:'bg-dark'}[status] || 'bg-secondary'
    },

    fetchAll() {
      axios.get('/api/printer-requests').then(r => this.requests = r.data.requests || [])
    },
    fetchPrinters() {
      axios.get('/api/printers').then(r => this.printers = r.data.printers || [])
    },
    fetchProblems() {
      axios.get('/api/printers/problems').then(r => this.problems = r.data.problems || [])
    },
    fetchSolutions() {
      axios.get('/api/printers/solutions').then(r => this.solutions = r.data.solutions || [])
    },

    showModal(modal, req = null) {
      if(modal === 'create') {
        this.createModal = true
        this.errors = null
        this.newRequest = { printer_id: '', problem_id: '' }
      } else if(modal === 'close') {
        this.closeModal = true
        this.errors = null
        if(req) this.currentRequest = { id: req.id, solution_id: '' }
      }
    },

    showCancelModal(req) {
      this.currentCancelRequest = { id: req.id }
      this.cancelModal = true
    },

    cancelRequest() {
      axios.patch(`/api/printer-requests/${this.currentCancelRequest.id}/cancel`)
        .then(r => {
          this.requests = r.data.requests
          this.cancelModal = false
          this.currentCancelRequest = { id: null }
        })
        .catch(err => {
          this.errors = err.response?.data?.errors || null
        })
    },

    save(modal) {
      if(modal === 'create') {
        axios.post('/api/printer-requests', this.newRequest)
          .then(r => {
            this.requests = r.data.requests
            this.createModal = false
            this.errors = null
            this.newRequest = { printer_id:'', problem_id:'' }
          })
          .catch(err => { this.errors = err.response?.data?.errors || null })
      } else if(modal === 'close') {
        if (!this.currentRequest.solution_id) {
          this.errors = { solution_id: ['Выберите решение'] }
          return
        }
        axios.patch(`/api/printer-requests/${this.currentRequest.id}/close`, { solution_id: this.currentRequest.solution_id })
          .then(r => {
            this.requests = r.data.requests
            this.closeModal = false
            this.errors = null
            this.currentRequest = { id: null, solution_id: '' }
          })
          .catch(err => { this.errors = err.response?.data?.errors || null })
      }
    },

    takeInWork(req) {
      axios.patch(`/api/printer-requests/${req.id}/take`).then(r => { this.requests = r.data.requests })
    },
  }
}
</script>

<style scoped>
.badge { font-size: .85rem; }
</style>
