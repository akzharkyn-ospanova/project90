<template>
  <div class="container">

    <body>
      <h3 style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <b>Справочник поломок телефонов</b>
      </h3>
    </body>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
      <button class="btn btn-secondary" @click="showModal('create')" type="button">Создать поломку
        <i class="fa-solid fa-plus"></i></button>
    </div>

    <table class="table table-hover">
      <thead class="text-center">
        <th scope="col">Номер</th>
        <th scope="col">Название</th>
        <th scope="col">Описание</th>
        <th scope="col">Дата добавления устройства</th>
        <th scope="col">Дата редактирования устройства </th>
        <th scope="col">Действия </th>
      </thead>
      <tbody class="text-center">
        <tr v-for="problem in problems" :key="problem.id">
          <th scope="row">{{ problem.id }}</th>
          <td>{{ problem.title }}</td>
          <td>{{ problem.description }}</td>
          <td>{{ problem.created_at }}</td>
          <td>{{ problem.updated_at }}</td>

          <div class="btn-group" role="group" aria-label="Basic example">
            <button type="button" class="btn btn-outline-warning btn"
              @click="showModal('update', problem)">Редактировать
              <i class="fa-solid fa-file-pen"></i>
            </button>
          </div>
        </tr>
      </tbody>
    </table>

    <MDBModal id="createModal" tabindex="-1" labelledby="createModalLabel" v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle id="createModalLabel"> Необходимо описать проблему: </MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div v-if="errors" class="alert" style="color:red">
          <b> Проверьте корректность введённых данных: </b>
          <i class="fa-solid fa-arrow-turn-down" style="color: #ed1212;"></i>
        </div>

        <form>
          <div class="mb-3">
            <label for="createTitle" class="form-label">Название</label>
            <input type="text" class="form-control" id="createTitle" aria-describedby="createTitleHelp"
              placeholder="Введите название поломки..." v-model="newProblem.title">
            <div id="createTitleHelp" class="form-text">Поле должно содержать не менее 5 символов и не более 50.</div>
            <div v-if="errors && errors.title" class="alert alert-danger">
              <span v-for="rules in errors.title" :key="keyError">{{ rules }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label for="createDescription" class="form-label">Описание</label>
            <input type="text" class="form-control" id="createTitle" aria-describedby="createDescriptionHelp"
              placeholder="Введите описание поломки..." v-model="newProblem.description">
            <div id="createDescriptionHelp" class="form-text">Поле должно содержать не менее 5 символов и не более 255.
            </div>
            <div v-if="errors && errors.description" class="alert alert-danger">
              <span v-for="rules in errors.description" :key="keyError">{{ rules }}</span>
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
            <label for="editTitle" class="form-label">Название</label>
            <input type="text" class="form-control" id="editTitle" aria-describedby="editTitleHelp"
              placeholder="Редактировать название поломки..." v-model="currentProblem.title">
            <div id="editTitleHelp" class="form-text">Поле должно содержать не менее 5 символов и не более 50.</div>
            <div v-if="errors && errors.title" class="alert alert-danger">
              <span v-for="rules in errors.title" :key="keyError">{{ rules }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label for="editDescription" class="form-label">Описание</label>
            <input type="text" class="form-control" id="editTitle" aria-describedby="editDescriptionHelp"
              placeholder="Редактировать описание поломки..." v-model="currentProblem.description">
            <div id="editDescriptionHelp" class="form-text">Поле должно содержать не менее 5 символов и не более 255.
            </div>
            <div v-if="errors && errors.description" class="alert alert-danger">
              <span v-for="rules in errors.description" :key="keyError">{{ rules }}</span>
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
      problems: [],
      createModal: false,
      editModal: false,
      keyError: false,
      errors: null,
      newProblem: {
        title: null,
        description: null,
      },
      currentProblem: null
    };
  },

  mounted() {
    let vue = this;
    axios.get("/api/phones/problems")
      .then(function (response) {
        console.log(response, 'Ответ на запрос, массив поломок');
        vue.problems = response.data.problems;
      })
      .catch(function (error) {
        console.log('Ошибка запроса данных о поломках', error)
      });
  },

  methods: {
    showModal: function (modal, problem = null) {
      if (modal === 'create') {
        this.createModal = !this.createModal;
        this.errors = null;
      } else if (modal === 'update') {
        if (problem !== null) {
          this.currentProblem = problem;
        }
        this.editModal = !this.editModal;
      }
    },

    save: function (modal) {
      let vue = this;
      if (modal === 'create') {
        axios.post("/api/phones/problems", this.newProblem)
          .then(function (response) {
            vue.problems = response.data.problems;
            vue.showModal(modal);
            vue.newProblem = {
              title: null,
              description: null,
            };
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            } else {
              console.log('Ошибка при создании поломки:', error);
            }
          });
      }
      else if (modal == 'update') {
        axios.patch("/api/phones/problems/" + this.currentProblem.id, this.currentProblem)
          .then(function (response) {
            vue.problems = response.data.problems;
            vue.showModal(modal);
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            } else {
              console.log('Ошибка при редактировании поломки:', error);
            }
          });
      }
    },
  },
}
</script>
