<template>
  <div class="container">

    <body>
      <h3 style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <b>Справочник заявок</b>
      </h3>
    </body>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
      <button class="btn btn-secondary" @click="showModal('create')" type="button">Добавить заявку
      </button>
    </div>

    <table class="table table-hover">
      <thead class="text-center">
        <th scope="col">Номер заявки</th>
        <th scope="col">Системный номер устройства</th>
        <th scope="col">Название поломки</th>
        <th scope="col">Название решения</th>
        <th scope="col">Статус</th>
        <th scope="col">Дата просрочки</th>
        <th scope="col">Дата добавления</th>
        <th scope="col">Дата редактирования</th>
        <th scope="col">Действия</th>
      </thead>
      <tbody class="text-center">
        <tr v-for="request in requests" :key="request.id">
          <th scope="row">{{ request.id }}</th>
          <td>{{ request.phones.system_id }}</td>
          <td>{{ request.problems.title }}</td>
          <td>{{ request.solutions ? request.solutions.title : 'Не указано' }}</td>
          <td :class="{
            'text-warning': request.status === 0,
            'text-success': request.status === 1,
            'text-primary': request.status === 2,
            'text-danger': request.status === 3,
            'text-secondary': request.status === 4
          }">{{ statusPhone(request.status) }}</td>
          <td>{{ request.expires_at }}</td>
          <td>{{ request.created_at }}</td>
          <td>{{ request.updated_at }}</td>

          <div class="btn-group" role="group" aria-label="Basic example">
            <button v-if="request.status === 0" @click="showModal('update', request)"
              class="btn btn-warning btn btn-sm"> Редактировать</button>

            <button v-if="request.status === 0" @click="atWork(request.id)" class="btn btn-primary btn-sm">
              Взять в работу</button>

            <button v-if="request.status === 0 || request.status === 1" @click="showModal('cancel', request)"
              class="btn btn-danger btn-sm">Отменить заявку </button>

            <button v-if="request.status === 1" @click="showModal('closed', request)"
              class="btn btn-success btn-sm">Закрыть заявку</button>
          </div>
        </tr>
      </tbody>
    </table>

    <MDBModal id="createModal" tabindex="-1" labelledby="createModalLabel" v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle id="createModalLabel">Необходимо указать следующие данные:</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div v-if="errors" class="alert" style="color:red">
          <b>Проверьте корректность введённых данных:</b>
          <i class="fa-solid fa-arrow-turn-down" style="color: #ed1212;"></i>
        </div>

        <form>
          <div class="mb-3">
            <label for="createPhone" class="form-label">Телефон</label>
            <select class="form-select" v-model="newRequest.phone_id">
              <option value="" style="color:red">Выберите телефон:</option>
              <option v-for="phone in phones" :value="phone.id" :key="phone.id">{{ phone.system_id }}</option>
            </select>
            <div v-if="errors && errors.phone_id" class="alert alert-danger">
              <span v-for="rule in errors.phone_id" :key="rule">{{ rule }}</span>
            </div>
            <div id="createPhoneHelp" class="form-text">Выберите телефон.</div>
          </div>

          <div class="mb-3">
            <label for="createProblem" class="form-label">Поломка</label>
            <select class="form-select" v-model="newRequest.problem_id">
              <option value="" style="color:red">Выберите поломку:</option>
              <option v-for="problem in problems" :value="problem.id" :key="problem.id">{{ problem.title }}</option>
            </select>
            <div v-if="errors && errors.problem_id" class="alert alert-danger">
              <span v-for="rule in errors.problem_id" :key="rule">{{ rule }}</span>
            </div>
            <div id="createProblemHelp" class="form-text">Выберите поломку.</div>
          </div>
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('create')">Закрыть</MDBBtn>
        <MDBBtn color="success" @click="save('create')">Создать</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <MDBModal id="updateModal" tabindex="-1" labelledby="updateModalLabel" v-model="updateModal">
      <MDBModalHeader>
        <MDBModalTitle id="updateModalLabel">Редактирование данных</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div v-if="errors" class="alert" style="color:red">
          <b>Проверьте корректность введённых данных:</b>
          <i class="fa-solid fa-arrow-turn-down" style="color: #ed1212;"></i>
        </div>

        <form>
          <div class="mb-3">
            <label for="updatePhone" class="form-label">Телефон</label>
            <select class="form-select" v-model="currentRequest.phone_id">
              <option value="" style="color:red">Выберите телефон:</option>
              <option v-for="phone in phones" :value="phone.id" :key="phone.id">{{ phone.system_id }}</option>
            </select>
            <div v-if="errors && errors.phone_id" class="alert alert-danger">
              <span v-for="rule in errors.phone_id" :key="rule">{{ rule }}</span>
            </div>
            <div class="form-text">Выберите телефон из списка.</div>
          </div>

          <div class="mb-3">
            <label for="updateProblem" class="form-label">Поломка</label>
            <select class="form-select" v-model="currentRequest.problem_id">
              <option value="" style="color:red">Выберите поломку:</option>
              <option v-for="problem in problems" :value="problem.id" :key="problem.id">{{ problem.title }}</option>
            </select>
            <div v-if="errors && errors.problem_id" class="alert alert-danger">
              <span v-for="rule in errors.problem_id" :key="rule">{{ rule }}</span>
            </div>
            <div class="form-text">Выберите тип поломки.</div>
          </div>
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('update')">Закрыть</MDBBtn>
        <MDBBtn color="warning" @click="save('update')">Сохранить изменения</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <MDBModal id="cancelModal" tabindex="-1" labelledby="cancelModalLabel" v-model="cancelModal">
      <MDBModalHeader>
        <MDBModalTitle id="cancelModalLabel">Подтверждение отмены</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="mb-3 text-danger">
          <b>Вы уверены, что хотите отменить заявку?</b>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('cancel')">Нет</MDBBtn>
        <MDBBtn color="danger" @click="save('cancel')">Да</MDBBtn>
      </MDBModalFooter>
    </MDBModal>


    <MDBModal id="closedModal" tabindex="-1" labelledby="closedModalLabel" v-model="closedModal">
      <MDBModalHeader>
        <MDBModalTitle id="closedModalLabel">Необходимо указать решение:</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div v-if="errors" class="alert" style="color:red">
          <b>Невозможно закрыть заявку без решения:</b>
          <i class="fa-solid fa-arrow-turn-down" style="color: #ed1212;"></i>
        </div>

        <form>
          <div class="mb-3">
            <label for="closedSolution" class="form-label">Решение</label>
            <select class="form-select" v-model="currentRequest.solution_id">
              <option value="" style="color:red">Выберите решение:</option>
              <option v-for="solution in solutions" :value="solution.id" :key="solution.id">{{ solution.title }}
              </option>
            </select>
            <div id="closedSolutionHelp" class="form-text">Выберите решение.</div>
          </div>
        </form>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('closed')">Выйти</MDBBtn>
        <MDBBtn color="success" @click="save('closed')">Закрыть заявку</MDBBtn>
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
      requests: [],
      phones: [],
      problems: [],
      solutions: [],
      createModal: false,
      updateModal: false,
      cancelModal: false,
      closedModal: false,
      currentRequest: null,
      errors: null,
      newRequest: {
        phone_id: null,
        problem_id: null
      }
    };
  },

  mounted() {
    let vue = this;
    axios.get('/api/phones/requests')
      .then(function (response) {
        vue.requests = response.data.phone_requests;
        vue.phones = response.data.phones;
        vue.problems = response.data.problems;
        vue.solutions = response.data.solutions;
      });
  },

  methods: {
    statusPhone(status) {
      if (status === 0) return 'Открыто';
      if (status === 1) return 'В работе';
      if (status === 2) return 'Закрыто';
      if (status === 3) return 'Отменена';
      if (status === 4) return 'Просрочено';
    },

    showModal(modal, request = null) {
      if (modal === 'create') {
        this.createModal = !this.createModal;
        this.errors = null;
      } else if (modal === 'update') {
        if (request !== null) {
          this.currentRequest = request;
        }
        this.updateModal = !this.updateModal;
      } else if (modal === 'cancel') {
        this.cancelModal = !this.cancelModal;
        this.currentRequest = request;
        this.errors = null;
      } else if (modal === 'closed') {
        this.closedModal = !this.closedModal;
        this.currentRequest = request;
        this.errors = null;
      }
    },

    save(modal) {
      let vue = this;
      if (modal === 'create') {
        axios.post("/api/phones/requests", this.newRequest)
          .then(function (response) {
            vue.requests = response.data.phone_requests;
            vue.showModal(modal);
            vue.newRequest = {
              phone_id: null,
              problem_id: null
            };
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            }
          });
      } else if (modal === 'update') {
        axios.patch("/api/phones/requests/" + this.currentRequest.id, this.currentRequest)
          .then(function (response) {
            vue.requests = response.data.phone_requests;
            vue.showModal(modal);
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            }
          });
      } else if (modal === 'cancel') {
        axios.post("/api/phones/requests/cancel/" + this.currentRequest.id)
          .then(function (response) {
            vue.requests = response.data.phone_requests;
            vue.showModal(modal);
          });
      } else if (modal === 'closed') {
        axios.post("/api/phones/requests/closed/" + this.currentRequest.id, {
          solution_id: this.currentRequest.solution_id
        })
          .then(function (response) {
            vue.requests = response.data.phone_requests;
            vue.showModal(modal);
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            }
          });
      }
    },

    atWork: function (id) {
      let vue = this;
      axios.post("/api/phones/requests/atWork", { id: id })
        .then(function (response) {
          vue.requests = response.data.phone_requests;
        });
    }
  }
};
</script>
