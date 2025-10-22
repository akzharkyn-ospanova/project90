import ComputerComponent from "./components/ComputerComponent.vue";
import ConditionerComponent from "./components/ConditionerComponent.vue";
import ProblemConditionerComponent from "./components/ProblemConditionerComponent.vue";
import SolutionConditionerComponent from "./components/SolutionConditionerComponent.vue";
import PhoneComponent from "./components/PhoneComponent.vue";
import PrinterComponent from "./components/PrinterComponent.vue";
import TabletComponent from "./components/TabletComponent.vue";

export const routes = [
    {
        path: "/printers",
        component: PrinterComponent,
    },
    {
        path: "/computers",
        component: ComputerComponent,
    },
    {
        path: "/phones",
        component: PhoneComponent,
    },
    {
        path: "/conditioners",
        component: ConditionerComponent,
    },
    {
        path: "/conditioners/problems",
        component: ProblemConditionerComponent,
    },
    {
        path: "/conditioners/solutions",
        component: SolutionConditionerComponent,
    },

    {
        path: "/tablets",
        component: TabletComponent,
    },
];
