import ComputerComponent from "./components/ComputerComponent.vue";
import ConditionerComponent from "./components/ConditionerComponent.vue";
import PhoneComponent from "./components/PhoneComponent.vue";
import PrinterComponent from "./components/PrinterComponent.vue";
import TabletComponent from "./components/TabletComponent.vue";

export const routes = [
    {
        path: '/printers',
        component: PrinterComponent
    },
    {
        path: '/computers',
        component: ComputerComponent
    },
    {
        path: '/phones',
        component: PhoneComponent
    },
    {
        path: '/conditioners',
        component: ConditionerComponent
    },
    {
        path: '/tablets',
        component: TabletComponent
    }
]