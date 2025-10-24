<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Решения поломок принтеров</h5>
                        <button type="button" class="btn btn-light btn-sm" @click="showModal('create')">
                            <i class="fa fa-plus me-1"></i> Добавить
                        </button>
                    </div>

                    <div class="card-body">
                        <div v-if="loading" class="text-center text-muted my-3">
                            <div class="spinner-border text-primary" role="status"></div>
                            <div>Загрузка...</div>
                        </div>

                        <table v-else class="table align-middle text-center">
                            <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Поломка</th>
                                <th>Решение</th>
                                <th>Дата добавления</th>
                                <th>Дата редактирования</th>
                                <th class="text-center">Действия</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-if="solutions.length === 0">
                                <td colspan="6" class="text-muted">Решений пока нет</td>
                            </tr>
                            <tr v-for="solution in solutions" :key="solution.id">
                                <td>{{ solution.id }}</td>
                                <td>{{ solution.problem?.title || '—' }}</td>
                                <td>{{ solution.title }}</td>
                                <td>{{ solution.created_at }}</td>
                                <td>{{ solution.updated_at }}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-warning btn-sm" @click="showModal('edit', solution)">
                                        Редактировать
                                    </button>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <MDBModal id="createModal" v-model="createModal" tabindex="-1">
                            <MDBModalHeader>
                                <MDBModalTitle>Добавить решение</MDBModalTitle>
                            </MDBModalHeader>
                            <MDBModalBody>
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label">Поломка</label>
                                        <select class="form-select" v-model="newSolution.problem_id">
                                            <option disabled value="">
                                                Выберите поломку
                                            </option>
                                            <option v-for="p in problems" :key="p.id" :value="p.id">
                                                {{ p.title }}
                                            </option>
                                        </select>
                                        <div v-if="errors.problem_id" class="text-danger mt-1">
                                            {{ errors.problem_id[0] }}
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Название решения</label>
                                        <input type="text" class="form-control" placeholder="Введите название решения" v-model="newSolution.title"/>
                                        <div v-if="errors.title" class="text-danger mt-1">
                                            {{ errors.title[0] }}
                                        </div>
                                    </div>
                                </form>
                            </MDBModalBody>
                            <MDBModalFooter>
                                <MDBBtn color="secondary" @click="showModal('create')">
                                    Закрыть
                                </MDBBtn>
                                <MDBBtn color="primary" @click="save('create')">
                                    Сохранить
                                </MDBBtn>
                            </MDBModalFooter>
                        </MDBModal>

                        <MDBModal id="editModal" v-model="editModal" tabindex="-1">
                            <MDBModalHeader>
                                <MDBModalTitle>Изменить решение</MDBModalTitle>
                            </MDBModalHeader>
                            <MDBModalBody>
                                <form>
                                    <div class="mb-3">
                                        <label class="form-label">Поломка</label>
                                        <select class="form-select" v-model="currentSolution.problem_id">
                                            <option disabled value="">
                                                Выберите поломку
                                            </option>
                                            <option v-for="p in problems" :key="p.id" :value="p.id">
                                                {{ p.title }}
                                            </option>
                                        </select>
                                        <div v-if="errors.problem_id" class="text-danger mt-1">
                                            {{ errors.problem_id[0] }}
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label">Название решения</label>
                                        <input type="text" class="form-control" placeholder="Введите название решения" v-model="currentSolution.title"/>
                                        <div v-if="errors.title" class="text-danger mt-1">
                                            {{ errors.title[0] }}
                                        </div>
                                    </div>
                                </form>
                            </MDBModalBody>
                            <MDBModalFooter>
                                <MDBBtn color="secondary" @click="showModal('edit')">
                                    Закрыть
                                </MDBBtn>
                                <MDBBtn color="primary" @click="save('edit')">
                                    Сохранить
                                </MDBBtn>
                            </MDBModalFooter>
                        </MDBModal>
                    </div>
                </div>
            </div>
        </div>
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
} from "mdb-vue-ui-kit";
import axios from "axios";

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
            loading: true,
            problems: [],
            solutions: [],
            createModal: false,
            editModal: false,
            errors: {},
            newSolution: { title: "", problem_id: "" },
            currentSolution: { id: null, title: "", problem_id: "" },
        };
    },
    mounted() {
        this.loadData();
    },
    methods: {
        async loadData() {
            try {
                this.loading = true;
                const [solutionsRes, problemsRes] = await Promise.all([
                    axios.get("/api/printers/solutions"),
                    axios.get("/api/printers/problems"),
                ]);
                this.solutions = solutionsRes.data;
                this.problems = problemsRes.data.problems;
            } catch (error) {
                console.error("Ошибка загрузки данных:", error);
            } finally {
                this.loading = false;
            }
        },
        showModal(type, solution = null) {
            this.errors = {};
            if (type === "create") {
                this.createModal = !this.createModal;
                this.newSolution = { title: "", problem_id: "" };
            } else if (type === "edit") {
                if (solution)
                    this.currentSolution = {
                        ...solution,
                        problem_id: solution.problem_id || solution.problem?.id || "",
                    };
                this.editModal = !this.editModal;
            }
        },
        async save(type) {
            this.errors = {};
            const data = type === "create" ? this.newSolution : this.currentSolution;
            try {
                if (type === "create") {
                    await axios.post("/api/printers/solutions", data);
                    this.createModal = false;
                } else {
                    await axios.put(`/api/printers/solutions/${data.id}`, data);
                    this.editModal = false;
                }
                await this.loadData();
            } catch (error) {
                if (error.response?.status === 422) {
                    this.errors = error.response.data.errors;
                } else {
                    console.error("Ошибка сохранения:", error);
                }
            }
        },

    },
};
</script>

<style scoped>
.table th,
.table td {
    vertical-align: middle;
}
</style>
