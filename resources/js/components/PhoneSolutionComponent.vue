<template>
  <div class="container">

    <body>
      <h3 style="text-align: center; margin-top: 30px; margin-bottom: 30px;">
        <b>Справочник решений поломок</b>
      </h3>
    </body>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
      <button class="btn btn-secondary" @click="showModal('create')" type="button">Создать решение
        <i class="fa-solid fa-plus"></i></button>
    </div>

    <table class="table table-hover">
      <thead class="text-center">
        <th scope="col">Номер</th>
        <th scope="col">Называние поломки</th>
        <th scope="col">Название решения</th>
        <th scope="col">Дата добавления устройства</th>
        <th scope="col">Дата редактирования устройства </th>
        <th scope="col">Действия </th>
      </thead>
      <tbody class="text-center">
        <tr v-for="solution in solutions" :key="solution.id">
          <th scope="row">{{ solution.id }}</th>
          <td>{{ solution.problem.title }}</td>
          <td>{{ solution.title }}</td>
          <td>{{ solution.created_at }}</td>
          <td>{{ solution.updated_at }}</td>

          <div class="btn-group" role="group" aria-label="Basic example">
            <button type="button" class="btn btn-outline-warning btn"
              @click="showModal('update', solution)">Редактировать
              <i class="fa-solid fa-file-pen"></i>
            </button>
          </div>
        </tr>
      </tbody>
    </table>

    <MDBModal id="createModal" tabindex="-1" labelledby="createModalLabel" v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle id="createModalLabel"> Необходимо описать решение: </MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div v-if="errors" class="alert" style="color:red">
          <b> Проверьте корректность введённых данных: </b>
          <i class="fa-solid fa-arrow-turn-down" style="color: #ed1212;"></i>
        </div>

        <form>
          <div class="mb-3">
            <label for="createProblemId" class="form-label">Название поломки</label>
            <select class="form-select" id="createProblemId" v-model="newSolution.problem_id">
              <option value="" style="color:red">Выберите поломку:</option>
              <option v-for="problem in problems" :value="problem.id" :key="problem.id">{{ problem.title }}</option>
            </select>
            <div id="createProblemIdHelp" class="form-text">Выберите название поломки.</div>
            <div v-if="errors && errors.problem_id" class="alert alert-danger">
              <span v-for="rule in errors.problem_id" :key="keyError">{{ rule }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label for="createTitle" class="form-label">Название решения</label>
            <input type="text" class="form-control" id="createTitle" placeholder="Введите название решения..."
              v-model="newSolution.title">
            <div v-if="errors && errors.title" class="alert alert-danger">
              <span v-for="rule in errors.title" :key="keyError">{{ rule }}</span>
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
            <label for="editProblemId" class="form-label">Название поломки</label>
            <select class="form-control" id="editProblemId" v-model="currentSolution.problem_id">
              <option value="" style="color:red">Выберите поломку:</option>
              <option v-for="problem in problems" :value="problem.id" :key="problem.id">{{ problem.title }}</option>
            </select>
            <div id="editProblemIdHelp" class="form-text">Выберите название поломки.</div>
            <div v-if="errors && errors.problem_id" class="alert alert-danger">
              <span v-for="rule in errors.problem_id" :key="keyError">{{ rule }}</span>
            </div>
          </div>

          <div class="mb-3">
            <label for="editTitle" class="form-label">Название решения</label>
            <input type="text" class="form-control" id="editTitle" placeholder="Измените название решения..."
              v-model="currentSolution.title">
            <div v-if="errors && errors.title" class="alert alert-danger">
              <span v-for="rule in errors.title" :key="keyError">{{ rule }}</span>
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
      solutions: [],
      problems: [],
      createModal: false,
      editModal: false,
      errors: null,
      newSolution: {
        problem_id: null,
        title: null,
      },
      currentSolution: null
    };
  },

  mounted() {
    let vue = this;
    axios.get("/api/phones/solutions")
      .then(function (response) {
        vue.solutions = response.data.solutions;
      })
      .catch(function (error) {
        console.log('Ошибка запроса данных решений', error);
      });

    axios.get("/api/phones/problems")
      .then(function (response) {
        vue.problems = response.data.problems;
      })
      .catch(function (error) {
        console.log('Ошибка запроса данных о поломках', error);
      });
  },

  methods: {
    showModal(modal, solution = null) {
      if (modal === 'create') {
        this.createModal = !this.createModal;
        this.errors = null;
      } else if (modal === 'update') {
        if (solution !== null) {
          this.currentSolution = solution;
        }
        this.editModal = !this.editModal;
      }
    },

    save: function (modal) {
      let vue = this;
      if (modal === 'create') {
        axios.post("/api/phones/solutions", this.newSolution)
          .then(function (response) {
            vue.solutions = response.data.solutions;
            vue.showModal(modal);
            vue.newSolution = {
              problem_id: null,
              title: null
            };
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            } else {
              console.log('Ошибка при создании решения:', error);
            }
          });
      }
      else if (modal === 'update') {
        axios.patch("/api/phones/solutions/" + this.currentSolution.id, this.currentSolution)
          .then(function (response) {
            vue.solutions = response.data.solutions;
            vue.showModal(modal);
            vue.errors = null;
          })
          .catch(function (error) {
            if (error.response && error.response.data.errors) {
              vue.errors = error.response.data.errors;
            } else {
              console.log('Ошибка при редактировании решения:', error);
            }
          });
      }
    },
  },
}
</script>
