<template>
  <div class="container">
    <h3 class="text-center my-4"><b>Система заявок принтеров</b></h3>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
      <button class="btn btn-secondary" @click="showModal('create')">
        Добавить заявку
      </button>
    </div>

    <table class="table table-hover mt-3">
      <thead class="text-center">
        <tr>
          <th>#</th>
          <th>Системный номер принтера</th>
          <th>Поломка</th>
          <th>Решение</th>
          <th>Статус</th>
          <th>Дата просрочки</th>
          <th>Дата добавления</th>
          <th>Дата редактирования</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody class="text-center">
        <tr v-for="req in requests" :key="req.id">
          <th scope="row">{{ req.id }}</th>
          <td>{{ req.printer?.system_id || '—' }}</td>
          <td>{{ req.problem?.title || '—' }}</td>
          <td>{{ req.solution?.title || '—' }}</td>
          <td
            :class="{
              'text-warning': req.status === 0,
              'text-success': req.status === 1,
              'text-success': req.status === 2,
              'text-danger': req.status === 3,
              'text-secondary': req.status === 4
            }"
          >
            {{ statusText(req.status) }}
          </td>
          <td>{{ req.expires_at }}</td>
          <td>{{ req.created_at }}</td>
          <td>{{ req.updated_at }}</td>
          <td>
            <div class="btn-group btn-group-sm">
              <button v-if="req.status === 0" class="btn btn-warning btn-sm" @click="showModal('edit', req)">
                Редактировать
              </button>
              <button v-if="req.status === 0" class="btn btn-info btn-sm" @click="takeInWork(req)">
                Взять в работу
              </button>
              <button v-if="req.status === 0 || req.status === 1" class="btn btn-danger btn-sm" @click="showCancelModal(req)">
                Отменить
              </button>
              <button v-if="req.status === 1" class="btn btn-success btn-sm" @click="showModal('close', req)">
                Закрыть заявку
              </button>

              <div v-else-if="req.status === 2 || req.status === 3 || req.status === 4" :style="{ color: 'grey', fontWeight: 'bold' }">
                Недоступно
              </div>
            </div>
          </td>
        </tr>
        <tr v-if="!requests.length">
          <td colspan="9" class="text-muted py-4">Пусто</td>
        </tr>
      </tbody>
    </table>

    <MDBModal v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle>Создать новую заявку:</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="mb-3 text-start">
          <label class="form-label">Принтер</label>
          <select class="form-select" v-model="newRequest.printer_id">
          
            <option v-for="p in printers" :key="p.id" :value="p.id">
              {{ p.system_id }}
            </option>
          </select>
          <div class="form-text">Выберите принтер.</div>
        </div>
        <div class="mb-3 text-start">
          <label class="form-label">Поломка</label>
          <select class="form-select" v-model="newRequest.problem_id">
            
            <option v-for="p in problems" :key="p.id" :value="p.id">
              {{ p.title }}
            </option>
          </select>
          <div class="form-text">Выберите поломку.</div>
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

    <MDBModal v-model="editModal">
      <MDBModalHeader>
        <MDBModalTitle>Редактирование данных</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="mb-3 text-start">
          <label class="form-label">Принтер</label>
          <select class="form-select" v-model="currentRequest.printer_id">
            <option value="">Выберите принтер</option>
            <option v-for="p in printers" :key="p.id" :value="p.id">
              {{ p.system_id }}
            </option>
          </select>
          <div class="form-text">Выберите принтер из списка.</div>
        </div>
        <div class="mb-3 text-start">
          <label class="form-label">Поломка</label>
          <select class="form-select" v-model="currentRequest.problem_id">
            <option value="">Выберите тип поломки.</option>
            <option v-for="p in problems" :key="p.id" :value="p.id">
              {{ p.title }}
            </option>
          </select>
          <div class="form-text">Выберите тип поломки.</div>
        </div>
        <div v-if="errors" class="alert alert-danger">
          <div v-for="(msgs, field) in errors" :key="field">
            <div v-for="(msg, i) in msgs" :key="i">{{ msg }}</div>
          </div>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="editModal = false">Закрыть</MDBBtn>
        <MDBBtn color="warning" @click="save('edit')">Сохранить изменения</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <MDBModal v-model="closeModal">
      <MDBModalHeader>
        <MDBModalTitle>Закрытие заявки</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="mb-3">
          <label class="form-label">Решение</label>
          <select class="form-select" v-model="currentRequest.solution_id">
            <option v-for="s in filteredSolutions" :value="s.id" :key="s.id">
              {{ s.title }}
            </option>
          </select>
          <div class="form-text">Выберите решение.</div>
        </div>
        <div v-if="errors" class="alert alert-danger">
          <div v-for="(msgs, field) in errors" :key="field">
            <div v-for="(msg, i) in msgs" :key="i">{{ msg }}</div>
          </div>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="closeModal = false">Закрыть</MDBBtn>
        <MDBBtn color="success" @click="save('close')">Закрыть заявку</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <MDBModal v-model="cancelModal">
      <MDBModalHeader>
        <MDBModalTitle>Подтверждение отмены</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <p class="text-danger">Вы уверены, что хотите отменить заявку?</p>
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
import { nextTick } from 'vue';
import {
  MDBModal,
  MDBModalHeader,
  MDBModalTitle,
  MDBModalBody,
  MDBModalFooter,
  MDBBtn
} from 'mdb-vue-ui-kit'

