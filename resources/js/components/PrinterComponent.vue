<template>
  <div class="container">
    <h3 style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
      <b>Справочник принтеров</b>
    </h3>

    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
      <button class="btn btn-secondary" @click="showModel('create')" type="button">
        Создать заявку
      </button>
    </div>

    <table class="table table-hover text-center align-middle">
      <thead>
        <tr>
          <th scope="col">#</th>
          <th scope="col">Статус</th>
          <th scope="col">Системный номер</th>
          <th scope="col">Адрес</th>
          <th scope="col">Серийный номер</th>
          <th scope="col">Дата добавления</th>
          <th scope="col">Дата редактирования</th>
          <th scope="col">Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(printer, key) in printers" :key="key">
          <th scope="row">{{ printer.id }}</th>
          <td :style="{ color: printer.status === 1 ? 'green' : 'red' }">
            {{ printer.status === 1 ? 'Активен' : 'Неактивен' }}
          </td>
          <td>{{ printer.system_id }}</td>
          <td>{{ printer.address }}</td>
          <td>{{ printer.serial_number }}</td>
          <td>{{ printer.created_at }}</td>
          <td>{{ printer.updated_at }}</td>
          <td>
            <div class="btn-group" role="group">
              <button type="button" class="btn btn-warning btn-sm me-2" @click="showModel('edit', printer)">
                Редактировать
              </button>
            </div>
            <div class="btn-group" role="group">
              <button type="button" class="btn btn-success btn-sm me-2" v-if="printer.status === 0"
                @click="toggleStatus(printer)">
                Активировать
              </button>
              <button type="button" class="btn btn-danger btn-sm" v-if="printer.status === 1"
                @click="toggleStatus(printer)">
                Деактивировать
              </button>
            </div>
          </td>
        </tr>
      </tbody>
    </table>

    <MDBModal id="createModal" tabindex="-1" labelledby="createModalLabel" v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle id="createModalLabel">Необходимо указать следующие данные:</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>

        <form>
          <div class="mb-3">
            <label class="form-label">Статус</label>
            <select class="form-select" v-model="newPrinter.status">
              <option value="2" style="color:red"></option>
              <option value="1">Активен</option>
              <option value="0">Неактивен</option>
            </select>
            <div class="form-text">Выберите статус заявки.</div>
            <div v-if="errors.status" class="alert alert-danger">
              <span v-for="msg in errors.status" :key="msg">{{ msg }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Системный номер</label>
            <input type="text" class="form-control" placeholder="RCL*****" v-model="newPrinter.system_id" />
            <div class="form-text">Формат: RCL + 5 цифр (итого 8 символов).</div>
            <div v-if="errors.system_id" class="alert alert-danger">
              <span v-for="msg in errors.system_id" :key="msg">{{ msg }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Адрес</label>
            <input type="text" class="form-control" placeholder="Введите адрес..." v-model="newPrinter.address" />
            <div class="form-text">Укажите адрес проживания в формате (Город, улица, № дома).</div>
            <div v-if="errors.address" class="alert alert-danger">
              <span v-for="msg in errors.address" :key="msg">{{ msg }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Серийный номер</label>
            <input type="text" class="form-control" placeholder="S*********" v-model="newPrinter.serial_number" />
            <div class="form-text">Формат: S + 9 цифр (итого 10 символов).</div>
            <div v-if="errors.serial_number" class="alert alert-danger">
              <span v-for="msg in errors.serial_number" :key="msg">{{ msg }}</span>
            </div>
          </div>

        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModel('create')">Закрыть</MDBBtn>
        <MDBBtn color="success" @click="save('create')">Создать</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <MDBModal id="editModal" tabindex="-1" labelledby="editModalLabel" v-model="editModal">
      <MDBModalHeader>
        <MDBModalTitle id="editModalLabel">Редактирование данных </MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>

        <form>
          <div class="mb-3">
            <label class="form-label">Статус</label>
            <select class="form-select" v-model="currentPrinter.status">
              <option value="1">Активен</option>
              <option value="0">Неактивен</option>
            </select>
            <div class="form-text">Введите статус заявки.</div>
            <div v-if="errors.status" class="alert alert-danger">
              <span v-for="msg in errors.status" :key="msg">{{ msg }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Системный номер</label>
            <input type="text" class="form-control" placeholder="Редактировать системный номер..." v-model="currentPrinter.system_id" />
            <div class="form-text">Формат: RCL + 5 цифр (итого 8 символов).</div>
            <div v-if="errors.system_id" class="alert alert-danger">
              <span v-for="msg in errors.system_id" :key="msg">{{ msg }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Адрес</label>
            <input type="text" class="form-control" placeholder="Редактировать адрес..." v-model="currentPrinter.address" />
            <div class="form-text">Укажите адрес проживания в формате (Город, улица, № дома).</div>
            <div v-if="errors.address" class="alert alert-danger">
              <span v-for="msg in errors.address" :key="msg">{{ msg }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Серийный номер</label>
            <input type="text" class="form-control" placeholder="Редактировать серийный номер..." v-model="currentPrinter.serial_number" />
            <div class="form-text">Формат: S + 9 цифр (итого 10 символов).</div>
            <div v-if="errors.serial_number" class="alert alert-danger">
              <span v-for="msg in errors.serial_number" :key="msg">{{ msg }}</span>
            </div>
          </div>

          
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModel('edit')">Закрыть</MDBBtn>
        <MDBBtn color="warning" @click="save('edit')">Сохранить изменения</MDBBtn>
      </MDBModalFooter>
    </MDBModal>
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
        id: null,
        status: 2,
        address: "",
        serial_number: "",
        system_id: "",
      },
    };
  },
  mounted() {
    this.loadPrinters();
  },
  methods: {
    loadPrinters() {
      axios.get("/api/printers")
        .then((response) => {
          this.printers = response.data.printers;
        })
        .catch((error) => console.log(error));
    },
    showModel(modal, printer = null) {
      this.errors = {};
      if (modal === "create") {
        this.createModal = !this.createModal;
        this.newPrinter = { status: "", address: "", serial_number: "", system_id: "" };
      } else if (modal === "edit") {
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
          modal === "create" ? (this.createModal = false) : (this.editModal = false);
        })
        .catch((error) => {
          if (error.response?.status === 422)
            this.errors = error.response.data.errors || {};
        });
    },
    toggleStatus(printer) {
      const updatedPrinter = { ...printer, status: printer.status === 1 ? 0 : 1 };
      axios.patch("/api/edit", updatedPrinter)
        .then((response) => {
          this.printers = response.data.printers;
        })
        .catch((error) => console.log(error));
    },
  },
};
</script>
