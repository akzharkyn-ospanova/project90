<template>
  <div>
    <!-- Кнопка создать -->
    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
      <button class="btn btn-success" @click="showModal('create')">
        <i class="fa-solid fa-plus"></i> Создать
      </button>
    </div>

    <!-- Таблица устройств -->
    <table class="table table-hover">
      <thead>
        <tr>
          <th>#</th>
          <th>Статус</th>
          <th>System ID</th>
          <th>Адрес</th>
          <th>Серийный номер</th>
          <th>Создано</th>
          <th>Обновлено</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="pc in computers" :key="pc.id">
          <th scope="row">{{ pc.id }}</th>
          <td>
            <span class="badge" :class="pc.status ? 'bg-success' : 'bg-secondary'">
              {{ pc.status ? 'Активен' : 'Неактивен' }}
            </span>
          </td>
          <td>{{ pc.system_id }}</td>
          <td>{{ pc.address }}</td>
          <td>{{ pc.serial_number }}</td>
          <td>{{ pc.created_at }}</td>
          <td>{{ pc.updated_at }}</td>
          <td>
            <div class="btn-group btn-group-sm">
              <button class="btn btn-primary" @click="showModal('edit', pc)">
                <i class="fa-solid fa-pen-to-square"></i>
              </button>
              <button
                class="btn"
                :class="pc.status ? 'btn-warning' : 'btn-success'"
                :title="pc.status ? 'Деактивировать' : 'Активировать'"
                @click="toggle(pc)"
              >
                <i class="fa-solid" :class="pc.status ? 'fa-ban' : 'fa-check'"></i>
              </button>
            </div>
          </td>
        </tr>
        <tr v-if="!computers.length">
          <td colspan="8" class="text-center text-muted py-4">Пусто</td>
        </tr>
      </tbody>
    </table>

    <!-- CREATE MODAL -->
    <MDBModal v-model="createModal" tabindex="-1" id="createModal" labelledby="createModalLabel">
      <MDBModalHeader>
        <MDBModalTitle id="createModalLabel">Создание компьютера</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <form @submit.prevent="save('create')">
          <div class="mb-3">
            <label class="form-label">System ID (ровно 8 символов)</label>
            <input v-model="newPc.system_id" type="text" class="form-control" />
            <div v-if="errors.system_id" class="text-danger small">{{ errors.system_id[0] }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Адрес</label>
            <input v-model="newPc.address" type="text" class="form-control" />
            <div v-if="errors.address" class="text-danger small">{{ errors.address[0] }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Серийный номер (ровно 10 символов)</label>
            <input v-model="newPc.serial_number" type="text" class="form-control" />
            <div v-if="errors.serial_number" class="text-danger small">{{ errors.serial_number[0] }}</div>
          </div>
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="createModal = false">Закрыть</MDBBtn>
        <MDBBtn color="primary" @click="save('create')">Сохранить</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <!-- EDIT MODAL -->
    <MDBModal v-model="editModal" tabindex="-1" id="editModal" labelledby="editModalLabel">
      <MDBModalHeader>
        <MDBModalTitle id="editModalLabel">Редактирование компьютера #{{ currentPc?.id }}</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <form @submit.prevent="save('edit')">
          <div class="mb-3">
            <label class="form-label">System ID (ровно 8 символов)</label>
            <input v-model="currentPc.system_id" type="text" class="form-control" />
            <div v-if="errors.system_id" class="text-danger small">{{ errors.system_id[0] }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Адрес</label>
            <input v-model="currentPc.address" type="text" class="form-control" />
            <div v-if="errors.address" class="text-danger small">{{ errors.address[0] }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Серийный номер (ровно 10 символов)</label>
            <input v-model="currentPc.serial_number" type="text" class="form-control" />
            <div v-if="errors.serial_number" class="text-danger small">{{ errors.serial_number[0] }}</div>
          </div>
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="editModal = false">Закрыть</MDBBtn>
        <MDBBtn color="primary" @click="save('edit')">Сохранить</MDBBtn>
      </MDBModalFooter>
    </MDBModal>
  </div>
</template>

<script>
import axios from 'axios'
import {
  MDBModal,
  MDBModalHeader,
  MDBModalTitle,
  MDBModalBody,
  MDBModalFooter,
  MDBBtn
} from 'mdb-vue-ui-kit'

export default {
  components: { MDBModal, MDBModalHeader, MDBModalTitle, MDBModalBody, MDBModalFooter, MDBBtn },

  data() {
    return {
      computers: [],
      createModal: false,
      editModal: false,
      newPc: { system_id: '', address: '', serial_number: '' },
      currentPc: { id: null, system_id: '', address: '', serial_number: '' },
      errors: {}
    }
  },

  mounted() {
    this.fetchAll()
  },

  methods: {
    fetchAll() {
      axios.get('/api/computers')
        .then(res => { this.computers = res.data.computers ?? [] })
        .catch(err => console.error(err))
    },

    showModal(mode, pc = null) {
      this.errors = {}
      if (mode === 'create') {
        this.newPc = { system_id: '', address: '', serial_number: '' }
        this.createModal = true
      } else {
        if (!pc || !pc.id) return
        this.currentPc = { ...pc }
        this.editModal = true
      }
    },

    save(mode) {
      this.errors = {}
      if (mode === 'create') {
        axios.post('/api/computers', this.newPc)
          .then(res => {
            this.computers = res.data.computers ?? []
            this.createModal = false
            this.newPc = { system_id: '', address: '', serial_number: '' }
          })
          .catch(this.handle422)
      } else {
        if (!this.currentPc.id) return
        axios.patch('/api/computers/' + this.currentPc.id, this.currentPc)
          .then(res => {
            this.computers = res.data.computers ?? []
            this.editModal = false
          })
          .catch(this.handle422)
      }
    },

    toggle(pc) {
      if (!pc?.id) return
      axios.patch('/api/computers/' + pc.id + '/toggle')
        .then(res => { this.computers = res.data.computers ?? [] })
        .catch(err => console.error(err))
    },

    handle422(err) {
      if (err?.response?.status === 422) {
        this.errors = err.response.data.errors || {}
      } else {
        console.error(err)
      }
    }
  }
}
</script>

<style scoped>
.badge { font-size: .85rem; }
</style>