export default {
  components: {
    MDBModal,
    MDBModalHeader,
    MDBModalTitle,
    MDBModalBody,
    MDBModalFooter,
    MDBBtn
  },

  data() {
    return {
      requests: [],
      printers: [],
      problems: [],
      solutions: [],

      createModal: false,
      editModal: false,
      closeModal: false,
      cancelModal: false,

      errors: null,

      newRequest: { printer_id: '', problem_id: '' },
      currentRequest: { id: null, printer_id: '', problem_id: '', solution_id: '' },
      currentCancelRequest: { id: null }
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
      return { 0: 'Открыта', 1: 'В работе', 2: 'Закрыта', 3: 'Отменена', 4: 'Просрочена' }[status] || '—'
    },

    async fetchAll() {
      const r = await axios.get('/api/printer-requests')
      this.requests = r.data.requests || []
    },
    async fetchPrinters() {
      const r = await axios.get('/api/printers')
      this.printers = r.data.printers || []
    },
    async fetchProblems() {
      const r = await axios.get('/api/printers/problems')
      this.problems = r.data.problems || []
    },
    async fetchSolutions() {
      const r = await axios.get('/api/printers/solutions')
      this.solutions = r.data.solutions || []
    },

    showModal(modal, req = null) {
      this.errors = null

      if (modal === 'create') {
        this.createModal = true
        this.newRequest = { printer_id: '', problem_id: '' }
      }

      else if (modal === 'edit') {
        this.editModal = true
        if (req) {
          this.currentRequest = {
            id: req.id,
            printer_id: req.printer_id || req.printer?.id || '',
            problem_id: req.problem_id || req.problem?.id || ''
          }
        }
      }

      else if (modal === 'close') {
        this.closeModal = true
        if (req) this.currentRequest = { id: req.id, solution_id: '' }
      }
    },

    showCancelModal(req) {
      this.currentCancelRequest = { id: req.id }
      this.cancelModal = true
    },

    async cancelRequest() {
      try {
        const r = await axios.patch(`/api/printer-requests/${this.currentCancelRequest.id}/cancel`)
        this.requests = r.data.requests
        this.cancelModal = false
        this.currentCancelRequest = { id: null }
      } catch (err) {
        this.errors = err.response?.data?.errors || null
      }
    },

    async save(type) {
      this.errors = null

      try {
        let url = ''
        let data = {}
        let closeModal = null

        switch (type) {
          case 'create':
            url = '/api/printer-requests'
            data = this.newRequest
            closeModal = () => {
              this.createModal = false
              this.newRequest = { printer_id: '', problem_id: '' }
            }
            break

          case 'edit':
            url = `/api/printer-requests/${this.currentRequest.id}`
            data = {
              printer_id: this.currentRequest.printer_id,
              problem_id: this.currentRequest.problem_id
            }
            closeModal = () => {
              this.editModal = false
              this.currentRequest = { id: null, printer_id: '', problem_id: '' }
            }
            break

          case 'close':
            if (!this.currentRequest.solution_id) {
              this.errors = { solution_id: ['Выберите решение'] }
              return
            }
            url = `/api/printer-requests/${this.currentRequest.id}/close`
            data = { solution_id: this.currentRequest.solution_id }
            closeModal = () => {
              this.closeModal = false
              this.currentRequest = { id: null, solution_id: '' }
            }
            break
    }

    await axios.patch(url, data).catch(async (e) => {
      if (type === 'create') await axios.post(url, data)
    })

    closeModal()
    await nextTick()
    await this.fetchAll()

  } catch (err) {
    this.errors = err.response?.data?.errors || null
    console.error('Ошибка при сохранении:', err)
  }
    },

    async takeInWork(req) {
      const r = await axios.patch(`/api/printer-requests/${req.id}/take`)
      this.requests = r.data.requests
    }
  }
}
</script>




