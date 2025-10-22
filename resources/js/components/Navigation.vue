<template>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <i class="fa-solid fa-ellipsis-vertical fa-3x"></i>
            <button
                class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarText"
                aria-controls="navbarText"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item d-flex flex-column align-items-center">
                        <i
                            class="fa-solid fa-print fa-2x"
                            style="color: #63bde3"
                        ></i>
                        <router-link
                            to="/printers"
                            class="nav-link"
                            aria-disabled="false"
                            href="#"
                        >
                            <button type="button" class="btn btn-outline-info">
                                <b>Принтеры</b>
                            </button>
                        </router-link>
                    </li>
                    <li class="nav-item d-flex flex-column align-items-center">
                        <i
                            class="fa-solid fa-computer fa-2x"
                            style="color: #96df77"
                        ></i>
                        <router-link
                            to="/computers"
                            class="nav-link"
                            aria-disabled="false"
                            href="#"
                        >
                            <button
                                type="button"
                                class="btn btn-outline-success"
                            >
                                <b>Компьютеры</b>
                            </button></router-link
                        >
                    </li>
                    <li class="nav-item d-flex flex-column align-items-center">
                        <i
                            class="fa-solid fa-mobile-screen-button fa-2x"
                            style="color: #ffd43b"
                        ></i>
                        <router-link
                            to="/phones"
                            class="nav-link"
                            aria-disabled="false"
                            href="#"
                        >
                            <button
                                type="button"
                                class="btn btn-outline-warning"
                            >
                                <b>Телефоны</b>
                            </button></router-link
                        >
                    </li>
                    <li
                        class="nav-item d-flex flex-column align-items-center position-relative"
                    >
                        <i class="fa-solid fa-fan fa-2x text-danger"></i>

                        <button
                            class="btn btn-outline-danger mt-2 d-flex align-items-center"
                            @click="showDropdown = !showDropdown"
                        >
                            <b>Кондиционеры</b>
                            <i class="ms-1 fa-solid fa-angle-down"></i>
                        </button>

                        <ul
                            v-show="showDropdown"
                            class="dropdown-menu mt-2 shadow"
                            style="
                                display: block;
                                position: absolute;
                                top: 100%;
                                left: 50%;
                                transform: translateX(-50%);
                                z-index: 1000;
                            "
                        >
                            <li>
                                <router-link
                                    class="dropdown-item"
                                    to="/conditioners"
                                    @click="showDropdown = false"
                                >
                                    Кондиционеры
                                </router-link>
                            </li>
                            <li>
                                <router-link
                                    class="dropdown-item"
                                    to="/conditioners/problems"
                                    @click="showDropdown = false"
                                >
                                    Проблемы
                                </router-link>
                            </li>
                            <li>
                                <router-link
                                    class="dropdown-item"
                                    to="/conditioners/solutions"
                                    @click="showDropdown = false"
                                >
                                    Решения
                                </router-link>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item d-flex flex-column align-items-center">
                        <i
                            class="fa-solid fa-tablet-button fa-2x"
                            style="color: #7f296f"
                        ></i>
                        <router-link
                            to="/tablets"
                            class="nav-link"
                            aria-disabled="false"
                            href="#"
                        >
                            <button type="button" class="btn btn-outline-dark">
                                <b>Планшеты</b>
                            </button></router-link
                        >
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    <div>
        <router-view></router-view>
    </div>
</template>

<script>
export default {
    data() {
        return {
            showDropdown: false,
        };
    },
    mounted() {
        console.log("Component was mounted successfully");
        console.log("test");
    },
};
</script>
