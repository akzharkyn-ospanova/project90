<template>
    <div class="container">
        <h3 class="text-center my-4"><b>Справочник решений поломок</b></h3>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
            <button class="btn btn-primary" @click="toggle('create')">
                Добавить решение
            </button>
        </div>

        <table class="table table-striped table-hover">
            <thead class="text-center">
                <tr>
                    <th>#</th>
                    <th>Поломка</th>
                    <th>Решение</th>
                    <th>Дата создания</th>
                    <th>Дата обновления</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody class="text-center">
                <tr v-for="s in solutions" :key="s.id">
                    <td>{{ s.id }}</td>
                    <td>{{ s.problem ? s.problem.title : '—' }}</td>
                    <td>{{ s.title }}</td>
                    <td>{{ s.created_at }}</td>
                    <td>{{ s.updated_at }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" @click="toggle('edit', s)">
                            Редактировать
                        </button>
                    </td>
                </tr>
                <tr v-if="!solutions.length">
                    <td colspan="6" class="text-muted">Пусто</td>
                </tr>
            </tbody>
        </table>

        <!-- CREATE -->
        <MDBModal v-model="createOpen">
            <MDBModalHeader>
                <MDBModalTitle>Добавить решение</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div v-if="errors" class="alert alert-danger">Проверьте введённые данные</div>

                <div class="mb-3">
                    <label class="form-label">Название поломки</label>
                    <select class="form-select" v-model="createForm.problem_id">
                        <option value="">Выберите поломку:</option>
                        <option v-for="p in problems" :key="p.id" :value="p.id">{{ p.title }}</option>
                    </select>
                    <small v-if="errors?.problem_id" class="text-danger">{{ errors.problem_id[0] }}</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Название решения</label>
                    <input class="form-control" v-model="createForm.title" placeholder="Введите название решения..." />
                    <small v-if="errors?.title" class="text-danger">{{ errors.title[0] }}</small>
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
                <MDBModalTitle>Редактировать решение</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div v-if="errors" class="alert alert-danger">Проверьте введённые данные</div>

                <div class="mb-3">
                    <label class="form-label">Название поломки</label>
                    <select class="form-select" v-model="editForm.problem_id">
                        <option value="">Выберите поломку:</option>
                        <option v-for="p in problems" :key="p.id" :value="p.id">{{ p.title }}</option>
                    </select>
                    <small v-if="errors?.problem_id" class="text-danger">{{ errors.problem_id[0] }}</small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Название решения</label>
                    <input class="form-control" v-model="editForm.title" placeholder="Измените название решения..." />
                    <small v-if="errors?.title" class="text-danger">{{ errors.title[0] }}</small>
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
            problems: [],
            solutions: [],
            createOpen: false,
            editOpen: false,
            errors: null,
            createForm: { problem_id: '', title: '' },
            editForm: { id: null, problem_id: '', title: '' },
        }
    },
    mounted() {
        this.loadProblems()
        this.loadSolutions()
    },
    methods: {
        loadProblems() {
            axios.get('/api/computer-problems')
                .then(res => { this.problems = res.data.problems || [] })
                .catch(err => console.log('Ошибка загрузки проблем', err))
        },
        loadSolutions() {
            axios.get('/api/computer-solutions')
                .then(res => { this.solutions = res.data.solutions || [] })
                .catch(err => console.log('Ошибка загрузки решений', err))
        },
        toggle(mode, row = null) {
            if (mode === 'create') {
                this.createOpen = !this.createOpen
                if (!this.createOpen) { this.errors = null; this.createForm = { problem_id: '', title: '' } }
            } else {
                if (row) this.editForm = { id: row.id, problem_id: row.problem_id, title: row.title }
                this.editOpen = !this.editOpen
                if (!this.editOpen) this.errors = null
            }
        },
        save(mode) {
            this.errors = null
            if (mode === 'create') {
                axios.post('/api/computer-solutions', this.createForm)
                    .then(res => { this.solutions = res.data.solutions || []; this.toggle('create') })
                    .catch(this.catch422)
            } else {
                axios.put(`/api/computer-solutions/${this.editForm.id}`, this.editForm)
                    .then(res => { this.solutions = res.data.solutions || []; this.toggle('edit') })
                    .catch(this.catch422)
            }
        },
        catch422(err) {
            if (err.response?.status === 422) this.errors = err.response.data.errors || null
            else console.log(err)
        },
    }
}
</script>