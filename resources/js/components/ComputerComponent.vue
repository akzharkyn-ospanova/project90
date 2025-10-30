<template>
  <div class="container">
    <!-- Заголовок -->
    <h3 class="text-center my-4"><b>Система заявок по починке компьютеров</b></h3>

    <!-- Кнопка Создать -->
    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
      <button class="btn btn-success" @click="showModal('create')">
        <i class="fa-solid fa-plus"></i> Создать
      </button>
    </div>

    <!-- Таблица -->
    <table class="table table-hover">
      <thead class="text-center">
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
      <tbody class="text-center">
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
              <button class="btn" :class="pc.status ? 'btn-warning' : 'btn-success'"
                :title="pc.status ? 'Деактивировать' : 'Активировать'" @click="toggle(pc)">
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

    <!-- CREATE -->
    <MDBModal v-model="createModal" tabindex="-1" id="createModal" labelledby="createModalLabel">
      <MDBModalHeader>
        <MDBModalTitle id="createModalLabel">Создание компьютера</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <form @submit.prevent="save('create')">
          <!-- System ID -->
          <div class="mb-3 text-start">
            <label class="form-label">System ID (ровно 8 символов, буквы и цифры)</label>
            <input v-model="newPc.system_id" type="text" class="form-control" maxlength="8"
              placeholder="Например: RCLXXXXX" />
            <!-- локальная подсказка -->
            <div v-if="newPc.system_id && !isValidSystemId(newPc.system_id)" class="text-danger small mt-1">
              Должен содержать <b>ровно 8</b> символов и минимум одну букву. Разрешены только латинские буквы и цифры.
            </div>
            <!-- ошибки с бэка -->
            <div v-if="errors.system_id" class="alert alert-danger py-1 px-2 mt-2">
              <span v-for="(msg, i) in errors.system_id" :key="'sys-' + i">{{ msg }}</span>
            </div>
          </div>

          <!-- Адрес -->
          <div class="mb-3 text-start">
            <label class="form-label">Адрес</label>
            <input v-model="newPc.address" type="text" class="form-control" placeholder="Город, улица, № дома" />
            <div v-if="errors.address" class="alert alert-danger py-1 px-2 mt-2">
              <span v-for="(msg, i) in errors.address" :key="'addr-' + i">{{ msg }}</span>
            </div>
          </div>
          <div v-if="newPc.address && !isValidAddress(newPc.address)" class="text-danger small mt-1">
            Адрес должен содержать от <b>5</b> до <b>50</b> символов и состоять из букв, цифр,
            запятых, пробелов, дефисов и точки.
          </div>

          <!-- Серийный номер -->
          <div class="mb-3 text-start">
            <label class="form-label">Серийный номер (ровно 10 символов, буквы и цифры)</label>
            <input v-model="newPc.serial_number" type="text" class="form-control" maxlength="10"
              placeholder="Например: SXXXXXXXXX" />
            <!-- локальная подсказка -->
            <div v-if="newPc.serial_number && !isValidSerial(newPc.serial_number)" class="text-danger small mt-1">
              Должен содержать <b>ровно 10</b> символов и минимум одну букву. Разрешены только латинские буквы и цифры.
            </div>
            <!-- ошибки с бэка -->
            <div v-if="errors.serial_number" class="alert alert-danger py-1 px-2 mt-2">
              <span v-for="(msg, i) in errors.serial_number" :key="'sn-' + i">{{ msg }}</span>
            </div>
          </div>
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="createModal = false">Закрыть</MDBBtn>
        <MDBBtn color="primary" @click="save('create')">Сохранить</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <!-- EDIT -->
    <MDBModal v-model="editModal" tabindex="-1" id="editModal" labelledby="editModalLabel">
      <MDBModalHeader>
        <MDBModalTitle id="editModalLabel">Редактирование компьютера #{{ currentPc?.id }}</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <form @submit.prevent="save('edit')">
          <!-- System ID -->
          <div class="mb-3 text-start">
            <label class="form-label">System ID (ровно 8 символов, буквы и цифры)</label>
            <input v-model="currentPc.system_id" type="text" class="form-control" maxlength="8"
              placeholder="Измените System ID..." />
            <div v-if="currentPc?.system_id && !isValidSystemId(currentPc.system_id)" class="text-danger small mt-1">
              Должен содержать <b>ровно 8</b> символов и минимум одну букву. Разрешены только латинские буквы и цифры.
            </div>
            <div v-if="errors.system_id" class="alert alert-danger py-1 px-2 mt-2">
              <span v-for="(msg, i) in errors.system_id" :key="'esys-' + i">{{ msg }}</span>
            </div>
          </div>

          <!-- Адрес -->
          <div class="mb-3 text-start">
            <label class="form-label">Адрес</label>
            <input v-model="currentPc.address" type="text" class="form-control" placeholder="Измените адрес..." />
            <div v-if="errors.address" class="alert alert-danger py-1 px-2 mt-2">
              <span v-for="(msg, i) in errors.address" :key="'eaddr-' + i">{{ msg }}</span>
            </div>
          </div>
          <div v-if="currentPc?.address && !isValidAddress(currentPc.address)" class="text-danger small mt-1">
            Адрес должен содержать от <b>5</b> до <b>50</b> символов и состоять из букв, цифр,
            запятых, пробелов, дефисов и точки.
          </div>

          <!-- Серийный номер -->
          <div class="mb-3 text-start">
            <label class="form-label">Серийный номер (ровно 10 символов, буквы и цифры)</label>
            <input v-model="currentPc.serial_number" type="text" class="form-control" maxlength="10"
              placeholder="Измените серийный номер..." />
            <div v-if="currentPc?.serial_number && !isValidSerial(currentPc.serial_number)"
              class="text-danger small mt-1">
              Должен содержать <b>ровно 10</b> символов и минимум одну букву. Разрешены только латинские буквы и цифры.
            </div>
            <div v-if="errors.serial_number" class="alert alert-danger py-1 px-2 mt-2">
              <span v-for="(msg, i) in errors.serial_number" :key="'esn-' + i">{{ msg }}</span>
            </div>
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
    // локальные проверки под полями (под твою серверную валидацию)
    isValidSystemId(v) {
      // минимум одна буква + только буквы/цифры, ровно 8
      return /^(?=.*[A-Za-z])[A-Za-z0-9]{8}$/.test((v || '').toString().trim())
    },
    isValidSerial(v) {
      // минимум одна буква + только буквы/цифры, ровно 10
      return /^(?=.*[A-Za-z])[A-Za-z0-9]{10}$/.test((v || '').toString().trim())
    },
    isValidAddress(v) {
      // Разрешаем только буквы, цифры, пробелы, запятые, точки, дефисы и символ №
      const pattern = /^[A-Za-zА-Яа-я0-9\s,.\-№]+$/u
      const len = (v || '').trim().length
      return pattern.test(v || '') && len >= 5 && len <= 50
    },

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
.badge {
  font-size: .85rem;
}
</style>