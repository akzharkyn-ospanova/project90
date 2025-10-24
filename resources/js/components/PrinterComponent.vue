<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Принтеры</div>
                    <div class="d-grid gap-2 d-md-block mt-3 ms-3">
                        <button type="button" class="btn btn-outline-info btn-sm" @click="showModel('create')">
                            Добавить
                        </button>
                    </div>
                    <div class="card-body">
                        <table class="table align-middle">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>Статус</th>
                                <th>Адрес</th>
                                <th>Серийный номер</th>
                                <th>Системный номер</th>
                                <th>Дата добавления</th>
                                <th>Дата редактирования</th>
                                <th class="text-center">Действия</th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="(printer, key) in printers" :key="key">
                                <th scope="row">{{ printer.id }}</th>
                                <td>
                                    <span v-if="printer.status === 1" class="badge bg-success">Активный</span>
                                    <span v-else class="badge bg-secondary">Неактивный</span>
                                </td>
                                <td>{{ printer.address }}</td>
                                <td>{{ printer.serial_number }}</td>
                                <td>{{ printer.system_id }}</td>
                                <td>{{ printer.created_at }}</td>
                                <td>{{ printer.updated_at }}</td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-center align-items-center gap-2">
                                        <button type="button" class="btn btn-warning btn-sm" @click="showModel('edit', printer)">
                                            Редактировать
                                        </button>

                                        <div class="form-check form-switch m-0">
                                            <input class="form-check-input" type="checkbox" :id="'statusSwitch' + printer.id" :checked="printer.status === 1" @change="toggleStatus(printer)"/>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                            </tbody>
                        </table>

                        <MDBModal id="createModal" v-model="createModal" tabindex="-1">
                            <MDBModalHeader>
                                <MDBModalTitle>Добавить принтер</MDBModalTitle>
                            </MDBModalHeader>
                            <MDBModalBody>
                                <form>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" :checked="newPrinter.status === 1" @change="newPrinter.status = $event.target.checked ? 1 : 0"/>
                                        <label class="form-check-label" for="flexSwitchCheckChecked">
                                            {{ newPrinter.status === 1 ? "Активный" : "Неактивный" }}
                                        </label>
                                    </div>
                                    <div class="mb-3">
                                        <label for="createInputAddress" class="form-label">Адрес</label>
                                        <input type="text" class="form-control" id="createInputAddress" placeholder="Введите адрес (от 5 до 30 символов)" v-model="newPrinter.address"/>
                                        <div v-if="errors.address" class="text-danger mt-1">
                                            {{ errors.address[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="createInputSerialNumber" class="form-label">Серийный номер</label>
                                        <input type="text" class="form-control" id="createInputSerialNumber" placeholder="Например: S123456789" v-model="newPrinter.serial_number"/>
                                        <div v-if="errors.serial_number" class="text-danger mt-1">
                                            {{ errors.serial_number[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="createInputSystemNumber" class="form-label">Системный номер</label>
                                        <input type="text" class="form-control" id="createInputSystemNumber" placeholder="Например: RCL12345" v-model="newPrinter.system_id"/>
                                        <div v-if="errors.system_id" class="text-danger mt-1">
                                            {{ errors.system_id[0] }}
                                        </div>
                                    </div>
                                </form>
                            </MDBModalBody>
                            <MDBModalFooter>
                                <MDBBtn color="secondary" @click="showModel('create')">Закрыть</MDBBtn>
                                <MDBBtn color="primary" @click="save('create')">Сохранить</MDBBtn>
                            </MDBModalFooter>
                        </MDBModal>

                        <MDBModal id="editModal" v-model="editModal" tabindex="-1">
                            <MDBModalHeader>
                                <MDBModalTitle>Изменить принтер</MDBModalTitle>
                            </MDBModalHeader>
                            <MDBModalBody>
                                <form>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="SwitchCheckChecked" :checked="currentPrinter.status === 1" @change="currentPrinter.status = $event.target.checked ? 1 : 0"/>
                                        <label class="form-check-label" for="SwitchCheckChecked">
                                            {{ currentPrinter.status === 1 ? "Активный" : "Неактивный" }}
                                        </label>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editInputAddress" class="form-label">Адрес</label>
                                        <input type="text" class="form-control" id="editInputAddress" placeholder="Введите адрес (от 5 до 30 символов)" v-model="currentPrinter.address"/>
                                        <div v-if="errors.address" class="text-danger mt-1">
                                            {{ errors.address[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editInputSerialNumber" class="form-label">Серийный номер</label>
                                        <input type="text" class="form-control" id="editInputSerialNumber" placeholder="Например: S123456789" v-model="currentPrinter.serial_number"/>
                                        <div v-if="errors.serial_number" class="text-danger mt-1">
                                            {{ errors.serial_number[0] }}
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="editInputSystemNumber" class="form-label">Системный номер</label>
                                        <input type="text" class="form-control" id="editInputSystemNumber" placeholder="Например: RCL12345" v-model="currentPrinter.system_id"/>
                                        <div v-if="errors.system_id" class="text-danger mt-1">
                                            {{ errors.system_id[0] }}
                                        </div>
                                    </div>
                                </form>
                            </MDBModalBody>
                            <MDBModalFooter>
                                <MDBBtn color="secondary" @click="showModel('edit')">Закрыть</MDBBtn>
                                <MDBBtn color="primary" @click="save('edit')">Сохранить</MDBBtn>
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
            printers: [],
            createModal: false,
            editModal: false,
            errors: {},
            newPrinter: {
                status: 0,
                address: "",
                serial_number: "",
                system_id: "",
            },
            currentPrinter: {
                status: 0,
                address: "",
                serial_number: "",
                system_id: "",
            },
        };
    },
    beforeMount() {
        this.loadPrinters();
    },
    methods: {
        loadPrinters() {
            axios
                .get("/api/all")
                .then((response) => {
                    this.printers = response.data.printers;
                })
                .catch((error) => console.log(error));
        },
        showModel(modal, printer = null) {
            this.errors = {};
            if (modal === "create") {
                this.createModal = !this.createModal;
                this.newPrinter = { status: 0, address: "", serial_number: "", system_id: "" };
            } else {
                if (printer) this.currentPrinter = { ...printer };
                this.editModal = !this.editModal;
            }
        },
        save(modal) {
            this.errors = {};
            const data = modal === "create" ? this.newPrinter : this.currentPrinter;
            const url = modal === "create" ? "/api/create" : "/api/edit";
            const method = modal === "create" ? "post" : "patch";

            axios[method](url, data)
                .then((response) => {
                    this.printers = response.data.printers;
                    if (modal === "create") this.createModal = false;
                    else this.editModal = false;
                })
                .catch((error) => {
                    if (error.response && error.response.status === 422) {
                        this.errors = error.response.data.errors;
                    } else console.log(error);
                });
        },
        toggleStatus(printer) {
            const updatedPrinter = {
                ...printer,
                status: printer.status === 1 ? 0 : 1,
            };

            axios
                .patch("/api/edit", updatedPrinter)
                .then((response) => {
                    this.printers = response.data.printers;
                })
                .catch((error) => {
                    console.log(error);
                });
        },
    },
};
</script>
