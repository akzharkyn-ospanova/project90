<template>
  <div class="container">
    <h3 class="text-center my-4"><b>Справочник поломок ноутбуков</b></h3>
    <!-- Кнопка Добавить проблему -->
    <div class="d-grid gap-2 d-md-flex justify-content-md-end mb-3">
      <button class="btn btn-success" @click="showModal('create')">
        <i class="fa-solid fa-plus"></i> Добавить проблему
      </button>
    </div>

    <!-- Таблица -->
    <table class="table table-bordered table-hover">
      <thead>
        <tr style="text-align: center;">
          <th>#</th>
          <th>Название</th>
          <th>Описание</th>
          <th>Дата создания</th>
          <th>Дата обновления</th>
          <th>Действия</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="problem in laptopProblems" :key="problem.id">
          <th>{{ problem.id }}</th>
          <td>{{ problem.title }}</td>
          <td>{{ problem.description }}</td>
          <td>{{ problem.created_at }}</td>
          <td>{{ problem.updated_at }}</td>
          <td>
            <button class="btn btn-sm btn-primary" @click="showModal('edit', problem)">
              Редактировать
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Модалка создания -->
    <MDBModal v-model="createModal">
      <MDBModalHeader>
        <MDBModalTitle>Добавить проблему</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="form-group mb-2">
          <label>Название</label>
          <input
            type="text"
            class="form-control"
            v-model="newLaptopProblem.title"
            placeholder="Название проблемы"
          />
          <small v-if="errors.title" class="text-danger">{{ errors.title }}</small>
        </div>
        <div class="form-group mb-2">
          <label>Описание</label>
          <input
            type="text"
            class="form-control"
            v-model="newLaptopProblem.description"
            placeholder="Описание проблемы"
          />
          <small v-if="errors.description" class="text-danger">{{ errors.description }}</small>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('create')">Закрыть</MDBBtn>
        <MDBBtn color="primary" @click="save('create')">Сохранить</MDBBtn>
      </MDBModalFooter>
    </MDBModal>

    <!-- Модалка редактирования -->
    <MDBModal v-model="editModal">
      <MDBModalHeader>
        <MDBModalTitle>Редактировать проблему</MDBModalTitle>
      </MDBModalHeader>
      <MDBModalBody>
        <div class="form-group mb-2">
          <label>Название</label>
          <input
            type="text"
            class="form-control"
            v-model="currentLaptopProblem.title"
          />
          <small v-if="errors.title" class="text-danger">{{ errors.title }}</small>
        </div>
        <div class="form-group mb-2">
          <label>Описание</label>
          <input
            type="text"
            class="form-control"
            v-model="currentLaptopProblem.description"
          />
          <small v-if="errors.description" class="text-danger">{{ errors.description }}</small>
        </div>
      </MDBModalBody>
      <MDBModalFooter>
        <MDBBtn color="secondary" @click="showModal('edit')">Закрыть</MDBBtn>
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
      laptopProblems: [],
      createModal: false,
      editModal: false,
      newLaptopProblem: { title: "", description: "" },
      currentLaptopProblem: { id: null, title: "", description: "" },
      errors: {},
    };
  },
  mounted() {
    this.loadProblems();
  },
  methods: {
    loadProblems() {
      axios
        .get("/api/laptop-problems")
        .then((response) => {
          this.laptopProblems = response.data.problems;
        })
        .catch((error) => console.error(error));
    },

    showModal(modal, problem = null) {
      this.errors = {};
      if (modal === "create") {
        this.createModal = !this.createModal;
        if (!this.createModal)
          this.newLaptopProblem = { title: "", description: "" };
      } else if (modal === "edit") {
        this.editModal = !this.editModal;
        this.currentLaptopProblem =
          this.editModal && problem ? { ...problem } : { title: "", description: "" };
      }
    },

    save(modal) {
      const data =
        modal === "create"
          ? this.newLaptopProblem
          : this.currentLaptopProblem;

      this.errors = {};
      if (!data.title) this.errors.title = "Название обязательно";
      if (!data.description) this.errors.description = "Описание обязательно";

      if (Object.keys(this.errors).length) return;

      const request =
        modal === "create"
          ? axios.post("/api/laptop-problems", data)
          : axios.put(`/api/laptop-problems/${data.id}`, data);

      request
        .then(() => {
          this.loadProblems();
          this.showModal(modal);
        })
        .catch((error) => console.error(error));
    },
  },
};
</script>
