<template>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <i class="fa-solid fa-ellipsis-vertical fa-3x"></i>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText"
        aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarText">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-3">
          <!-- PRINTERS -->
          <li class="nav-item d-flex flex-column align-items-center position-relative">
            <i class="fa-solid fa-print fa-2x" style="color:#2c8ae8"></i>
            <button type="button" class="btn btn-outline-info mt-2" @click="openDropdownPrinters">
              <b>Принтеры</b>
            </button>
            <div v-if="openPrinters" class="dropdown-menu show"
              style="position:absolute; top:100%; left:0; z-index:1000;">
              <router-link to="/printers" class="dropdown-item" @click="closeDropdownPrinters">
                Список принтеров
              </router-link>
              <router-link to="/printers/problems" class="dropdown-item" @click="closeDropdownPrinters">
                Проблемы принтеров
              </router-link>
              <router-link to="/printers/solutions" class="dropdown-item" @click="closeDropdownPrinters">
                Решения проблем
              </router-link>
              <router-link to="/printers/requests" class="dropdown-item" @click="closeDropdownPrinters">
                Заявки
              </router-link>
            </div>
          </li>

          <!-- COMPUTERS -->
          <li class="nav-item d-flex flex-column align-items-center position-relative">
            <i class="fa-solid fa-computer fa-2x" style="color:#96df77; margin-bottom:8px;"></i>
            <button type="button" class="btn btn-outline-success" @click="toggleComputersDropdown">
              <b>Компьютеры</b>
            </button>

            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-3">
                    <!-- PRINTERS -->
                    <li
                        class="nav-item d-flex flex-column align-items-center position-relative"
                    >
                        <i
                            class="fa-solid fa-print fa-2x"
                            style="color: #2c8ae8"
                        ></i>
                        <button
                            type="button"
                            class="btn btn-outline-info mt-2"
                            @click="openDropdownPrinters"
                        >
                            <b>Принтеры</b>
                        </button>
                        <div
                            v-if="openPrinters"
                            class="dropdown-menu show"
                            style="
                                position: absolute;
                                top: 100%;
                                left: 0;
                                z-index: 1000;
                            "
                        >
                            <router-link
                                to="/printers"
                                class="dropdown-item"
                                @click="closeDropdownPrinters"
                            >
                                Список принтеров
                            </router-link>
                            <router-link
                                to="/printers/problems"
                                class="dropdown-item"
                                @click="closeDropdownPrinters"
                            >
                                Проблемы принтеров
                            </router-link>
                            <router-link
                                to="/printers/solutions"
                                class="dropdown-item"
                                @click="closeDropdownPrinters"
                            >
                                Решения проблем
                            </router-link>
                        </div>
                    </li>

                    <!-- COMPUTERS -->
                    <li
                        class="nav-item d-flex flex-column align-items-center position-relative"
                    >
                        <i
                            class="fa-solid fa-computer fa-2x"
                            style="color: #96df77; margin-bottom: 8px"
                        ></i>
                        <button
                            type="button"
                            class="btn btn-outline-success"
                            @click="toggleComputersDropdown"
                        >
                            <b>Компьютеры</b>
                        </button>

                        <div
                            v-if="openComputers"
                            class="dropdown-menu show shadow-lg border-0 rounded-4 px-2 py-2"
                            style="
                                position: absolute;
                                top: 105%;
                                background: #f8f9fa;
                                min-width: 230px;
                            "
                        >
                            <router-link
                                to="/computers"
                                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                                style="transition: all 0.2s; color: #1e293b"
                                @click="closeComputersDropdown"
                            >
                                <i
                                    class="fa-solid fa-clipboard-list"
                                    style="color: #2563eb"
                                ></i>
                                Система заявок
                            </router-link>

                            <router-link
                                to="/computers/problems"
                                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                                style="transition: all 0.2s; color: #1e293b"
                                @click="closeComputersDropdown"
                            >
                                <i
                                    class="fa-solid fa-screwdriver-wrench"
                                    style="color: #d97706"
                                ></i>
                                Справочник поломок
                            </router-link>

                            <router-link
                                to="/computers/solutions"
                                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                                style="transition: all 0.2s; color: #1e293b"
                                @click="closeComputersDropdown"
                            >
                                <i
                                    class="fa-solid fa-lightbulb"
                                    style="color: #16a34a"
                                ></i>
                                Справочник решений
                            </router-link>
                            <router-link
                                to="/computers/requests"
                                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                                @click="closeComputersDropdown"
                            >
                                <i class="fa-solid fa-clipboard-check"></i>
                                Заявки
                            </router-link>
                        </div>
                    </li>

                    <!-- PHONES -->
                    <li
                        class="nav-item d-flex flex-column align-items-center position-relative"
                    >
                        <i
                            class="fa-solid fa-mobile-screen-button fa-2x"
                            style="color: #ffd43b; margin-bottom: 8px"
                        ></i>
                        <button
                            type="button"
                            class="btn btn-outline-warning"
                            @click="openDropdown"
                        >
                            <b>Телефоны</b>
                        </button>
                        <div
                            v-if="open"
                            class="dropdown-menu show"
                            style="
                                position: absolute;
                                top: 100%;
                                left: 0;
                                z-index: 1000;
                            "
                        >
                            <router-link
                                to="/phones"
                                class="dropdown-item"
                                @click="closeDropdown"
                            >
                                <i
                                    class="fa-solid fa-list-ol"
                                    style="color: #6a6a5c"
                                ></i>
                                Система заявок
                            </router-link>
                            <router-link
                                to="/phones/problems"
                                class="dropdown-item"
                                @click="closeDropdown"
                            >
                                <i
                                    class="fa-solid fa-wrench"
                                    style="color: #6a6a5c"
                                ></i>
                                Справочник поломок
                            </router-link>
                            <router-link
                                to="/phones/solutions"
                                class="dropdown-item"
                                @click="closeDropdown"
                            >
                                <i
                                    class="fa-solid fa-check"
                                    style="color: #6a6a5c"
                                ></i>
                                Справочник решений
                            </router-link>
                        </div>
                    </li>

                    <!-- CONDITIONERS -->
                    <li
                        class="nav-item d-flex flex-column align-items-center position-relative"
                        style="margin-left: 10px"
                    >
                        <i class="fa-solid fa-fan fa-2x text-danger"></i>
                        <button
                            type="button"
                            class="btn btn-outline-danger mt-2"
                            @click="openDropdownConditioners"
                        >
                            <b>Кондиционеры</b>
                        </button>
                        <div
                            v-if="openConditioners"
                            class="dropdown-menu show"
                            style="
                                position: absolute;
                                top: 100%;
                                left: 0;
                                z-index: 1000;
                            "
                        >
                            <router-link
                                to="/conditioners"
                                class="dropdown-item"
                                @click="closeDropdownConditioners"
                            >
                                Кондиционеры
                            </router-link>
                            <router-link
                                to="/conditioners/problems"
                                class="dropdown-item"
                                @click="closeDropdownConditioners"
                            >
                                Проблемы
                            </router-link>
                            <router-link
                                to="/conditioners/solutions"
                                class="dropdown-item"
                                @click="closeDropdownConditioners"
                            >
                                Решения
                            </router-link>
                            <router-link
                                to="/conditioners/requests"
                                class="dropdown-item"
                                @click="closeDropdownConditioners"
                            >
                                Заявки
                            </router-link>
                        </div>
                    </li>

                    <!-- TABLETS -->
                    <li class="nav-item d-flex flex-column align-items-center">
                        <i
                            class="fa-solid fa-tablet-button fa-2x"
                            style="color: #7f296f"
                        ></i>
                        <router-link to="/tablets" class="nav-link">
                            <button type="button" class="btn btn-outline-dark">
                                <b>Планшеты</b>
                            </button>
                        </router-link>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <router-view />
</template>

<script>
export default {
    data() {
        return {
            open: false, // phones
            openComputers: false, // computers
            openConditioners: false, // conditioners
            openPrinters: false, // printers
        };
    },
    mounted() {
        console.log("Navigation component mounted");
    },
    methods: {
        // Phones
        openDropdown() {
            this.open = !this.open;
        },
        closeDropdown() {
            this.open = false;
        },

        // Printers
        openDropdownPrinters() {
            this.openPrinters = !this.openPrinters;
        },
        closeDropdownPrinters() {
            this.openPrinters = false;
        },

        // Conditioners
        openDropdownConditioners() {
            this.openConditioners = !this.openConditioners;
        },
        closeDropdownConditioners() {
            this.openConditioners = false;
        },

        // Computers
        toggleComputersDropdown() {
            this.openComputers = !this.openComputers;
        },
        closeComputersDropdown() {
            this.openComputers = false;
        },
    },
};
</script>