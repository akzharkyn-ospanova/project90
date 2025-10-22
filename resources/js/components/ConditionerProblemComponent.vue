<template>
    <div>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button
                class="btn btn-success me-md-2 mb-3"
                type="button"
                @click="showModal('create')"
            >
                Добавить проблему
            </button>
        </div>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Название</th>
                    <th>Описание</th>
                    <th>Дата создания</th>
                    <th>Дата обновления</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="problem in conditionerProblems" :key="problem.id">
                    <th>{{ problem.id }}</th>
                    <td>{{ problem.title }}</td>
                    <td>{{ problem.description }}</td>
                    <td>{{ problem.created_at }}</td>
                    <td>{{ problem.updated_at }}</td>
                    <td>
                        <button
                            class="btn btn-sm btn-primary"
                            @click="showModal('edit', problem)"
                        >
                            Редактировать
                        </button>
                        <button
                            class="btn btn-sm btn-danger ms-1"
                            @click="showModal('delete', problem)"
                        >
                            Удалить
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <MDBModal v-model="createModal">
            <MDBModalHeader>
                <MDBModalTitle>Добавить проблему</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="form-group mb-2">
                    <label>Название</label>
                    <input
                        type="text"
                        class="form-control"
                        v-model="newConditionerProblem.title"
                        placeholder="Название проблемы"
                    />
                </div>
                <div class="form-group mb-2">
                    <label>Описание</label>
                    <input
                        type="text"
                        class="form-control"
                        v-model="newConditionerProblem.description"
                        placeholder="Описание проблемы"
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
                <MDBModalTitle>Редактировать проблему</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="form-group mb-2">
                    <label>Название</label>
                    <input
                        type="text"
                        class="form-control"
                        v-model="currentConditionerProblem.title"
                    />
                </div>
                <div class="form-group mb-2">
                    <label>Описание</label>
                    <input
                        type="text"
                        class="form-control"
                        v-model="currentConditionerProblem.description"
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
                <MDBModalTitle>Удалить проблему</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                Хотите удалить проблему "{{
                    currentConditionerProblemForDelete.title
                }}"?
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('delete')"
                    >Закрыть</MDBBtn
                >
                <MDBBtn color="danger" @click="deleteProblem">Удалить</MDBBtn>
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
            conditionerProblems: [],
            createModal: false,
            editModal: false,
            deleteModal: false,
            newConditionerProblem: { title: "", description: "" },
            currentConditionerProblem: { title: "", description: "" },
            currentConditionerProblemForDelete: { title: "" },
        };
    },
    mounted() {
        this.loadProblems();
    },
    methods: {
        loadProblems() {
            axios
                .get("/api/conditioner-problems")
                .then((response) => {
                    this.conditionerProblems =
                        response.data.conditionerProblems;
                })
                .catch((error) => console.error(error));
        },

        showModal(modal, problem = null) {
            if (modal === "create") {
                this.createModal = !this.createModal;
                if (!this.createModal)
                    this.newConditionerProblem = { title: "", description: "" };
            } else if (modal === "edit") {
                this.editModal = !this.editModal;
                this.currentConditionerProblem =
                    this.editModal && problem
                        ? { ...problem }
                        : { title: "", description: "" };
            } else if (modal === "delete") {
                this.deleteModal = !this.deleteModal;
                this.currentConditionerProblemForDelete =
                    this.deleteModal && problem
                        ? { ...problem }
                        : { title: "" };
            }
        },

        save(modal) {
            const data =
                modal === "create"
                    ? this.newConditionerProblem
                    : this.currentConditionerProblem;
            const request =
                modal === "create"
                    ? axios.post("/api/conditioner-problems", data)
                    : axios.put(`/api/conditioner-problems/${data.id}`, data);

            request
                .then((response) => {
                    this.conditionerProblems =
                        response.data.conditionerProblems;
                    this.showModal(modal);
                })
                .catch((error) => console.error(error));
        },

        deleteProblem() {
            const id = this.currentConditionerProblemForDelete.id;
            axios
                .post(`/api/conditioner-problems/delete/${id}`)
                .then((response) => {
                    this.conditionerProblems =
                        response.data.conditionerProblems;
                    this.showModal("delete");
                })
                .catch((error) => console.error(error));
        },
    },
};
</script>
