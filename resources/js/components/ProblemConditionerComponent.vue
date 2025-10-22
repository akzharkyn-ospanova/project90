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
                <tr
                    v-for="conditioner_problem in problems"
                    :key="conditioner_problem.id"
                >
                    <th>{{ conditioner_problem.id }}</th>
                    <td>{{ conditioner_problem.title }}</td>
                    <td>{{ conditioner_problem.description }}</td>
                    <td>{{ conditioner_problem.created_at }}</td>
                    <td>{{ conditioner_problem.updated_at }}</td>
                    <td>
                        <button
                            class="btn btn-sm btn-primary"
                            @click="showModal('edit', conditioner_problem)"
                        >
                            Редактировать
                        </button>
                        <button
                            class="btn btn-sm btn-danger ms-1"
                            @click="showModal('delete', conditioner_problem)"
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
                        placeholder=" "
                        v-model="newProblem.title"
                    />
                </div>

                <div class="form-group mb-2">
                    <label>Описание</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Введите описание"
                        v-model="newProblem.description"
                    />
                </div>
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

 
        <MDBModal v-model="editModal">
            <MDBModalHeader>
                <MDBModalTitle>Редактировать</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="form-group mb-2">
                    <label>Название проблемы</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Суть проблемы"
                        v-model="currentProblem.title"
                    />
                </div>

                <div class="form-group mb-2">
                    <label>Описание проблемы</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Опишите проблему"
                        v-model="currentProblem.description"
                    />
                </div>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('edit')">
                    Закрыть
                </MDBBtn>
                <MDBBtn color="primary" @click="save('edit')">Сохранить</MDBBtn>
            </MDBModalFooter>
        </MDBModal>


        <MDBModal v-model="deleteModal">
            <MDBModalHeader>
                <MDBModalTitle>Удалить проблему</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                Хотите удалить проблему "{{ currentProblemForDelete.title }}"?
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('delete')">
                    Закрыть
                </MDBBtn>
                <MDBBtn color="danger" @click="deleteProblem"> Удалить </MDBBtn>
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
            problems: [],
            createModal: false,
            editModal: false,
            deleteModal: false,
            currentProblem: null,
            currentProblemForDelete: null,
            newProblem: {
                title: "",
                description: "",
            },
        };
    },
    mounted() {
        axios
            .get("/api/problem-conditioners")
            .then((response) => {
                this.problems = response.data.problems;
            })
            .catch((error) => console.log(error));
    },
    methods: {
        showModal(modal, conditioner_problem = null) {
            if (modal === "create") {
                this.createModal = !this.createModal;
                if (!this.createModal) {
                    this.newProblem = { title: "", description: "" };
                }
            } else if (modal === "edit") {
                this.editModal = !this.editModal;
                if (this.editModal && conditioner_problem) {
                    this.currentProblem = { ...conditioner_problem };
                } else {
                    this.currentProblem = null;
                }
            } else if (modal === "delete") {
                this.deleteModal = !this.deleteModal;
                if (this.deleteModal && conditioner_problem) {
                    this.currentProblemForDelete = { ...conditioner_problem };
                } else {
                    this.currentProblemForDelete = null;
                }
            }
        },

        save(modal) {
            const data =
                modal === "create" ? this.newProblem : this.currentProblem;

            if (modal === "create") {
                axios
                    .post("/api/problem-conditioners", data)
                    .then((response) => {
                        this.problems = response.data.problems;
                        this.showModal("create");
                    })
                    .catch((error) => console.log(error));
            } else {
                axios
                    .put(`/api/problem-conditioners/${data.id}`, data)
                    .then((response) => {
                        this.problems = response.data.problems;
                        this.showModal("edit");
                    })
                    .catch((error) => console.log(error));
            }
        },

        deleteProblem() {
            const id = this.currentProblemForDelete.id;
            axios
                .post(`/api/problem-conditioners/delete/${id}`)
                .then((response) => {
                    this.problems = response.data.problems;
                    this.showModal("delete");
                })
                .catch((error) => console.log(error));
        },
    },
};
</script>
