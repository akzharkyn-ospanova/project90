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
                <tr v-for="solution in conditionerSolutions" :key="solution.id">
                    <th>{{ solution.id }}</th>
                    <td>{{ solution.title }}</td>
                    <td>
                       <td>
                    {{ solution.problem ? solution.problem : "—" }}
                    </td>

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
                    <select
                        class="form-control"
                        v-model="selectedConditionerProblemId"
                    >
                        <option
                            v-for="problem in conditionerProblems"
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
                        v-model="newConditionerSolution.title"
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
                        v-model="currentConditionerSolution.problem_id"
                    >
                        <option
                            v-for="problem in conditionerProblems"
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
                        v-model="currentConditionerSolution.title"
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
                Хотите удалить решение "{{
                    currentConditionerSolutionForDelete.title
                }}"?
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
            conditionerSolutions: [],
            conditionerProblems: [],
            createModal: false,
            editModal: false,
            deleteModal: false,
            currentConditionerSolution: null,
            currentConditionerSolutionForDelete: null,
            selectedConditionerProblemId: null,
            newConditionerSolution: { title: "" },
        };
    },
    mounted() {
        this.loadSolutions();
        this.loadProblems();
    },
    methods: {
        loadSolutions() {
            axios
                .get("/api/conditioner-solutions")
                .then(
                    (response) =>
                        (this.conditionerSolutions = response.data.solutions)
                )
                .catch((error) => console.log(error));
        },
        loadProblems() {
            axios
                .get("/api/conditioner-problems")
                .then((response) => {
                    this.conditionerProblems =
                        response.data.conditionerProblems;
                    if (this.conditionerProblems.length > 0)
                        this.selectedConditionerProblemId =
                            this.conditionerProblems[0].id;
                })
                .catch((error) => console.log(error));
        },

        showModal(modal, solution = null) {
            if (modal === "create") {
                this.createModal = !this.createModal;
                if (!this.createModal) {
                    this.newConditionerSolution = { title: "" };
                    if (this.conditionerProblems.length > 0)
                        this.selectedConditionerProblemId =
                            this.conditionerProblems[0].id;
                }
            } else if (modal === "edit") {
                this.editModal = !this.editModal;
                this.currentConditionerSolution =
                    this.editModal && solution ? { ...solution } : null;
            } else if (modal === "delete") {
                this.deleteModal = !this.deleteModal;
                this.currentConditionerSolutionForDelete =
                    this.deleteModal && solution ? { ...solution } : null;
            }
        },

        save(modal) {
            const data =
                modal === "create"
                    ? {
                          title: this.newConditionerSolution.title,
                          problem_id: this.selectedConditionerProblemId,
                      }
                    : this.currentConditionerSolution;

            const request =
                modal === "create"
                    ? axios.post("/api/conditioner-solutions", data)
                    : axios.put(`/api/conditioner-solutions/${data.id}`, data);

            request
                .then((response) => {
                    this.conditionerSolutions = response.data.solutions;
                    this.showModal(modal);
                })
                .catch((error) => console.log(error));
        },

        deleteSolution() {
            const id = this.currentConditionerSolutionForDelete.id;
            axios
                .post(`/api/conditioner-solutions/delete/${id}`)
                .then((response) => {
                    this.conditionerSolutions = response.data.solutions;
                    this.showModal("delete");
                })
                .catch((error) => console.log(error));
        },
    },
};
</script>
