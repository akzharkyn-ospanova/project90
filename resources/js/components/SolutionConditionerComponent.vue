<template>
    <div>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button
                class="btn btn-success me-md-2 mb-3"
                type="button"
                @click="showModal('create')"
            >
                Добавить решение
            </button>
        </div>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Название</th>
                    <th>Тема</th>
                    <th>Дата создания</th>
                    <th>Дата обновления</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="solution in solutions" :key="solution.id">
                    <th>{{ solution.id }}</th>
                    <td>{{ solution.title }}</td>
                    <td>
                        {{ solution.problem ? solution.problem.title : "—" }}
                    </td>
                    <td>{{ solution.created_at }}</td>
                    <td>{{ solution.updated_at }}</td>
                    <td>
                        <button
                            class="btn btn-sm btn-primary"
                            @click="showModal('edit', solution)"
                        >
                            Редактировать
                        </button>
                        <button
                            class="btn btn-sm btn-danger ms-1"
                            @click="showModal('delete', solution)"
                        >
                            Удалить
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <MDBModal v-model="createModal">
            <MDBModalHeader>
                <MDBModalTitle>Добавить решение</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="form-group mb-2">
                    <label>Тема</label>
                    <select class="form-control" v-model="selectedProblemId">
                        <option
                            v-for="problem in problems"
                            :key="problem.id"
                            :value="problem.id"
                        >
                            {{ problem.title }}
                        </option>
                    </select>
                </div>

                <div class="form-group mb-2">
                    <label>Название решения</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Введите решение"
                        v-model="newSolution.title"
                    />
                </div>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('create')"
                    >Закрыть</MDBBtn
                >
                <MDBBtn color="primary" @click="save('create')"
                    >Сохранить</MDBBtn
                >
            </MDBModalFooter>
        </MDBModal>

        <MDBModal v-model="editModal">
            <MDBModalHeader>
                <MDBModalTitle>Редактировать решение</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="form-group mb-2">
                    <label>Тема</label>
                    <select
                        class="form-control"
                        v-model="currentSolution.problem_id"
                    >
                        <option
                            v-for="problem in problems"
                            :key="problem.id"
                            :value="problem.id"
                        >
                            {{ problem.title }}
                        </option>
                    </select>
                </div>

                <div class="form-group mb-2">
                    <label>Название решения</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Введите решение"
                        v-model="currentSolution.title"
                    />
                </div>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('edit')"
                    >Закрыть</MDBBtn
                >
                <MDBBtn color="primary" @click="save('edit')">Сохранить</MDBBtn>
            </MDBModalFooter>
        </MDBModal>

        <MDBModal v-model="deleteModal">
            <MDBModalHeader>
                <MDBModalTitle>Удалить решение</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                Хотите удалить решение "{{ currentSolutionForDelete.title }}"?
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('delete')"
                    >Закрыть</MDBBtn
                >
                <MDBBtn color="danger" @click="deleteSolution">Удалить</MDBBtn>
            </MDBModalFooter>
        </MDBModal>
    </div>
</template>

<script>
import axios from "axios";
import {
    MDBModal,
    MDBModalHeader,
    MDBModalTitle,
    MDBModalBody,
    MDBModalFooter,
    MDBBtn,
} from "mdb-vue-ui-kit";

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
            solutions: [],
            problems: [],
            createModal: false,
            editModal: false,
            deleteModal: false,
            currentSolution: null,
            currentSolutionForDelete: null,
            selectedProblemId: null,
            newSolution: {
                title: "",
            },
        };
    },
    mounted() {
        this.loadSolutions();
        this.loadProblems();
    },
    methods: {
        loadSolutions() {
            axios
                .get("/api/solution-conditioners")
                .then((response) => (this.solutions = response.data.solutions))
                .catch((error) => console.log(error));
        },
        loadProblems() {
            axios
                .get("/api/problem-conditioners")
                .then((response) => {
                    this.problems = response.data.problems;
                    if (this.problems.length > 0)
                        this.selectedProblemId = this.problems[0].id;
                })
                .catch((error) => console.log(error));
        },

        showModal(modal, solution = null) {
            if (modal === "create") {
                this.createModal = !this.createModal;
                if (!this.createModal) {
                    this.newSolution = { title: "" };
                    if (this.problems.length > 0)
                        this.selectedProblemId = this.problems[0].id;
                }
            } else if (modal === "edit") {
                this.editModal = !this.editModal;
                this.currentSolution =
                    this.editModal && solution ? { ...solution } : null;
            } else if (modal === "delete") {
                this.deleteModal = !this.deleteModal;
                this.currentSolutionForDelete =
                    this.deleteModal && solution ? { ...solution } : null;
            }
        },

        save(modal) {
            const data =
                modal === "create"
                    ? {
                          title: this.newSolution.title,
                          problem_id: this.selectedProblemId,
                      }
                    : this.currentSolution;

            const request =
                modal === "create"
                    ? axios.post("/api/solution-conditioners", data)
                    : axios.put(`/api/solution-conditioners/${data.id}`, data);

            request
                .then((response) => {
                    this.solutions = response.data.solutions;
                    this.showModal(modal);
                })
                .catch((error) => console.log(error));
        },

        deleteSolution() {
            const id = this.currentSolutionForDelete.id;
            axios
                .post(`/api/solution-conditioners/delete/${id}`)
                .then((response) => {
                    this.solutions = response.data.solutions;
                    this.showModal("delete");
                })
                .catch((error) => console.log(error));
        },
    },
};
</script>
