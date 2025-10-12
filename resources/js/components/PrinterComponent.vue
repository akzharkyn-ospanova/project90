<template>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Принтеры</div>
                    <div class="d-grid gap-2 d-md-block mt-3 ms-3">
                        <button type="button" class="btn btn-outline-info btn-sm" @click="showModel('create')">Добавить</button>
                    </div>
                    <div class="card-body">
                        <table class="table">
                            <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Статус</th>
                                <th scope="col">Адрес</th>
                                <th scope="col">Серийный номер</th>
                                <th scope="col">Системный номер</th>
                                <th scope="col">Дата добавления</th>
                                <th scope="col">Дата редактирования</th>
                                <th scope="col"></th>
                            </tr>
                            </thead>
                            <tbody>
                            <tr v-for="(printer, key) in printers" :key="key">
                                <th scope="row">{{ printer.id }}</th>
                                <td>
                                    <span v-if="printer.status === 1" class="badge bg-success">Активный</span>
                                    <span v-else class="badge bg-secondary">Неактивный</span>
                                </td>
                                <td> {{ printer.address }} </td>
                                <td> {{ printer.serial_number }} </td>
                                <td> {{ printer.system_id }} </td>
                                <td> {{ printer.created_at }} </td>
                                <td> {{ printer.updated_at }} </td>
                                <td> <button type="button" class="btn btn-warning" @click="showModel('edit', printer)"> <i class="fa-regular fa-pen-to-square"></i> </button> </td>
                            </tr>
                            </tbody>
                        </table>


                        <MDBModal id="createModal" tabindex="-1" labelledby="createModalLabel" v-model="createModal">
                            <MDBModalHeader>
                                <MDBModalTitle id="createModalLabel"> Добавить принтер </MDBModalTitle>
                            </MDBModalHeader>
                            <MDBModalBody>
                                <form>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="flexSwitchCheckChecked" :checked="newPrinter.status === 1" @change="newPrinter.status = $event.target.checked ? 1 : 0">
                                        <label class="form-check-label" for="flexSwitchCheckChecked">
                                            {{ newPrinter.status === 1 ? 'Активный' : 'Неактивный' }}
                                        </label>
                                    </div>

                                    <div class="mb-3">
                                        <label for="createInputAddress" class="form-label">Адрес</label>
                                        <input type="text" class="form-control" id="createInputEmail1" aria-describedby="addressHelp" placeholder="Введите адрес" v-model="newPrinter.address">
                                    </div>
                                    <div class="mb-3">
                                        <label for="createInputSerialNumber" class="form-label">Серийный номер</label>
                                        <input type="text" class="form-control" id="createInputSerialNumber" aria-describedby="serialNumberHelp" placeholder="Введите серийный номер" v-model="newPrinter.serial_number">
                                    </div>
                                    <div class="mb-3">
                                        <label for="createInputSystemNumber" class="form-label">Системный номер</label>
                                        <input type="text" class="form-control" id="createInputSystemNumber" aria-describedby="systemNumberHelp" placeholder="Введите системный номер" v-model="newPrinter.system_id">
                                    </div>


                                </form>
                            </MDBModalBody>
                            <MDBModalFooter>
                                <MDBBtn color="secondary" @click="showModel('create')">Закрыть</MDBBtn>
                                <MDBBtn color="primary " @click="save('create')">Cохранить</MDBBtn>
                            </MDBModalFooter>
                        </MDBModal>

                        <MDBModal id="editModal" tabindex="-1" labelledby="editModalLabel" v-model="editModal">
                            <MDBModalHeader>
                                <MDBModalTitle id="createModalLabel"> Изменить принтер </MDBModalTitle>
                            </MDBModalHeader>
                            <MDBModalBody>
                                <form>
                                    <div class="form-check form-switch mb-3">
                                        <input class="form-check-input" type="checkbox" id="SwitchCheckChecked" :checked="currentPrinter.status === 1" @change="currentPrinter.status = $event.target.checked ? 1 : 0">
                                        <label class="form-check-label" for="SwitchCheckChecked">
                                            {{ currentPrinter.status === 1 ? 'Активный' : 'Неактивный' }}
                                        </label>
                                    </div>

                                    <div class="mb-3">
                                        <label for="createInputAddress" class="form-label">Адрес</label>
                                        <input type="text" class="form-control" id="createInputEmail1" aria-describedby="addressHelp" placeholder="Введите адрес" v-model="currentPrinter.address">
                                    </div>
                                    <div class="mb-3">
                                        <label for="createInputSerialNumber" class="form-label">Серийный номер</label>
                                        <input type="text" class="form-control" id="createInputSerialNumber" aria-describedby="serialNumberHelp" placeholder="Введите серийный номер" v-model="currentPrinter.serial_number">
                                    </div>
                                    <div class="mb-3">
                                        <label for="createInputSystemNumber" class="form-label">Системный номер</label>
                                        <input type="text" class="form-control" id="createInputSystemNumber" aria-describedby="systemNumberHelp" placeholder="Введите системный номер" v-model="currentPrinter.system_id">
                                    </div>


                                </form>
                            </MDBModalBody>
                            <MDBModalFooter>
                                <MDBBtn color="secondary" @click="showModel('edit')">Закрыть</MDBBtn>
                                <MDBBtn color="primary " @click="save('edit')">Cохранить</MDBBtn>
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
} from 'mdb-vue-ui-kit';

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
            isActive: true,
            createModal: false,
            editModal: false,
            newPrinter: {
                status: 0,
                address: null,
                serial_number: null,
                system_id: null
            },
            currentPrinter: null
        }
    },
    beforeMount() {
        let vue = this;
        axios.get("/api/all")
            .then(function (response) {
                vue.printers = response.data.printers;
            })
            .catch(function (error) {
                console.log(error);
            })
    },
    mounted() {
        console.log('Component mounted.')
    },
    methods: {
        showModel: function (modal, printer = null) {
            if (modal == 'create') {
                this.createModal = !this.createModal;
                this.newPrinter = { status: 0, address: '', serial_number: '', system_id: '' };
            } else {
                if (printer != null) {
                    this.currentPrinter = { ...printer, id: printer.id };
                }
                this.editModal = !this.editModal;
            }

        },
        save: function (modal) {
            let data;
            if (modal === 'create') {
                data = this.newPrinter;
            } else {
                data = this.currentPrinter;
            }

            if (!data.address || !data.serial_number || !data.system_id) {
                alert('Заполните все поля!');
                return;
            }

            if (data.serial_number.length !== 10) {
                alert('Серийный номер должен содержать ровно 10 символов');
                return;
            }

            if (!/^\d{8}$/.test(data.system_id)) {
                alert('Системный номер должен быть ровно 8 цифр');
                return;
            }

            let vue = this;
            if (modal == 'create') {
                axios.post("/api/create", this.newPrinter)
                    .then(function (response) {
                        vue.printers = response.data.printers;
                        vue.showModel('create')
                    })
                    .catch(function (error) {
                        console.log(error);
                    })

            } else {
                axios.patch("/api/edit", this.currentPrinter)
                    .then( function (response) {
                        vue.printers = response.data.printers;
                        vue.showModel('edit');
                    })
                    .catch(function (error) {
                        console.log(error);
                    })

            }
        }

    }

}
</script>
