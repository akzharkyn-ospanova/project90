<template>
    <div class="container">
      <h3 class="text-center my-4"><b>Справочник решений поломок</b></h3>

  <div>
    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
      <button class="btn btn-success me-md-2 mb-3" @click="showModal('create')">
        Добавить решение
      </button>
    </div>

    <table class="table table-bordered table-hover">
      <thead>
        <tr style="text-align: center;">
          <th>#</th>
          <th>Название</th>
          <th>Проблема</th>
          <th>Дата создания</th>
          <th>Дата обновления</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="solution in laptopSolutions" :key="solution.id">
          <th>{{ solution.id }}</th>
          <td>{{ solution.title }}</td>
          <td>{{ solution.laptop_problem?.title ?? "—" }}</td>
          <td>{{ solution.created_at }}</td>
          <td>{{ solution.updated_at }}</td>
          <td>
            <button class="btn btn-sm btn-primary" @click="showModal('edit', solution)">
              Редактировать
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Модальное окно добавления -->
    <MDBModal v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle>Добавить решение</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="form-group mb-2">
          <label>Проблема</label>
          <select class="form-control" v-model="selectedLaptopProblemId">
            <option v-for="problem in laptopProblems" :key="problem.id" :value="problem.id">
              {{ problem.title }}
            </option>
          </select>
        </div>

        <div class="form-group mb-2">
          <label>Название решения</label>
          <input type="text" class="form-control" placeholder="Введите решение" v-model="newLaptopSolution.title" />
          <small v-if="errors.title" class="text-danger">{{ errors.title }}</small>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('create')">Закрыть</MDBBtn>
        <MDBBtn color="primary" @click="save('create')">Сохранить</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <!-- Модальное окно редактирования -->
    <MDBModal v-model="editModal">
      <MDBModalHeader>
        <MDBModalTitle>Редактировать решение</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="form-group mb-2">
          <label>Проблема</label>
          <select class="form-control" v-model="currentLaptopSolution.problem_id">
            <option v-for="problem in laptopProblems" :key="problem.id" :value="problem.id">
              {{ problem.title }}
            </option>
          </select>
        </div>

        <div class="form-group mb-2">
          <label>Название решения</label>
          <input type="text" class="form-control" placeholder="Введите решение" v-model="currentLaptopSolution.title" />
          <small v-if="errors.title" class="text-danger">{{ errors.title }}</small>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('edit')">Закрыть</MDBBtn>
        <MDBBtn color="primary" @click="save('edit')">Сохранить</MDBBtn>
      </MDBModalFooter>
    </MDBModal>
  </div>
  </div>
</template>
<script>
import axios from "axios";
import { MDBModal, MDBModalHeader, MDBModalTitle, MDBModalBody, MDBModalFooter, MDBBtn } from "mdb-vue-ui-kit";

export default {
  components: { MDBModal, MDBModalHeader, MDBModalTitle, MDBModalBody, MDBModalFooter, MDBBtn },
  data() {
    return {
      laptopSolutions: [],
      laptopProblems: [],
      createModal: false,
      editModal: false,
      currentLaptopSolution: null,
      selectedLaptopProblemId: null,
      newLaptopSolution: { title: "" },
      errors: {},
    };
  },
  mounted() {
    this.loadSolutions();
    this.loadProblems();
  },
  methods: {
    loadSolutions() {
      axios.get("/api/laptop-solutions").then(res => {
        this.laptopSolutions = res.data.solutions;
      });
    },
    loadProblems() {
      axios.get("/api/laptop-problems").then(res => {
        this.laptopProblems = res.data.problems;
        if (this.laptopProblems.length > 0) this.selectedLaptopProblemId = this.laptopProblems[0].id;
      });
    },
    showModal(modal, solution = null) {
      this.errors = {};
      if (modal === "create") {
        this.createModal = !this.createModal;
        if (!this.createModal) this.newLaptopSolution = { title: "" };
      } else if (modal === "edit") {
        this.editModal = !this.editModal;
        this.currentLaptopSolution = this.editModal && solution ? { ...solution } : null;
      }
    },
save(modal) {
  const data = modal === "create"
    ? { 
        title: this.newLaptopSolution.title, 
        laptop_problem_id: this.selectedLaptopProblemId 
      }
    : this.currentLaptopSolution;

  if (!data.title) {
    this.errors.title = "Название обязательно";
    return;
  }

  const request = modal === "create"
    ? axios.post("/api/laptop-solutions", data)
    : axios.put(`/api/laptop-solutions/${data.id}`, data);

  request.then(res => {
    this.loadSolutions(); 
    this.showModal(modal);
  }).catch(err => {
    console.error(err.response?.data || err);
  });
},
  },
};
</script>
