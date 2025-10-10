<template>
    <div>
        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button
                class="btn btn-success me-md-2 mb-3"
                type="button"
                @click="showModal('create')"
            >
                <i class="fa-solid fa-plus"></i> Создать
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
                <tr v-for="device in devices" :key="device.id">
                    <th>{{ device.id }}</th>
                    <td>{{ device.status ? "Active" : "Inactive" }}</td>
                    <td>{{ device.system_id }}</td>
                    <td>{{ device.address }}</td>
                    <td>{{ device.serial_number }}</td>
                    <td>{{ device.created_at }}</td>
                    <td>{{ device.updated_at }}</td>
                    <td>
                        <div class="btn-group" role="group">
                            <button
                                type="button"
                                class="btn btn-sm btn-primary"
                                @click="showModal('edit', device)"
                            >
                                <i class="fa-solid fa-pen-to-square"></i>
                                Редактировать
                            </button>
                            <button
                                type="button"
                                class="btn btn-sm btn-danger"
                                @click="showModal('deactivate', device)"
                            >
                                <i class="fa-solid fa-toggle-off"></i>
                                Деактивировать
                            </button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <!-- Create Modal -->
        <MDBModal v-model="createModal">
            <MDBModalHeader>
                <MDBModalTitle>Добавление устройства</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <form>
                    <div class="form-group">
                        <label>Статус</label>
                        <select
                            class="form-control"
                            v-model.number="newDevice.status"
                        >
                            <option :value="1">Active</option>
                            <option :value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Системный номер</label>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Формат должен состоять из 5 цифр"
                            v-model="newDevice.system_id"
                        />
                    </div>
                    <div class="form-group">
                        <label>Адрес</label>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Город, улица, дом"
                            v-model="newDevice.address"
                        />
                    </div>
                    <div class="form-group">
                        <label>Серийный номер</label>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="S***"
                            v-model="newDevice.serial_number"
                        />
                    </div>
                </form>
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

        <!-- Edit Modal -->
        <MDBModal v-model="editModal">
            <MDBModalHeader>
                <MDBModalTitle>Редактировать устройство</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <form>
                    <div class="form-group">
                        <label>Статус</label>
                        <select
                            class="form-control"
                            v-model.number="currentDevice.status"
                        >
                            <option :value="1">Active</option>
                            <option :value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Системный номер</label>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Формат должен состоять из 5 цифр"
                            v-model="currentDevice.system_id"
                        />
                    </div>
                    <div class="form-group">
                        <label>Адрес</label>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="Город, улица, дом"
                            v-model="currentDevice.address"
                        />
                    </div>
                    <div class="form-group">
                        <label>Серийный номер</label>
                        <input
                            type="text"
                            class="form-control"
                            placeholder="S***"
                            v-model="currentDevice.serial_number"
                        />
                    </div>
                </form>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('edit')"
                    >Закрыть</MDBBtn
                >
                <MDBBtn color="primary" @click="save('edit')">Сохранить</MDBBtn>
            </MDBModalFooter>
        </MDBModal>

        <!-- Deactivate Modal -->
        <MDBModal v-model="deactivateModal">
            <MDBModalHeader>
                <MDBModalTitle>Деактивировать устройство</MDBModalTitle>
            </MDBModalHeader>
            <MDBModalBody>
                <p>Вы действительно хотите деактивировать это устройство?</p>
                <ul>
                    <li>
                        <b>Системный номер:</b> {{ currentDevice?.system_id }}
                    </li>
                    <li><b>Адрес:</b> {{ currentDevice?.address }}</li>
                    <li>
                        <b>Серийный номер:</b>
                        {{ currentDevice?.serial_number }}
                    </li>
                    <li>
                        <b>Статус:</b>
                        {{ currentDevice?.status ? "Active" : "Inactive" }}
                    </li>
                </ul>
            </MDBModalBody>
            <MDBModalFooter>
                <MDBBtn color="secondary" @click="showModal('deactivate')"
                    >Отмена</MDBBtn
                >
                <MDBBtn color="danger" @click="save('deactivate')"
                    >Деактивировать</MDBBtn
                >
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
            devices: [],
            createModal: false,
            editModal: false,
            deactivateModal: false,
            currentDevice: null,
            newDevice: {
                status: 1,
                system_id: "",
                address: "",
                serial_number: "",
            },
        };
    },
    mounted() {
        this.getDevices();
    },
    methods: {
        getDevices() {
            let vue = this;
            axios.get("/api/all").then(function (response) {
                vue.devices = response.data.devices;
            });
        },
        showModal(modal, device = null) {
            if (modal == "create") {
                this.createModal = !this.createModal;
            } else if (modal == "edit") {
                this.editModal = !this.editModal;
                if (device != null) {
                    this.currentDevice = { ...device };
                }
            } else if (modal == "deactivate") {
                this.deactivateModal = !this.deactivateModal;
                if (device != null) {
                    this.currentDevice = { ...device };
                }
            }
        },
        save(modal) {
            let vue = this;
            if (modal == "create") {
                axios
                    .post("/api/create", this.newDevice)
                    .then(function (response) {
                        vue.devices = response.data.devices;
                        vue.showModal(modal);
                        vue.newDevice = {
                            status: 1,
                            system_id: null,
                            address: null,
                            serial_number: null,
                        };
                    });
            } else if (modal == "edit") {
                axios
                    .post("/api/update", this.currentDevice)
                    .then(function (response) {
                        vue.devices = response.data.devices;
                        vue.showModal(modal);
                    });
            } else if (modal == "deactivate") {
                axios
                    .post("/api/deactivate", this.currentDevice)
                    .then(function (response) {
                        vue.devices = response.data.devices;
                        vue.showModal(modal);
                    });
            }
        },
    },
};
</script>
