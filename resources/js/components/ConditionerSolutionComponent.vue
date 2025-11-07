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
                    <th>Название решения</th>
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
                    <td>{{ solution.conditioner_problem?.title ?? "—" }}</td>

                    <td>{{ solution.created_at }}</td>
                    <td>{{ solution.updated_at }}</td>
                    <td>
                        <button
                            class="btn btn-sm btn-primary"
                            @click="showModal('edit', solution)"
                        >
                            Редактировать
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
                    <div id="createProblemIdHelp" class="form-text">
                        Выберите проблему
                    </div>
                </div>

                <div class="form-group mb-2">
                    <label>Название решения</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Введите решение"
                        v-model="newConditionerSolution.title"
                    />
                    <small v-if="errors.title" class="text-danger">{{
                        errors.title
                    }}</small>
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
                    <small v-if="errors.title" class="text-danger">{{
                        errors.title
                    }}</small>
                </div>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('edit')"
                    >Закрыть</MDBBtn
                >
                <MDBBtn color="primary" @click="save('edit')">Сохранить</MDBBtn>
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
            currentConditionerSolution: null,
            selectedConditionerProblemId: null,
            newConditionerSolution: { title: "" },
            errors: {},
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
                .then((response) => {
                    this.conditionerSolutions = response.data.solutions;
                })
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
            this.errors = {};
            if (modal === "create") {
                this.createModal = !this.createModal;
                if (!this.createModal)
                    this.newConditionerSolution = { title: "" };
            } else if (modal === "edit") {
                this.editModal = !this.editModal;
                this.currentConditionerSolution =
                    this.editModal && solution ? { ...solution } : null;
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

            this.errors = {};
            if (!data.title) {
                this.errors.title = "Название обязательно";
                return;
            }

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
    },
};
</script>
