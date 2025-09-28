import ComputerComponent from "./components/ComputerComponent.vue";
import ConditionerComponent from "./components/ConditionerComponent.vue";
import PhoneComponent from "./components/PhoneComponent.vue";
import PrinterComponent from "./components/PrinterComponent.vue";
import TabletComponent from "./components/TabletComponent.vue";

export const routes = [
    {
        path: '/printer',
        component: PrinterComponent
    },
    {
        path: '/computer',
        component: ComputerComponent
    },
    {
        path: '/phone',
        component: PhoneComponent
    },
    {
        path: '/conditioner',
        component: ConditionerComponent
    },
    {
        path: '/tablet',
        component: TabletComponent
    }
]