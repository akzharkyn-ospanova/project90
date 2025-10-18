<template>
  <div class="container">

    <body>
      <h3 style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <b>Система заявок по починке телефонов</b>
      </h3>
    </body>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
      <button class="btn btn-secondary" @click="showModal('create')" type="button">Создать заявку
        <i class="fa-solid fa-plus"></i></button>
    </div>

    <table class="table table-hover">
      <thead class="text-center">
        <th scope="col">Номер</th>
        <th scope="col">Статус</th>
        <th scope="col">Системный номер</th>
        <th scope="col">Адрес</th>
        <th scope="col">Серийный номер</th>
        <th scope="col">Дата добавления устройства</th>
        <th scope="col">Дата редактирования устройства </th>
        <th scope="col">Действия </th>
      </thead>
      <tbody class="text-center">
        <tr v-for="phone in phones" :key="phone.id">
          <th scope="row">{{ phone.id }}</th>
          <td :style="{ color: phone.status ? 'green' : 'red' }">
            {{ phone.status ? 'Активен' : 'Неактивен' }} </td>
          <td>{{ phone.system_id }}</td>
          <td>{{ phone.address }}</td>
          <td>{{ phone.serial_number }}</td>
          <td>{{ phone.created_at }}</td>
          <td>{{ phone.updated_at }}</td>

          <div class="btn-group" role="group" aria-label="Basic example">
            <button type="button" class="btn btn-outline-warning btn" @click="showModal('update', phone)">Редактировать
              <i class="fa-solid fa-file-pen"></i>
            </button>
          </div>
          <div class="btn-group" role="group" aria-label="Basic example">
            <button type="button" class="btn btn-outline-success btn" v-if="phone.status === 0"
              @click="activate(phone)">Активировать
              <i class="fa-solid fa-check" style="color: #3f9d56;"></i></button>
          </div>
          <div class="btn-group" role="group" aria-label="Basic example">
            <button type="button" class="btn btn-outline-danger btn" v-if="phone.status === 1"
              @click="deactivate(phone)">Деактивировать
              <i class="fa-solid fa-xmark" style="color: #e20303;"></i></button>
          </div>
        </tr>
      </tbody>
    </table>

    <MDBModal id="createModal" tabindex="-1" labelledby="createModalLabel" v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle id="createModalLabel"> Необходимо указать следующие данные: </MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>

        <div v-if="errors" class="alert" style="color:red">
          <b> Проверьте корректность введённых данных: </b>
          <i class="fa-solid fa-arrow-turn-down" style="color: #ed1212;"></i>
        </div>

        <form>
          <div class="mb-3">
            <label for="createStatus" class="form-label">Статус</label>
            <select class="form-select" v-model="newPhone.status">
              <option value="" style="color:red">Выберите статус:</option>
              <option value="1">Активен</option>
              <option value="0">Неактивен</option>
            </select>
            <div v-if="errors && errors.status" class="alert alert-danger">
              <span v-for="rules in errors.status" :key="keyError">{{ rules }}</span>
            </div>
            <div id="createTitleHelp" class="form-text">Выберите статус заявки.</div>
          </div>

          <div class="mb-3">
            <label for="createSystemId" class="form-label">Системный номер</label>
            <input type="text" class="form-control" id="createSystemId" aria-describedby="createSystemIdHelp"
              placeholder="RCL*****" v-model="newPhone.system_id">
            <div id="createTitleHelp" class="form-text">Формат системного номера должен начинаться с латинских букв
              (RCL), далее 5 цифр (0-9).</div>
            <div v-if="errors && errors.system_id" class="alert alert-danger">
              <span v-for="rules in errors.system_id" :key="keyError">{{ rules }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label for="createAddress" class="form-label">Адрес</label>
            <input type="text" class="form-control" id="createAddress" aria-describedby="createAddressHelp"
              placeholder="Введите адрес..." v-model="newPhone.address">
            <div id="createTitleHelp" class="form-text">Укажите адрес проживания в формате (Город, улица, № дома).</div>
            <div v-if="errors && errors.address" class="alert alert-danger">
              <span v-for="rules in errors.address" :key="keyError">{{ rules }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label for="createSerialNumber" class="form-label">Серийный номер</label>
            <input type="text" class="form-control" id="createSerialNumber" aria-describedby="createSerialNumberHelp"
              placeholder="S*********" v-model="newPhone.serial_number">
            <div id="createTitleHelp" class="form-text"> Формат серийного номера должен начинаться с латинской буквы
              (S), далее 9 цифр (0-9).</div>
            <div v-if="errors && errors.serial_number" class="alert alert-danger">
              <span v-for="rules in errors.serial_number" :key="keyError">{{ rules }}</span>
            </div>
          </div>
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('create')">Закрыть</MDBBtn>
        <MDBBtn color="success" @click="save('create')">Создать</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <MDBModal id="editModal" tabindex="-1" labelledby="editModalLabel" v-model="editModal">
      <MDBModalHeader>
        <MDBModalTitle id="editModalLabel"> Редактирование данных </MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>

        <div v-if="errors" class="alert" style="color:red">
          <b> Проверьте корректность введённых данных: </b>
          <i class="fa-solid fa-arrow-turn-down" style="color: #ed1212;"></i>
        </div>

        <form>
          <div class="mb-3">
            <label for="editStatus" class="form-label">Статус</label>
            <select class="form-select" v-model="currentPhone.status">
              <option selected value="" style="color:red">Выберите статус:</option>
              <option value="1">Активен</option>
              <option value="0">Неактивен</option>
            </select>
            <div v-if="errors && errors.status" class="alert alert-danger">
              <span v-for="rules in errors.status" :key="keyError">{{ rules }}</span>
            </div>
            <div id="createTitleHelp" class="form-text">Выберите статус заявки.</div>
          </div>

          <div class="mb-3">
            <label for="editSystemId" class="form-label">Системный номер</label>
            <input type="text" class="form-control" id="editSystemId" aria-describedby="editSystemIdHelp"
              placeholder="Редактировать системный номер..." v-model="currentPhone.system_id">
            <div id="editTitleHelp" class="form-text">Формат системного номера должен начинаться с латинских букв
              (RCL), далее 5 цифр (0-9).</div>
            <div v-if="errors && errors.system_id" class="alert alert-danger">
              <span v-for="rules in errors.system_id" :key="keyError">{{ rules }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label for="editAddress" class="form-label">Адрес</label>
            <input type="text" class="form-control" id="editAddress" aria-describedby="editAddressHelp"
              placeholder="Редактировать адрес..." v-model="currentPhone.address">
            <div id="createTitleHelp" class="form-text">Укажите адрес проживания в формате (Город, улица, № дома).</div>
            <div v-if="errors && errors.address" class="alert alert-danger">
              <span v-for="rules in errors.address" :key="keyError">{{ rules }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label for="editSerialNumber" class="form-label">Серийный номер</label>
            <input type="text" class="form-control" id="editSerialNumber" aria-describedby="editSerialNumberHelp"
              placeholder="Редактировать серийный номер..." v-model="currentPhone.serial_number">
            <div id="editTitleHelp" class="form-text">Формат серийного номера должен начинаться с латинской буквы
              (S), далее 9 цифр (0-9).</div>
            <div v-if="errors && errors.serial_number" class="alert alert-danger">
              <span v-for="rules in errors.serial_number" :key="keyError">{{ rules }}</span>
            </div>
          </div>
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('update')">Закрыть</MDBBtn>
        <MDBBtn color="warning" @click="save('update')">Сохранить изменения</MDBBtn>
      </MDBModalFooter>
    </MDBModal>
  </div>
</template>

<script>

import axios from 'axios';
import {
  MDBModal,
  MDBModalHeader,
  MDBModalTitle,
  MDBModalBody,
  MDBModalFooter,
  MDBBtn,
} from 'mdb-vue-ui-kit';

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
      phones: [],
      createModal: false,
      editModal: false,
      currentPhone: null,
      keyError: false,
      errors: null,
      newPhone: {
        status: null,
        system_id: null,
        address: null,
        serial_number: null,
      },
      phone: {
        status: null,
        system_id: null,
        address: null,
        serial_number: null,
      }
    };
  },

  mounted() {
    let vue = this;
    axios.get("/api/phones")
      .then(function (response) {
        console.log(response, 'Ответ на запрос, массив телефонов');
        vue.phones = response.data.phones;
      })
      .catch(function (error) {
        console.log('Ошибка запроса данных о телефонах')
      });
  },

  methods: {
    showModal: function (modal, phone = null) {
      if (modal === 'create') {
        this.createModal = !this.createModal;
        this.errors = null;
      } else if (modal === 'update') {
        if (phone !== null) {
          this.currentPhone = phone;
        }
        this.editModal = !this.editModal;
      }
    },

    save: function (modal) {
      let vue = this;
      if (modal === 'create') {
        axios.post("/api/phones", this.newPhone)
          .then(function (response) {
            vue.phones = response.data.phones;
            vue.showModal(modal);
            vue.newPhone = {
              status: null,
              system_id: null,
              address: null,
              serial_number: null,
            };
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            } else {
              console.log('Ошибка при создании заявки:', error);
            }
          });
      }
      else if (modal == 'update') {
        axios.patch("/api/phones/" + this.currentPhone.id, this.currentPhone)
          .then(function (response) {
            vue.phones = response.data.phones;
            vue.showModal(modal);
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            } else {
              console.log('Ошибка при редактировании заявки:', error);
            }
          });
      }
    },
    activate: function (phone) {
      let vue = this;
      axios.post('/api/phones/activate', phone)
        .then(function (response) {
          phone.status = response.data.status;
          console.log(response.data);
        })
        .catch(function (error) {
          console.log('Ошибка активации', error);
        });
    },
    deactivate: function (phone) {
      let vue = this;
      axios.post('/api/phones/deactivate', phone)
        .then(function (response) {
          phone.status = response.data.status;
          console.log(response.data);
        })
        .catch(function (error) {
          console.log('Ошибка деактивации', error);
        });
    },
  },
}
</script>
