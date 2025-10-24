<template>
    <div class="container mt-3">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div><b>Справочник поломок принтера</b></div>
                <div>
                    <button class="btn btn-outline-info btn-sm" @click="showModal('create')">Добавить поломку</button>
                </div>
            </div>

            <div class="card-body">
                <div v-if="loading" class="text-center py-3">Загрузка...</div>

                <div v-else>
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Название</th>
                            <th>Описание</th>
                            <th>Дата создания</th>
                            <th>Дата изменения</th>
                            <th class="text-end">Действия</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="(p, idx) in problems" :key="p.id">
                            <td>{{ p.id }}</td>
                            <td>{{ p.title }}</td>
                            <td v-html="shortDescription(p.description)"></td>
                            <td>{{ p.created_at }}</td>
                            <td>{{ p.updated_at }}</td>
                            <td class="text-end">
                                <button class="btn btn-sm btn-warning" @click="showModal('edit', p)">Редактировать</button>
                            </td>
                        </tr>
                        <tr v-if="problems.length === 0">
                            <td colspan="6" class="text-center">Поломок не найдено</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <MDBModal v-model="createModal" id="createProblemModal" tabindex="-1">
            <MDBModalHeader>
                <MDBModalTitle>Добавить поломку</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <form @submit.prevent="save('create')">
                    <div class="mb-3">
                        <label class="form-label">Название</label>
                        <input type="text" class="form-control" v-model="form.title" />
                        <div v-if="errors.title" class="text-danger mt-1">{{ errors.title[0] }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea class="form-control" rows="4" v-model="form.description"></textarea>
                        <div v-if="errors.description" class="text-danger mt-1">{{ errors.description[0] }}</div>
                    </div>
                </form>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('create')">Закрыть</MDBBtn>
                <MDBBtn color="primary" @click="save('create')">Сохранить</MDBBtn>
            </MDBModalFooter>
        </MDBModal>

        <MDBModal v-model="editModal" id="editProblemModal" tabindex="-1">
            <MDBModalHeader>
                <MDBModalTitle>Редактировать поломку</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <form @submit.prevent="save('edit')">
                    <div class="mb-3">
                        <label class="form-label">Название</label>
                        <input type="text" class="form-control" v-model="form.title" />
                        <div v-if="errors.title" class="text-danger mt-1">{{ errors.title[0] }}</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Описание</label>
                        <textarea class="form-control" rows="4" v-model="form.description"></textarea>
                        <div v-if="errors.description" class="text-danger mt-1">{{ errors.description[0] }}</div>
                    </div>
                </form>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('edit')">Закрыть</MDBBtn>
                <MDBBtn color="primary" @click="save('edit')">Сохранить</MDBBtn>
            </MDBModalFooter>
        </MDBModal>
    </div>
</template>

<script>
import {
    MDBModal,
    MDBModalHeader,
    MDBModalTitle,
    MDBModalBody,
    MDBModalFooter,
    MDBBtn,
} from 'mdb-vue-ui-kit';
import axios from 'axios';

export default {
    components: {
        MDBModal,
        MDBModalHeader,
        MDBModalTitle,
        MDBModalBody,
        MDBModalFooter,
        MDBBtn,
    },
    data() {
        return {
            problems: [],
            loading: false,
            createModal: false,
            editModal: false,
            errors: {},
            form: {
                id: null,
                title: '',
                description: '',
            },
        };
    },
    mounted() {
        this.loadProblems();
    },
    methods: {
        loadProblems() {
            this.loading = true;
            axios
                .get('/api/printers/problems')
                .then((r) => {
                    this.problems = r.data.problems || [];
                })
                .catch((e) => {
                    console.error(e);
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        showModal(mode, problem = null) {
            this.errors = {};
            if (mode === 'create') {
                this.form = { id: null, title: '', description: '' };
                this.createModal = !this.createModal;
            } else if (mode === 'edit') {
                if (problem) {
                    this.form = { id: problem.id, title: problem.title || '', description: problem.description || '' };
                }
                this.editModal = !this.editModal;
            }
        },
        save(mode) {
            this.errors = {};
            if (mode === 'create') {
                axios
                    .post('/api/printers/problems', {
                        title: this.form.title,
                        description: this.form.description,
                    })
                    .then((r) => {
                        this.problems = r.data.problems;
                        this.createModal = false;
                    })
                    .catch((err) => {
                        if (err.response && err.response.status === 422) {
                            this.errors = err.response.data.errors || {};
                        } else {
                            console.error(err);
                        }
                    });
            } else if (mode === 'edit') {
                axios
                    .put(`/api/printers/problems/${this.form.id}`, {
                        title: this.form.title,
                        description: this.form.description,
                    })
                    .then((r) => {
                        this.problems = r.data.problems;
                        this.editModal = false;
                    })
                    .catch((err) => {
                        if (err.response && err.response.status === 422) {
                            this.errors = err.response.data.errors || {};
                        } else {
                            console.error(err);
                        }
                    });
            }
        },
        shortDescription(text) {
            if (!text) return '';
            const max = 120;
            return text.length > max ? (text.slice(0, max) + '...') : text;
        },

    },
};
</script>

<style scoped>
.text-danger {
    color: #dc3545;
}
.table td {
    vertical-align: middle;
}
</style>
