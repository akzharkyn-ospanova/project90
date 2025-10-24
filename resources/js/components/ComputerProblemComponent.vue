<template>
  <div class="container">
    <h3 class="text-center my-4"><b>Справочник поломок компьютеров</b></h3>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
      <button class="btn btn-primary" @click="toggle('create')">
        Добавить поломку
      </button>
    </div>

    <table class="table table-striped table-hover">
      <thead class="text-center">
        <tr>
          <th>#</th>
          <th>Название</th>
          <th>Описание</th>
          <th>Создано</th>
          <th>Обновлено</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody class="text-center">
        <tr v-for="p in problems" :key="p.id">
          <td>{{ p.id }}</td>
          <td>{{ p.title }}</td>
          <td>{{ p.description }}</td>
          <td>{{ p.created_at }}</td>
          <td>{{ p.updated_at }}</td>
          <td>
            <button class="btn btn-sm btn-warning" @click="toggle('edit', p)">
              Редактировать
            </button>
          </td>
        </tr>
        <tr v-if="!problems.length">
          <td colspan="6" class="text-muted">Пусто</td>
        </tr>
      </tbody>
    </table>

    <!-- CREATE -->
    <MDBModal v-model="createOpen">
      <MDBModalHeader>
        <MDBModalTitle>Добавить поломку</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div v-if="errors" class="alert alert-danger">Проверьте введённые данные</div>
        <div class="mb-3">
          <label class="form-label">Название</label>
          <input class="form-control" v-model="createForm.title" type="text" />
          <small v-if="errors?.title" class="text-danger">{{ errors.title[0] }}</small>
        </div>
        <div class="mb-3">
          <label class="form-label">Описание</label>
          <input class="form-control" v-model="createForm.description" type="text" />
          <small v-if="errors?.description" class="text-danger">{{ errors.description[0] }}</small>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="toggle('create')">Отмена</MDBBtn>
        <MDBBtn color="primary" @click="save('create')">Сохранить</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <!-- EDIT -->
    <MDBModal v-model="editOpen">
      <MDBModalHeader>
        <MDBModalTitle>Редактировать</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div v-if="errors" class="alert alert-danger">Проверьте введённые данные</div>
        <div class="mb-3">
          <label class="form-label">Название</label>
          <input class="form-control" v-model="editForm.title" type="text" />
          <small v-if="errors?.title" class="text-danger">{{ errors.title[0] }}</small>
        </div>
        <div class="mb-3">
          <label class="form-label">Описание</label>
          <input class="form-control" v-model="editForm.description" type="text" />
          <small v-if="errors?.description" class="text-danger">{{ errors.description[0] }}</small>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="toggle('edit')">Отмена</MDBBtn>
        <MDBBtn color="warning" @click="save('edit')">Сохранить</MDBBtn>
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
      problems: [],
      createOpen: false,
      editOpen: false,
      errors: null,
      createForm: { title: '', description: '' },
      editForm: { id: null, title: '', description: '' },
    }
  },
  mounted() { this.fetch() },
  methods: {
    fetch() {
      axios.get('/api/computer-problems')
        .then(r => { this.problems = r.data.problems || [] })
        .catch(e => console.log(e))
    },
    toggle(which, row = null) {
      if (which === 'create') {
        this.createOpen = !this.createOpen
        if (!this.createOpen) { this.createForm = { title: '', description: '' }; this.errors = null }
      } else {
        if (row) this.editForm = { id: row.id, title: row.title, description: row.description } // копия!
        this.editOpen = !this.editOpen
        if (!this.editOpen) { this.errors = null }
      }
    },
    save(which) {
      this.errors = null
      if (which === 'create') {
        axios.post('/api/computer-problems', this.createForm)
          .then(r => { this.problems = r.data.problems || []; this.toggle('create') })
          .catch(err => this.catch422(err))
      } else {
        axios.put(`/api/computer-problems/${this.editForm.id}`, this.editForm)
          .then(r => { this.problems = r.data.problems || []; this.toggle('edit') })
          .catch(err => this.catch422(err))
      }
    },
    catch422(err) {
      if (err.response?.status === 422) this.errors = err.response.data.errors || null
      else console.log(err)
    },
  }
}
</script>