<template>
  <div class="container">
        <h3 class="text-center my-4"><b>Система заявок по починке ноутбуков</b></h3>

    <!-- Кнопка создать -->
    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
      <button class="btn btn-success" @click="showModal('create')">
        <i class="fa-solid fa-plus"></i> Создать
      </button>
    </div>

    <!-- Таблица устройств -->
    <table class="table table-bordered table-hover">
      <thead>
        <tr style="text-align: center;">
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
        <tr v-for="laptop in laptops" :key="laptop.id">
          <th scope="row">{{ laptop.id }}</th>
          <td>
            <span class="badge" :class="laptop.status ? 'bg-success' : 'bg-secondary'">
              {{ laptop.status ? 'Активен' : 'Неактивен' }}
            </span>
          </td>
          <td>{{ laptop.system_id }}</td>
          <td>{{ laptop.address }}</td>
          <td>{{ laptop.serial_number }}</td>
          <td>{{ laptop.created_at }}</td>
          <td>{{ laptop.updated_at }}</td>
          <td>
            <div class="btn-group btn-group-sm">
              <button class="btn btn-primary" @click="showModal('edit', laptop)">
                <i class="fa-solid fa-pen-to-square"></i>
              </button>
              <button
                class="btn"
                :class="laptop.status ? 'btn-warning' : 'btn-success'"
                :title="laptop.status ? 'Деактивировать' : 'Активировать'"
                @click="toggle(laptop)"
              >
                <i class="fa-solid" :class="laptop.status ? 'fa-ban' : 'fa-check'"></i>
              </button>
            </div>
          </td>
        </tr>
        <tr v-if="!laptops.length">
          <td colspan="8" class="text-center text-muted py-4">Пусто</td>
        </tr>
      </tbody>
    </table>

    <!-- CREATE MODAL -->
    <MDBModal v-model="createModal" tabindex="-1" id="createModal" labelledby="createModalLabel">
      <MDBModalHeader>
        <MDBModalTitle id="createModalLabel">Создание ноутбука</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <form @submit.prevent="save('create')">
          <div class="mb-3">
            <label class="form-label">System ID (пример: RCL12345)</label>
            <input v-model="newLaptop.system_id" type="text" class="form-control" placeholder="RCL*****" />
            <div v-if="errors.system_id" class="text-danger small">{{ errors.system_id[0] }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Адрес</label>
            <input v-model="newLaptop.address" type="text" class="form-control" />
            <div v-if="errors.address" class="text-danger small">{{ errors.address[0] }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Серийный номер (ровно 10 символов)</label>
            <input v-model="newLaptop.serial_number" type="text" class="form-control" />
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
        <MDBModalTitle id="editModalLabel">Редактирование ноутбука #{{ currentLaptop?.id }}</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <form @submit.prevent="save('edit')">
          <div class="mb-3">
            <label class="form-label">System ID</label>
            <input v-model="currentLaptop.system_id" type="text" class="form-control" />
            <div v-if="errors.system_id" class="text-danger small">{{ errors.system_id[0] }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Адрес</label>
            <input v-model="currentLaptop.address" type="text" class="form-control" />
            <div v-if="errors.address" class="text-danger small">{{ errors.address[0] }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label">Серийный номер</label>
            <input v-model="currentLaptop.serial_number" type="text" class="form-control" />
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
      laptops: [],
      createModal: false,
      editModal: false,
      newLaptop: { system_id: '', address: '', serial_number: '' },
      currentLaptop: { id: null, system_id: '', address: '', serial_number: '' },
      errors: {}
    }
  },

  mounted() {
    this.fetchAll()
  },

  methods: {
    fetchAll() {
      axios.get('/api/laptops')
        .then(res => { this.laptops = res.data.laptops ?? [] })
        .catch(err => console.error(err))
    },

    showModal(mode, laptop = null) {
      this.errors = {}
      if (mode === 'create') {
        this.newLaptop = { system_id: '', address: '', serial_number: '' }
        this.createModal = true
      } else if (mode === 'edit' && laptop?.id) {
        this.currentLaptop = { ...laptop }
        this.editModal = true
      }
    },

    save(mode) {
      this.errors = {}
      if (mode === 'create') {
        axios.post('/api/laptops', this.newLaptop)
          .then(res => {
            this.laptops = res.data.laptops ?? []
            this.createModal = false
          })
          .catch(this.handle422)
      } else if (mode === 'edit' && this.currentLaptop.id) {
        axios.patch('/api/laptops/' + this.currentLaptop.id, this.currentLaptop)
          .then(res => {
            this.laptops = res.data.laptops ?? []
            this.editModal = false
          })
          .catch(this.handle422)
      }
    },

    toggle(laptop) {
      if (!laptop?.id) return
      axios.patch('/api/laptops/' + laptop.id + '/toggle')
        .then(res => { this.laptops = res.data.laptops ?? [] })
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
