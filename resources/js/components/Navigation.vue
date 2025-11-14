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
            <button type="button" class="btn btn-outline-info mt-2" @click.stop="openMenu('printers')">
              <b>Принтеры</b>
            </button>
            <div v-if="openPrinters" class="dropdown-menu show shadow-lg border-0 rounded-4 px-2 py-2"
              style="position:absolute; top:105%; background:#f8f9fa; min-width:230px;" @click.stop>
              <router-link to="/printers"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-list" style="color:#2563eb;"></i> Система заявок
              </router-link>
              <router-link to="/printers/problems"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-screwdriver-wrench" style="color:#d97706;"></i> Справочник поломок
              </router-link>
              <router-link to="/printers/solutions"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-lightbulb" style="color:#16a34a;"></i> Справочник решений
              </router-link>
              <router-link to="/printers/requests"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-check" style="color:#2563eb;"></i> Заявки
              </router-link>
            </div>
          </li>

          <!-- COMPUTERS -->
          <li class="nav-item d-flex flex-column align-items-center position-relative">
            <i class="fa-solid fa-computer fa-2x" style="color:#96df77; margin-bottom:8px;"></i>
            <button type="button" class="btn btn-outline-success" @click.stop="openMenu('computers')">
              <b>Компьютеры</b>
            </button>
            <div v-if="openComputers" class="dropdown-menu show shadow-lg border-0 rounded-4 px-2 py-2"
              style="position:absolute; top:105%; background:#f8f9fa; min-width:230px;" @click.stop>
              <router-link to="/computers"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-list" style="color:#2563eb;"></i> Система заявок
              </router-link>
              <router-link to="/computers/problems"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-screwdriver-wrench" style="color:#d97706;"></i> Справочник поломок
              </router-link>
              <router-link to="/computers/solutions"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-lightbulb" style="color:#16a34a;"></i> Справочник решений
              </router-link>
              <router-link to="/computers/requests"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-check" style="color:#2563eb;"></i> Заявки
              </router-link>
            </div>
          </li>

          <!-- PHONES -->
          <li class="nav-item d-flex flex-column align-items-center position-relative">
            <i class="fa-solid fa-mobile-screen-button fa-2x" style="color:#FFD43B; margin-bottom:8px;"></i>
            <button type="button" class="btn btn-outline-warning" @click.stop="openMenu('phones')">
              <b>Телефоны</b>
            </button>
            <div v-if="openPhones" class="dropdown-menu show shadow-lg border-0 rounded-4 px-2 py-2"
              style="position:absolute; top:105%; background:#f8f9fa; min-width:230px;" @click.stop>
              <router-link to="/phones"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-list" style="color:#2563eb;"></i> Система заявок
              </router-link>
              <router-link to="/phones/problems"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-screwdriver-wrench" style="color:#d97706;"></i> Справочник поломок
              </router-link>
              <router-link to="/phones/solutions"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-lightbulb" style="color:#16a34a;"></i> Справочник решений
              </router-link>
              <router-link to="/phones/requests"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-check"></i> Заявки
              </router-link>
            </div>
          </li>

          <!-- CONDITIONERS -->
          <li class="nav-item d-flex flex-column align-items-center position-relative" style="margin-left:10px;">
            <i class="fa-solid fa-fan fa-2x text-danger"></i>
            <button type="button" class="btn btn-outline-danger mt-2" @click.stop="openMenu('conditioners')">
              <b>Кондиционеры</b>
            </button>
            <div v-if="openConditioners" class="dropdown-menu show shadow-lg border-0 rounded-4 px-2 py-2"
              style="position:absolute; top:105%; background:#f8f9fa; min-width:230px;" @click.stop>
              <router-link to="/conditioners"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-list" style="color:#2563eb;"></i> Система заявок
              </router-link>
              <router-link to="/conditioners/problems"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-screwdriver-wrench" style="color:#d97706;"></i> Справочник поломок
              </router-link>
              <router-link to="/conditioners/solutions"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-lightbulb" style="color:#16a34a;"></i> Справочник решений
              </router-link>
              <router-link to="/conditioners/requests"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-check"></i> Заявки
              </router-link>
            </div>
          </li>

          <!-- TABLETS -->
          <li class="nav-item d-flex flex-column align-items-center">
            <i class="fa-solid fa-tablet-button fa-2x" style="color:#7f296f"></i>
            <router-link to="/tablets" class="nav-link">
              <button type="button" class="btn btn-outline-dark"><b>Планшеты</b></button>
            </router-link>
          </li>

          <!-- LAPTOPS -->
          <li class="nav-item d-flex flex-column align-items-center position-relative">
            <i class="fa-solid fa-laptop fa-2x" style="color:#000"></i>
            <button type="button" class="btn btn-outline-dark mt-2" @click.stop="openMenu('laptops')">
              <b>Ноутбуки</b>
            </button>
            <div v-if="openLaptops" class="dropdown-menu show shadow-lg border-0 rounded-4 px-2 py-2"
              style="position:absolute; top:105%; background:#f8f9fa; min-width:230px;" @click.stop>
              <router-link to="/laptops"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-list" style="color:#2563eb;"></i> Система заявок
              </router-link>
              <router-link to="/laptops/problems"
                class="dropdown-item py-2 px-3 rounded-3 mb-1 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-screwdriver-wrench" style="color:#d97706;"></i> Справочник поломок
              </router-link>
              <router-link to="/laptops/solutions"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-lightbulb" style="color:#16a34a;"></i> Справочник решений
              </router-link>
              <router-link to="/laptops/requests"
                class="dropdown-item py-2 px-3 rounded-3 d-flex align-items-center gap-2 fw-semibold"
                style="transition:all .2s; color:#1e293b;" @click="closeAll">
                <i class="fa-solid fa-clipboard-check"></i> Заявки
              </router-link>
            </div>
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
      openPrinters: false,
      openComputers: false,
      openPhones: false,
      openConditioners: false,
      openLaptops: false,
    };
  },
  mounted() {
    document.addEventListener('click', this.closeAll);
  },
  beforeUnmount() {
    document.removeEventListener('click', this.closeAll);
  },
  methods: {
    openMenu(which) {
      this.closeAll();
      if (which === 'printers') this.openPrinters = true;
      if (which === 'computers') this.openComputers = true;
      if (which === 'phones') this.openPhones = true;
      if (which === 'conditioners') this.openConditioners = true;
      if (which === 'laptops') this.openLaptops = true;
    },
    closeAll() {
      this.openPrinters = false;
      this.openComputers = false;
      this.openPhones = false;
      this.openConditioners = false;
      this.openLaptops = false;
    },
  },
};
</script>
