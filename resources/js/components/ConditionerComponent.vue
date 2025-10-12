<template>
    <div>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button
                class="btn btn-success me-md-2 mb-3"
                type="button"
                @click="showModal('create')"
            >
                Добавить устройство
            </button>
        </div>

        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Статус</th>
                    <th>Системный номер</th>
                    <th>Адрес</th>
                    <th>Серийный номер</th>
                    <th>Дата создания</th>
                    <th>Дата обновления</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="conditioner in conditioners" :key="conditioner.id">
                    <th>{{ conditioner.id }}</th>
                    <td>{{ conditioner.status ? "Active" : "Inactive" }}</td>
                    <td>{{ conditioner.system_id }}</td>
                    <td>{{ conditioner.address }}</td>
                    <td>{{ conditioner.serial_number }}</td>
                    <td>{{ conditioner.created_at }}</td>
                    <td>{{ conditioner.updated_at }}</td>
                    <td>
                        <button
                            class="btn btn-sm btn-primary"
                            @click="showModal('edit', conditioner)"
                        >
                            Редактировать
                        </button>
                        <button
                            class="btn btn-sm"
                            :class="
                                conditioner.status
                                    ? 'btn-danger'
                                    : 'btn-success'
                            "
                            @click="toggleStatus(conditioner)"
                        >
                            {{
                                conditioner.status
                                    ? "Деактивировать"
                                    : "Активировать"
                            }}
                        </button>
                    </td>
                </tr>
            </tbody>
        </table>

        <MDBModal v-model="createModal">
            <MDBModalHeader>
                <MDBModalTitle>Добавление устройства</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="form-group mb-2">
                    <label>Статус</label>
                    <select
                        class="form-control"
                        v-model="newConditioner.status"
                    >
                        <option :value="1">Active</option>
                        <option :value="0">Inactive</option>
                    </select>
                </div>

                <div class="form-group mb-2">
                    <label>Системный номер</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Формат системного номера должен начинаться с RCL и 5 цифр"
                        v-model="newConditioner.system_id"
                    />
                    <small v-if="errors.system_id" class="text-danger">{{
                        errors.system_id[0]
                    }}</small>
                </div>

                <div class="form-group mb-2">
                    <label>Адрес</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Город, улица, дом"
                        v-model="newConditioner.address"
                    />
                    <small v-if="errors.address" class="text-danger">{{
                        errors.address[0]
                    }}</small>
                </div>

                <div class="form-group mb-2">
                    <label>Серийный номер</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="S*********"
                        v-model="newConditioner.serial_number"
                    />
                    <small v-if="errors.serial_number" class="text-danger">{{
                        errors.serial_number[0]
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
                <MDBModalTitle>Редактировать устройство</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <div class="form-group mb-2">
                    <label>Статус</label>
                    <select
                        class="form-control"
                        v-model="currentConditioner.status"
                    >
                        <option :value="1">Active</option>
                        <option :value="0">Inactive</option>
                    </select>
                </div>

                <div class="form-group mb-2">
                    <label>Системный номер</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Формат системного номера должен начинаться с RCL и 5 цифр"
                        v-model="currentConditioner.system_id"
                    />
                    <small v-if="errors.system_id" class="text-danger">{{
                        errors.system_id[0]
                    }}</small>
                </div>

                <div class="form-group mb-2">
                    <label>Адрес</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="Город, улица, дом"
                        v-model="currentConditioner.address"
                    />
                    <small v-if="errors.address" class="text-danger">{{
                        errors.address[0]
                    }}</small>
                </div>

                <div class="form-group mb-2">
                    <label>Серийный номер</label>
                    <input
                        type="text"
                        class="form-control"
                        placeholder="S*********"
                        v-model="currentConditioner.serial_number"
                    />
                    <small v-if="errors.serial_number" class="text-danger">{{
                        errors.serial_number[0]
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
            conditioners: [],
            createModal: false,
            editModal: false,
            errors: {},
            currentConditioner: null,
            newConditioner: {
                status: 1,
                system_id: "",
                address: "",
                serial_number: "",
            },
        };
    },
    mounted() {
        axios.get("/api/conditioners").then((response) => {
            this.conditioners = response.data.conditioners;
        });
    },
    methods: {
        showModal(modal, conditioner = null) {
            this.errors = {};
            if (modal === "create") {
                this.createModal = !this.createModal;
                if (!this.createModal) {
                    this.newConditioner = {
                        status: 1,
                        system_id: "",
                        address: "",
                        serial_number: "",
                    };
                }
            } else if (modal === "edit") {
                this.editModal = !this.editModal;
                if (conditioner) {
                    this.currentConditioner = { ...conditioner }; // копируем, чтобы v-model не портил таблицу
                }
            }
        },

        save(modal) {
            const data =
                modal === "create"
                    ? this.newConditioner
                    : this.currentConditioner;

            // Валидация по ТЗ
            this.errors = {};
            if (!/^RCL[0-9]{5}$/.test(data.system_id))
                this.errors.system_id = [
                    "Формат системного номера должен начинаться с RCL и 5 цифр",
                ];
            if (!data.address) {
                this.errors.address = ["Адрес обязателен"];
            }

            if (!/^S[0-9]{9}$/.test(data.serial_number)) {
                this.errors.serial_number = [
                    "Серийный номер должен начинаться с 'S' и содержать 9 цифр",
                ];
            }

            for (let key in this.errors) {
                if (this.errors[key]) {
                    return;
                }
            }

            if (modal === "create") {
                axios.post("/api/conditioners", data).then((response) => {
                    this.conditioners = response.data.conditioners;
                    this.showModal("create");
                });
            } else {
                axios
                    .put(`/api/conditioners/${data.id}`, data)
                    .then((response) => {
                        this.conditioners = response.data.conditioners;
                        this.showModal("edit");
                    });
            }
        },

        toggleStatus(conditioner) {
            let newStatus = conditioner.status ? 0 : 1;
            axios
                .put(`/api/conditioners/${conditioner.id}`, {
                    ...conditioner,
                    status: newStatus,
                })
                .then(() => {
                    conditioner.status = newStatus;
                });
        },
    },
};
</script>
