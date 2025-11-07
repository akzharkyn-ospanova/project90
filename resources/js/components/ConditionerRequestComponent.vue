<template>
    <div>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
            <button class="btn btn-success" @click="showModal('create')">
                Добавить новую заявку
            </button>
        </div>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Кондиционер</th>
                    <th>Проблема</th>
                    <th>Статус</th>
                    <th>Дата создания</th>
                    <th>Дата обновления</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="request in conditionerRequests" :key="request.id">
                    <td>{{ request.id }}</td>
                    <td>{{ request.conditioner?.serial_number ?? "—" }}</td>
                    <td>{{ request.conditioner_problem?.title ?? "—" }}</td>
                    <td>
                        <span :style="statusButtonStyle(request.status)">
                            {{ statusName(request.status) }}
                        </span>
                    </td>
                    <td>{{ request.created_at }}</td>
                    <td>{{ request.updated_at }}</td>
                    <td class="d-flex gap-1">
                        <template v-if="request.status === 0">
                            <button
                                class="btn btn-sm d-flex align-items-center gap-1"
                                :style="actionButtonStyle(request.status)"
                                @click="handleAction(request)"
                            >
                                <i
                                    :class="actionButtonIcon(request.status)"
                                ></i>
                                <span>{{
                                    actionButtonTitle(request.status)
                                }}</span>
                            </button>

                            <button
                                v-if="request.status === 0"
                                class="btn btn-sm btn-danger"
                                @click="showModal('cancel', request)"
                            >
                                <i class="fa-solid fa-xmark"></i>
                                <span>Отменить заявку</span>
                            </button>
                        </template>

                        <template v-else-if="request.status === 1">
                            <button
                                class="btn btn-sm d-flex align-items-center gap-1"
                                :style="actionButtonStyle(request.status)"
                                @click="showModal('close', request)"
                            >
                                <i
                                    :class="actionButtonIcon(request.status)"
                                ></i>
                                <span>{{
                                    actionButtonTitle(request.status)
                                }}</span>
                            </button>

                            <button
                                class="btn btn-sm btn-danger"
                                @click="showModal('cancel', request)"
                            >
                                <i class="fa-solid fa-xmark"></i>
                                <span>Отменить заявку</span>
                            </button>
                        </template>

                        <template v-else>
                            <span class="text-muted">
                                {{ closedOrCancelledText(request.status) }}
                            </span>
                        </template>
                    </td>
                </tr>
            </tbody>
        </table>

        <MDBModal v-model="createModal">
            <MDBModalHeader>
                <MDBModalTitle>Добавить заявку</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="form-group mb-2">
                    <label>Кондиционер</label>
                    <select
                        class="form-control"
                        v-model="newConditionerRequest.conditioner_id"
                    >
                        <option disabled value="">Выберите кондиционер</option>
                        <option
                            v-for="conditioner in conditioners"
                            :key="conditioner.id"
                            :value="conditioner.id"
                        >
                            {{ conditioner.serial_number }}
                        </option>
                    </select>
                    <small v-if="errors.conditioner_id" class="text-danger">
                        {{ errors.conditioner_id }}
                    </small>
                </div>
                <div class="form-group mb-2">
                    <label>Проблема</label>
                    <select
                        class="form-control"
                        v-model="newConditionerRequest.problem_id"
                    >
                        <option disabled value="">Выберите проблему</option>
                        <option
                            v-for="problem in conditionerProblems"
                            :key="problem.id"
                            :value="problem.id"
                        >
                            {{ problem.title }}
                        </option>
                    </select>
                    <small v-if="errors.problem_id" class="text-danger">{{
                        errors.problem_id
                    }}</small>
                </div>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="closeModal('create')"
                    >Закрыть</MDBBtn
                >
                <MDBBtn color="primary" @click="save('create')"
                    >Сохранить</MDBBtn
                >
            </MDBModalFooter>
        </MDBModal>

        <MDBModal v-model="closeModalFlag">
            <MDBModalHeader>
                <MDBModalTitle>Закрыть заявку</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="mb-3">
                    <label>Выберите решение</label>
                    <select
                        class="form-control"
                        v-model="currentRequest.solution_id"
                    >
                        <option disabled value="">Выберите решение</option>
                        <option
                            v-for="solution in conditionerSolutions"
                            :key="solution.id"
                            :value="solution.id"
                        >
                            {{ solution.title }}
                        </option>
                    </select>
                    <small v-if="errors.solution_id" class="text-danger">{{
                        errors.solution_id
                    }}</small>
                </div>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="closeModal('close')"
                    >Отмена</MDBBtn
                >
                <MDBBtn
                    color="success"
                    :disabled="!currentRequest.solution_id"
                    @click="submitStatus(currentRequest, 2)"
                >
                    Закрыть
                </MDBBtn>
            </MDBModalFooter>
        </MDBModal>

        <MDBModal v-model="cancelModal">
            <MDBModalHeader>
                <MDBModalTitle>Отмена заявки</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <p>
                    Вы уверены, что хотите отменить заявку #{{
                        currentRequest?.id
                    }}?
                </p>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="closeModal('cancel')"
                    >Нет</MDBBtn
                >
                <MDBBtn color="danger" @click="cancelRequest">Да</MDBBtn>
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
            conditionerRequests: [],
            conditioners: [],
            conditionerProblems: [],
            conditionerSolutions: [],
            createModal: false,
            closeModalFlag: false,
            cancelModal: false,
            newConditionerRequest: {
                conditioner_id: null,
                problem_id: null,
                status: 0,
            },
            currentRequest: null,
            errors: {},
        };
    },
    mounted() {
        this.loadConditionerRequests();
        this.loadConditioners();
        this.loadConditionerProblems();
        this.loadConditionerSolutions();
    },
    methods: {
        loadConditionerRequests() {
            axios
                .get("/api/conditioner-requests")
                .then(
                    (response) =>
                        (this.conditionerRequests =
                            response.data.conditioner_requests)
                )
                .catch((error) => console.error(error));
        },
        loadConditioners() {
            axios
                .get("/api/conditioners")
                .then(
                    (response) =>
                        (this.conditioners = response.data.conditioners)
                )
                .catch((error) => console.error(error));
        },
        loadConditionerProblems() {
            axios
                .get("/api/conditioner-problems")
                .then(
                    (response) =>
                        (this.conditionerProblems =
                            response.data.conditionerProblems)
                )
                .catch((error) => console.error(error));
        },
        loadConditionerSolutions() {
            axios
                .get("/api/conditioner-solutions")
                .then(
                    (response) =>
                        (this.conditionerSolutions = response.data.solutions)
                )
                .catch((error) => console.error(error));
        },

        showModal(type, request = null) {
            this.currentRequest = request;
            if (type === "create") this.createModal = true;
            else if (type === "close") this.closeModalFlag = true;
            else if (type === "cancel") this.cancelModal = true;
        },
        closeModal(type) {
            if (type === "create") this.createModal = false;
            else if (type === "close") this.closeModalFlag = false;
            else if (type === "cancel") this.cancelModal = false;
        },

        save(modal) {
            this.errors = {};

            let data = this.newConditionerRequest;

            if (!data.conditioner_id)
                this.errors.conditioner_id =
                    "Необходимо выбрать нужный кондиционер";
            if (!data.problem_id)
                this.errors.problem_id =
                    "Необходимо выбрать возникшую проблему";

            if (this.errors.conditioner_id || this.errors.problem_id) {
                return;
            }

            axios
                .post("/api/conditioner-requests", data)
                .then((response) => {
                    this.conditionerRequests =
                        response.data.conditioner_requests;
                    this.closeModal("create");
                    this.newConditionerRequest = {
                        conditioner_id: null,
                        problem_id: null,
                        status: 0,
                    };
                })
                .catch((error) => console.error(error));
        },
        submitStatus(request, newStatus) {
            this.errors = {};
            if (!request.solution_id) {
                this.errors.solution_id = "Необходимо выбрать решение";
                return;
            }
            axios
                .put(`/api/conditioner-requests/${request.id}`, {
                    status: newStatus,
                    solution_id: request.solution_id,
                })
                .then(() => {
                    request.status = newStatus;
                    this.closeModal("close");
                    request.solution_id = null;
                })
                .catch((error) => console.error(error));
        },

        cancelRequest() {
            axios
                .put(`/api/conditioner-requests/${this.currentRequest.id}`, {
                    status: 3,
                })
                .then(() => {
                    this.currentRequest.status = 3;
                    this.closeModal("cancel");
                })
                .catch((err) => console.error(err));
        },

        handleAction(request) {
            if (request.status === 0) {
                axios
                    .put(`/api/conditioner-requests/${request.id}`, {
                        status: 1,
                    })
                    .then(() => {
                        request.status = 1;
                    })
                    .catch((error) => console.error(error));
            }
        },

        actionButtonStyle(status) {
            if (status === 0)
                return { backgroundColor: "yellow", color: "black" };
            if (status === 1)
                return { backgroundColor: "green", color: "white" };
            return {};
        },
        actionButtonTitle(status) {
            if (status === 0) return "Взять в работу";
            if (status === 1) return "Закрыть заявку";
            return "";
        },
        actionButtonIcon(status) {
            if (status === 0) return "fa-solid fa-check ";
            if (status === 1) return "fa-solid fa-check";
            return "";
        },

        statusButtonStyle(status) {
            switch (status) {
                case 0:
                    return { backgroundColor: "yellow", color: "black" };
                case 1:
                    return { backgroundColor: "blue", color: "white" };
                case 2:
                    return { backgroundColor: "green", color: "white" };
                case 3:
                    return { backgroundColor: "red", color: "white" };
                case 4:
                    return { backgroundColor: "grey", color: "white" };
            }
        },
        statusName(status) {
            switch (status) {
                case 0:
                    return "ОТКРЫТА";
                case 1:
                    return "В РАБОТЕ";
                case 2:
                    return "ЗАКРЫТА";
                case 3:
                    return "ОТМЕНЕНА";
                case 4:
                    return "ПРОСРОЧЕНА";
            }
        },
        closedOrCancelledText(status) {
            switch (status) {
                case 2:
                    return "Заявка закрыта";
                case 3:
                    return "Заявка отменена";
                case 4:
                    return "Заявка просрочена";
                default:
                    return "";
            }
        },
    },
};
</script>
